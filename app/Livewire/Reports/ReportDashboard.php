<?php

namespace App\Livewire\Reports;

use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * @property-read Report|null $selectedReport
 * @property-read list<string> $availableYears
 * @property-read array{documents: int, bytes: int, formats: array<string, int>, periods: array<string, int>, drafts: int|null, monthly: list<array{label: string, pdf: int, word: int, excel: int, total: int}>} $statistics
 */
class ReportDashboard extends Component
{
    use WithPagination;

    private const SORT_OPTIONS = ['newest', 'oldest', 'title_asc', 'title_desc'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'format', except: '')]
    public string $format = '';

    #[Url(as: 'year', except: '')]
    public string $year = '';

    #[Url(as: 'sort', except: 'newest')]
    public string $sort = 'newest';

    #[Url(as: 'preview', except: '')]
    public string $previewId = '';

    #[Locked]
    public string $notificationsCheckedAt = '';

    /** @var list<string> */
    #[Locked]
    public array $notifiedReportIds = [];

    /** @var list<array{id: string, title: string, period: string}> */
    public array $reportNotifications = [];

    public function mount(): void
    {
        $this->year = filled($this->year) ? $this->year : (string) now()->year;
        $this->search = $this->normalizeSearch($this->search);

        if (! in_array($this->sort, self::SORT_OPTIONS, true)) {
            $this->sort = 'newest';
        }

        $notificationsCheckedAt = Carbon::parse(now()->toDateTimeString());
        $this->notificationsCheckedAt = $notificationsCheckedAt->toDateTimeString();
        $this->notifiedReportIds = array_values(Report::published()
            ->where('published_at', '<', $notificationsCheckedAt)
            ->latest('published_at')
            ->limit(100)
            ->pluck('id')
            ->map(static fn (mixed $reportId): string => (string) $reportId)
            ->all());
    }

    public function updatedSearch(string $search): void
    {
        $this->search = $this->normalizeSearch($search);
        $this->resetReportPages();
    }

    public function updatedFormat(): void
    {
        $this->resetReportPages();
    }

    public function updatedYear(): void
    {
        $this->resetReportPages();
        $this->closePreview();
    }

    public function updatedSort(string $sort): void
    {
        if (! in_array($sort, self::SORT_OPTIONS, true)) {
            $this->sort = 'newest';
        }

        $this->resetReportPages();
    }

    public function applyFilters(): void
    {
        $this->search = $this->normalizeSearch($this->search);

        if (! in_array($this->format, ['', Report::TYPE_PDF, Report::TYPE_WORD, Report::TYPE_EXCEL], true)) {
            $this->format = '';
        }

        if (! in_array($this->year, $this->availableYears, true)) {
            $this->year = (string) now()->year;
        }

        if (! in_array($this->sort, self::SORT_OPTIONS, true)) {
            $this->sort = 'newest';
        }

        $this->resetReportPages();
        $this->closePreview();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->format = '';
        $this->year = (string) now()->year;
        $this->sort = 'newest';
        $this->resetReportPages();
        $this->closePreview();
    }

    public function openPreview(string $reportId): void
    {
        $report = Report::published()->whereKey($reportId)->firstOrFail();

        abort_unless($report->file_type === Report::TYPE_PDF, 404);

        $this->previewId = $report->getKey();
        unset($this->selectedReport);
    }

    public function closePreview(): void
    {
        $this->previewId = '';
        unset($this->selectedReport);
    }

    public function checkForNewReports(): void
    {
        $checkedAt = Carbon::parse($this->notificationsCheckedAt)->subSeconds(2);

        $newReports = Report::published()
            ->where('published_at', '>=', $checkedAt)
            ->orderBy('published_at')
            ->get(['id', 'title', 'period_type', 'report_year', 'period_number', 'published_at']);

        foreach ($newReports as $report) {
            $reportId = (string) $report->getKey();

            if (in_array($reportId, $this->notifiedReportIds, true)) {
                continue;
            }

            $this->notifiedReportIds[] = $reportId;
            $this->reportNotifications[] = [
                'id' => $reportId,
                'title' => $report->title,
                'period' => $report->period_label,
            ];
        }

        $this->notificationsCheckedAt = now()->toDateTimeString();
        $this->notifiedReportIds = array_slice(array_values(array_unique($this->notifiedReportIds)), -100);
        $this->reportNotifications = array_slice($this->reportNotifications, -3);
    }

    public function dismissReportNotification(string $reportId): void
    {
        $this->reportNotifications = array_values(array_filter(
            $this->reportNotifications,
            fn (array $notification): bool => $notification['id'] !== $reportId,
        ));
    }

    #[Computed]
    public function selectedReport(): ?Report
    {
        if (! $this->previewId) {
            return null;
        }

        return Report::published()
            ->whereKey($this->previewId)
            ->where('file_type', Report::TYPE_PDF)
            ->first();
    }

    /** @return list<string> */
    #[Computed]
    public function availableYears(): array
    {
        return array_values(Report::published()
            ->select('report_year')
            ->distinct()
            ->orderByDesc('report_year')
            ->pluck('report_year')
            ->push(now()->year)
            ->unique()
            ->sortDesc()
            ->map(fn (int $year): string => (string) $year)
            ->values()
            ->all());
    }

    /**
     * @return array{documents: int, bytes: int, formats: array<string, int>, periods: array<string, int>, drafts: int|null, monthly: list<array{label: string, pdf: int, word: int, excel: int, total: int}>}
     */
    #[Computed]
    public function statistics(): array
    {
        $query = Report::published()->where('report_year', (int) $this->year);
        $totals = (clone $query)->selectRaw('COUNT(*) as documents, COALESCE(SUM(file_size), 0) as bytes')->first();

        $formats = (clone $query)
            ->selectRaw('file_type, COUNT(*) as total')
            ->groupBy('file_type')
            ->pluck('total', 'file_type');

        $periods = (clone $query)
            ->selectRaw('period_type, COUNT(*) as total')
            ->groupBy('period_type')
            ->pluck('total', 'period_type');

        $monthly = [];

        foreach (range(1, 12) as $month) {
            $monthDate = Carbon::now()->setDate((int) $this->year, $month, 1);
            $monthDate->locale('fr');

            $monthly[$month] = [
                'label' => $monthDate->translatedFormat('M'),
                'pdf' => 0,
                'word' => 0,
                'excel' => 0,
                'total' => 0,
            ];
        }

        (clone $query)->get(['file_type', 'published_at'])->each(function (Report $report) use (&$monthly): void {
            if ($report->published_at === null) {
                return;
            }

            $month = (int) Carbon::parse($report->published_at)->format('n');
            $formatKey = match ($report->file_type) {
                Report::TYPE_PDF => 'pdf',
                Report::TYPE_WORD => 'word',
                Report::TYPE_EXCEL => 'excel',
                default => null,
            };

            if ($formatKey !== null) {
                $monthly[$month][$formatKey]++;
                $monthly[$month]['total']++;
            }
        });

        $documents = (int) ($totals->documents ?? 0);
        $isAdministrator = auth()->user()?->isAdmin() ?? false;
        $formats = collect([
            Report::TYPE_PDF => (int) ($formats[Report::TYPE_PDF] ?? 0),
            Report::TYPE_WORD => (int) ($formats[Report::TYPE_WORD] ?? 0),
            Report::TYPE_EXCEL => (int) ($formats[Report::TYPE_EXCEL] ?? 0),
        ]);

        return [
            'documents' => $documents,
            'bytes' => (int) ($totals->bytes ?? 0),
            'formats' => $formats->all(),
            'periods' => [
                Report::PERIOD_ANNUAL => (int) ($periods[Report::PERIOD_ANNUAL] ?? 0),
                Report::PERIOD_QUARTERLY => (int) ($periods[Report::PERIOD_QUARTERLY] ?? 0),
                Report::PERIOD_MONTHLY => (int) ($periods[Report::PERIOD_MONTHLY] ?? 0),
            ],
            'drafts' => $isAdministrator
                ? Report::query()
                    ->where('status', Report::STATUS_DRAFT)
                    ->where('report_year', (int) $this->year)
                    ->count()
                : null,
            'monthly' => array_values($monthly),
        ];
    }

    /** @return Builder<Report> */
    protected function reportsQuery(string $periodType): Builder
    {
        $searchTerms = preg_split('/\s+/u', trim($this->search), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return Report::published()
            ->where('report_year', (int) $this->year)
            ->where('period_type', $periodType)
            ->when($this->format !== '', fn (Builder $query): Builder => $query->where('file_type', $this->format))
            ->when($searchTerms !== [], function (Builder $query) use ($searchTerms): Builder {
                return $query->where(function (Builder $query) use ($searchTerms): void {
                    foreach ($searchTerms as $searchTerm) {
                        $query->where(function (Builder $termQuery) use ($searchTerm): void {
                            $term = '%'.$searchTerm.'%';

                            $termQuery->whereLike('title', $term)
                                ->orWhereLike('description', $term)
                                ->orWhereLike('original_filename', $term)
                                ->orWhereHas('project', fn (Builder $projectQuery): Builder => $projectQuery
                                    ->whereLike('title', $term));
                        });
                    }
                });
            });
    }

    private function normalizeSearch(string $search): string
    {
        $normalizedSearch = preg_replace('/\s+/u', ' ', trim($search)) ?? '';

        return mb_substr($normalizedSearch, 0, 120);
    }

    /**
     * @param  Builder<Report>  $query
     * @return Builder<Report>
     */
    private function applyReportSort(Builder $query): Builder
    {
        return match ($this->sort) {
            'oldest' => $query->orderBy('published_at')->orderBy('id'),
            'title_asc' => $query->orderBy('title')->orderByDesc('published_at')->orderBy('id'),
            'title_desc' => $query->orderByDesc('title')->orderByDesc('published_at')->orderBy('id'),
            default => $query->orderByDesc('published_at')->orderByDesc('id'),
        };
    }

    public function render(): View
    {
        $periodReports = [];

        foreach ([
            Report::PERIOD_ANNUAL => 'annualPage',
            Report::PERIOD_QUARTERLY => 'quarterlyPage',
            Report::PERIOD_MONTHLY => 'monthlyPage',
        ] as $periodType => $pageName) {
            $periodReports[$periodType] = $this->applyReportSort(
                $this->reportsQuery($periodType)->with('project')
            )
                ->paginate(5, ['*'], $pageName);
        }

        return view('livewire.reports.report-dashboard', [
            'periodReports' => $periodReports,
            'statistics' => $this->statistics,
            'availableYears' => $this->availableYears,
            'selectedReport' => $this->selectedReport,
            'canDownload' => auth()->user()?->isAdmin() ?? false,
        ]);
    }

    private function resetReportPages(): void
    {
        foreach (['annualPage', 'quarterlyPage', 'monthlyPage'] as $pageName) {
            $this->resetPage($pageName);
        }
    }
}
