<?php

namespace App\Filament\Widgets;

use Kenepa\MultiWidget\MultiWidget as MultiWidgetMultiWidget;

// use Filament\Widgets\Widget;

class MultiWidget extends MultiWidgetMultiWidget
{
    protected static ?int $sort = FILAMENT_NAV['multi_widget_sort'];

    public array $widgets = [
        ReportsWidget::class,
        StatsOverview::class,
        UserChart::class,
        NewsletterLogChart::class,
        NewsletterSubscribersChart::class,
        BlogPostChart::class,
        // CommentsChart::class,
        // ContactMailGuestChart::class,
        // ContactMailUserChart::class,
        // DirectMessagesChart::class,
        // RatingsChart::class,
        // ReactionsChart::class,
        // ReceivedMessagesChart::class,
        // SentMessagesChart::class,
        // AppInfoWidget::class,
    ];
}
