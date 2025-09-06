<?php

namespace App\Filament\Widgets;

use App\Models\Reactions;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Facades\Auth;

class ReactionsChart extends ChartWidget
{
    protected static ?int $sort = FILAMENT_CHARTS['reactions']['sort'];
    protected static bool $isDiscovered = FILAMENT_CHARTS['reactions']['is_discoverable'];
    protected static ?string $heading = FILAMENT_CHARTS['reactions']['heading'];
    protected static string $color = FILAMENT_CHARTS['reactions']['color_name'];
    public ?string $filter = FILAMENT_CHARTS['reactions']['default_filter'];
    protected static ?string $pollingInterval = FILAMENT_NAV['polling_interval'];

    protected function getData(): array
    {
        $data = $this->processData();

        return [
            'datasets' => [
                [
                    'label' => FILAMENT_CHARTS['reactions']['label'],
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'backgroundColor' => FILAMENT_CHARTS['reactions']['bg_color'],
                    'borderColor' => FILAMENT_CHARTS['reactions']['border_color'],
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return FILAMENT_CHARTS['reactions']['type'];
    }

    protected function getFilters(): ?array
    {
        return [
            'today' => 'Today',
            'week' => 'This Week',
            'month' => 'This Month',
            'year' => 'This Year',
            'daily' => 'daily',
            'weekly' => 'Weekly',
            'monthly' => 'Monthly',
            'yearly' => 'Yearly',
        ];
    }

    protected function processData()
    {
        $filters = config('constants.chart_filters');
        $activeFilter = $this->filter;
        $data = null;

        if($activeFilter == $filters['year']) {
            $data = Trend::query(
                Reactions::whereNotNull('reaction')
                )
                ->between(
                    start: now()->startOfYear()->subMonths(1),
                    end: now()->endOfYear(),
                )
                ->perMonth()
                ->count();
        }
        elseif($activeFilter == $filters['month']) {
            $data = Trend::query(
                Reactions::whereNotNull('reaction')
                )
                ->between(
                    start: now()->startOfMonth(),
                    end: now()->endOfMonth(),
                )
                ->perDay()
                ->count();
        }
        elseif($activeFilter == $filters['week']) {
            $data = Trend::query(
                Reactions::whereNotNull('reaction')
                )
                ->between(
                    start: now()->startOfWeek(),
                    end: now()->endOfWeek(),
                )
                ->perDay()
                ->count();
        }
        elseif($activeFilter == $filters['today']) {
            $data = Trend::query(
                Reactions::whereNotNull('reaction')
                )
                ->between(
                    start: now()->startOfDay(),
                    end: now()->endOfDay(),
                )
                ->perHour()
                ->count();
        }
        elseif($activeFilter == $filters['yearly']) {
            $data = Trend::query(
                Reactions::whereNotNull('reaction')
                )
                ->between(
                    start: now()->startOfYear()->subYears(10),
                    end: now()->endOfYear(),
                )
                ->perYear()
                ->count();
        }
        elseif($activeFilter == $filters['monthly']) {
            $data = Trend::query(
                Reactions::whereNotNull('reaction')
                )
                ->between(
                    start: now()->startOfYear(),
                    end: now()->endOfYear(),
                )
                ->perMonth()
                ->count();
        }
        elseif($activeFilter == $filters['weekly']) {
            $data = Trend::query(
                Reactions::whereNotNull('reaction')
                )
                ->between(
                    start: now()->startOfYear(),
                    end: now()->endOfYear(),
                )
                ->perWeek()
                ->count();
        }
        else {
            $data = Trend::query(
                Reactions::whereNotNull('reaction')
                )
                ->between(
                    start: now()->startOfYear(),
                    end: now()->endOfYear(),
                )
                ->perDay()
                ->count();
        }

        return $data;
    }

    public static function canView(): bool
    {
        $me = Auth::user();
        
        $getRoles = config('constants.roles');
        $adminRoles = [
            $getRoles['superadmin'],
            $getRoles['admin']
        ];

        $res = $me->hasAnyRole($adminRoles);

        return $res;
    }
}
