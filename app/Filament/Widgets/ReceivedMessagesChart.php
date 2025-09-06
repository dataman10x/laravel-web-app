<?php

namespace App\Filament\Widgets;

use App\Models\DirectMessages;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Facades\Auth;

class ReceivedMessagesChart extends ChartWidget
{
    protected static ?int $sort = FILAMENT_CHARTS['received_messages']['sort'];
    protected static bool $isDiscovered = FILAMENT_CHARTS['received_messages']['is_discoverable'];
    protected static ?string $heading = FILAMENT_CHARTS['received_messages']['heading'];
    protected static string $color = FILAMENT_CHARTS['received_messages']['color_name'];
    public ?string $filter = FILAMENT_CHARTS['received_messages']['default_filter'];
    protected static ?string $pollingInterval = FILAMENT_NAV['polling_interval'];

    protected function getData(): array
    {
        $data = $this->processData();

        return [
            'datasets' => [
                [
                    'label' => FILAMENT_CHARTS['received_messages']['label'],
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'backgroundColor' => FILAMENT_CHARTS['received_messages']['bg_color'],
                    'borderColor' => FILAMENT_CHARTS['received_messages']['border_color'],
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return FILAMENT_CHARTS['received_messages']['type'];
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
        $meId = Auth::id();

        if($activeFilter == $filters['year']) {
            $data = Trend::query(
                DirectMessages::where('target_id', $meId)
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
                DirectMessages::where('target_id', $meId)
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
                DirectMessages::where('target_id', $meId)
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
                DirectMessages::where('target_id', $meId)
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
                DirectMessages::where('target_id', $meId)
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
                DirectMessages::where('target_id', $meId)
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
                DirectMessages::where('target_id', $meId)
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
                DirectMessages::where('target_id', $meId)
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
}
