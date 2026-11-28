<?php

namespace App\Models;

use App\Traits\HasComments;
use Carbon\Carbon;
use Database\Factories\FormationFactory;
use Filament\Forms\Components\RichEditor\Models\Concerns\InteractsWithRichContent;
use Filament\Forms\Components\RichEditor\Models\Contracts\HasRichContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;
use Spatie\Feed\Feedable;
use Spatie\Feed\FeedItem;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\File;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;
use Spatie\Tags\HasTags;

/**
 * @property Carbon|null $start_date
 * @property Carbon|null $end_date
 * @property Carbon|null $published_at
 */
class Formation extends Model implements Feedable, HasMedia, HasRichContent, Sitemapable
{
    use HasComments, HasUuids;

    /** @use HasFactory<FormationFactory> */
    use HasFactory;

    use HasTags, InteractsWithMedia, Searchable, SoftDeletes;
    use InteractsWithRichContent;

    /**
     * Indique que les clés primaires sont de type string (UUID)
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indique que les clés primaires ne sont pas auto-incrémentées
     *
     * @var bool
     */
    public $incrementing = false;

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'excerpt',
        'content',
        'location',
        'status',
        'is_active',
        'start_date',
        'end_date',
        'published_at',
        'meta',
        'sort_order',
        'formation_category_id',
        'user_id',
        'views_count',
        'duration',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'published_at' => 'datetime',
        'meta' => 'array',
        'excerpt' => 'array',
        'content' => 'array',
    ];

    public function setUpRichContent(): void
    {
        $this->registerRichContent('content')
            ->fileAttachmentsDisk('media');

        $this->registerRichContent('excerpt')
            ->fileAttachmentsDisk('media');
    }

    /**
     * Define the columns used by Scout's database search engine.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'subtitle' => $this->subtitle,
            'excerpt' => $this->getRawOriginal('excerpt'),
            'content' => $this->getRawOriginal('content'),
            'location' => $this->location,
            'status' => $this->status,
            'meta' => $this->getRawOriginal('meta'),
            'duration' => $this->duration,
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Convertit un article en élément de flux.
     */
    public function toFeedItem(): FeedItem
    {
        $author = $this->getRelationValue('user');
        $authorName = $author instanceof User ? $author->name : 'CADERSA';
        $authorEmail = $author instanceof User ? $author->email : 'cadersa.asbl@gmail.com';

        return FeedItem::create()
            ->id($this->id)
            ->title($this->title)
            ->summary($this->getPlainTextContent(200) ?: $this->title)
            ->updated($this->updated_at)
            ->link(route('formations.show', $this->slug)) // Votre route de détail
            ->authorName($authorName)
            ->authorEmail($authorEmail);
    }

    /**
     * Méthode statique qui retourne les éléments du flux.
     */
    /** @return EloquentCollection<int, Formation> */
    public static function getFeedItems(): EloquentCollection
    {
        return self::published()
            ->latest('published_at')
            ->take(20) // Limite pour éviter les flux trop volumineux
            ->get();
    }

    /** @return Url|string|array<string, mixed> */
    public function toSitemapTag(): Url|string|array
    {
        return Url::create(route('formations.show', $this->slug))
            ->setLastModificationDate($this->updated_at)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            ->setPriority(0.8);
    }

    // --------------------------------------------------------------
    // Boot
    // --------------------------------------------------------------
    protected static function booted(): void
    {
        static::creating(function (Formation $formation) {
            if (empty($formation->slug)) {
                $formation->slug = Str::slug($formation->title ?: 'formation');
            }
        });

        static::updating(function (Formation $formation) {
            if ($formation->isDirty('title') && empty($formation->slug)) {
                $formation->slug = Str::slug($formation->title ?: 'formation');
            }
        });
    }

    // --------------------------------------------------------------
    // Scopes
    // --------------------------------------------------------------
    /**
     * @param  Builder<Formation>  $query
     * @return Builder<Formation>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Formation>  $query
     * @return Builder<Formation>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * @param  Builder<Formation>  $query
     * @return Builder<Formation>
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', 'planned')
            ->where('is_active', true)
            ->where('start_date', '>', now());
    }

    /**
     * @param  Builder<Formation>  $query
     * @return Builder<Formation>
     */
    public function scopeOngoing(Builder $query): Builder
    {
        return $query->where('status', 'ongoing')
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where(function ($q) {
                $q->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            });
    }

    /**
     * @param  Builder<Formation>  $query
     * @return Builder<Formation>
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed')
            ->where('is_active', true)
            ->whereNotNull('end_date')
            ->where('end_date', '<', now());
    }

    /**
     * @param  Builder<Formation>  $query
     * @return Builder<Formation>
     */
    public function scopeForCategory(Builder $query, string|int $categoryId): Builder
    {
        return $query->where('formation_category_id', $categoryId);
    }

    // --------------------------------------------------------------
    // Relations
    // --------------------------------------------------------------
    /** @return BelongsTo<FormationCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(FormationCategory::class, 'formation_category_id');
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // --------------------------------------------------------------
    // Media
    // --------------------------------------------------------------
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')
            ->singleFile()
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('gallery')
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('videos')
            ->useDisk('public')
            ->acceptsFile(function (File $file) {
                // Accepte tout fichier dont le type MIME commence par "video/"
                return str_starts_with($file->mimeType, 'video/');
            });
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->performOnCollections('cover', 'gallery')
            ->width(150)
            ->height(150)
            ->fit(Fit::Crop, 150, 150)
            ->format('webp')
            ->quality(85)
            ->sharpen(10);

        $this->addMediaConversion('card')
            ->performOnCollections('cover', 'gallery')
            ->width(400)
            ->height(300)
            ->fit(Fit::Crop, 400, 300)
            ->format('webp')
            ->quality(90)
            ->sharpen(10);

        $this->addMediaConversion('large')
            ->performOnCollections('cover', 'gallery')
            ->width(1200)
            ->height(800)
            ->fit(Fit::Contain, 1200, 800)
            ->format('webp')
            ->quality(90)
            ->sharpen(10);
    }

    /**
     * Récupère la vidéo associée à un chapitre ou une leçon.
     */
    public function getVideoForTarget(string $targetId): ?Media
    {
        return $this->getMedia('videos')->first(
            fn (Media $media) => $media->getCustomProperty('target_id') === $targetId
        );
    }

    // --------------------------------------------------------------
    // Accesseurs
    // --------------------------------------------------------------
    /** @return Attribute<non-falsy-string|null, never> */
    public function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->getFirstMediaUrl('cover', 'card') ?: null);
    }

    /** @return Attribute<non-falsy-string|null, never> */
    public function thumbUrl(): Attribute
    {
        return Attribute::get(fn () => $this->getFirstMediaUrl('cover', 'thumb') ?: null);
    }

    /** @return Attribute<non-falsy-string|null, never> */
    public function largeUrl(): Attribute
    {
        return Attribute::get(fn () => $this->getFirstMediaUrl('cover', 'large') ?: null);
    }

    /** @return Attribute<array<int, string>, never> */
    public function galleryUrls(): Attribute
    {
        return Attribute::get(function () {
            return $this->getMedia('gallery')
                ->map(fn (Media $media): string => $media->getUrl('card'))
                ->values()
                ->all();
        });
    }

    // --------------------------------------------------------------
    // Méthodes utilitaires
    // --------------------------------------------------------------
    public function getPlainTextContent(int $limit = 200): string
    {
        $content = $this->content;
        if (is_array($content)) {
            $text = $this->extractTextFromTiptap($content);
        } else {
            $text = strip_tags((string) $content);
        }

        return Str::limit($text, $limit);
    }

    public function getPlainTextExcerpt(int $limit = 200): string
    {
        $excerpt = $this->excerpt;
        if (is_array($excerpt)) {
            $text = $this->extractTextFromTiptap($excerpt);
        } else {
            $text = strip_tags((string) $excerpt);
        }

        return Str::limit($text, $limit);
    }

    public function setContentAttribute(mixed $value): void
    {
        if (is_null($value) || $value === '') {
            $value = ['type' => 'doc', 'content' => []];
        }
        if (is_string($value)) {
            $value = ['type' => 'doc', 'content' => [
                ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => $value]]],
            ]];
        }

        $this->attributes['content'] = json_encode($value);
    }

    public function setExcerptAttribute(mixed $value): void
    {
        if (is_null($value) || $value === '') {
            $value = ['type' => 'doc', 'content' => []];
        }
        if (is_string($value)) {
            $value = ['type' => 'doc', 'content' => [
                ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => $value]]],
            ]];
        }

        $this->attributes['excerpt'] = json_encode($value);
    }

    /** @return Attribute<non-falsy-string|null, never> */
    public function duration(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->start_date) {
                return null;
            }
            $end = $this->end_date ?? now();

            return $this->start_date->format('d/m/Y').' - '.$end->format('d/m/Y');
        });
    }

    /** @param array<string, mixed> $node */
    private function extractTextFromTiptap(array $node): string
    {
        $text = '';
        if (isset($node['text'])) {
            $text .= $node['text'];
        }
        if (isset($node['content']) && is_array($node['content'])) {
            foreach ($node['content'] as $child) {
                if (is_array($child)) {
                    $text .= $this->extractTextFromTiptap($child);
                }
            }
        }

        return $text;
    }

    public function chaptersCount(): int
    {
        $content = $this->content;
        if (! is_array($content)) {
            return 0;
        }
        $nodes = $content['content'] ?? [];

        return count(array_filter($nodes, fn ($node) => ($node['type'] ?? '') === 'heading' && ($node['attrs']['level'] ?? 0) === 2
        ));
    }
}
