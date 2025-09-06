<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class UserChart extends ChartWidget
{
    protected static ?int $sort = FILAMENT_CHARTS['users']['sort'];
    protected static bool $isDiscovered = FILAMENT_CHARTS['users']['is_discoverable'];
    protected static ?string $heading = FILAMENT_CHARTS['users']['heading'];
    protected static string $color = FILAMENT_CHARTS['users']['color_name'];
    public ?string $filter = FILAMENT_CHARTS['users']['default_filter'];
    protected static ?string $pollingInterval = FILAMENT_NAV['polling_interval'];

    protected function getData(): array
    {
        // return [
        //     'datasets' => [
        //         [
        //             'label' => 'Blog posts created',
        //             'data' => [0, 10, 5, 2, 21, 32, 45, 74, 65, 45, 77, 89],
        //             'backgroundColor' => '#FF0000',
        //             'borderColor' => '#000000',
        //         ],
        //     ],
        //     'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        // ];
        
        $data = $this->processData();

        return [
            'datasets' => [
                [
                    'label' => FILAMENT_CHARTS['users']['label'],
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'backgroundColor' => FILAMENT_CHARTS['users']['bg_color'],
                    'borderColor' => FILAMENT_CHARTS['users']['border_color'],
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return FILAMENT_CHARTS['users']['type'];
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
                User::whereNotNull('email_verified_at')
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
                User::whereNotNull('email_verified_at')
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
                User::whereNotNull('email_verified_at')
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
                User::whereNotNull('email_verified_at')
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
                User::whereNotNull('email_verified_at')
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
                User::whereNotNull('email_verified_at')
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
                User::whereNotNull('email_verified_at')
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
                User::whereNotNull('email_verified_at')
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

    public function getDisplayName(): string {
        return MULTIWIDGET_DISPLAY_NAME['users'];
    }
}
