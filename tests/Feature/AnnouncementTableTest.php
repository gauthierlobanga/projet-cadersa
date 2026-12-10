<?php

use App\Filament\Resources\Announcements\AnnouncementResource;
use App\Models\Announcement;
use Illuminate\Support\Facades\Schema;

test('the announcements table supports the Filament navigation badge', function (): void {
    expect(Schema::hasTable('announcements'))->toBeTrue()
        ->and(AnnouncementResource::getNavigationBadge())->toBe('0')
        ->and(AnnouncementResource::getNavigationBadgeColor())->toBe('warning');
});

test('announcements can be stored with the defaults used by the model', function (): void {
    $announcement = Announcement::query()->create([
        'type' => 'info',
        'title' => 'Maintenance planifiée',
        'message' => 'Le service sera indisponible quelques minutes.',
    ]);

    $announcement->refresh();

    expect($announcement->getKey())->toBeString()
        ->and($announcement->target_audience)->toBe('all')
        ->and($announcement->is_active)->toBeTrue()
        ->and($announcement->starts_at)->toBeNull()
        ->and($announcement->ends_at)->toBeNull();
});
