<?php

define('FILAMENT_NAV', [
    'polling_interval' => '10s',
    'reports_widget_sort' => -1,
    'stat_overview_sort' => 3,
    'multi_widget_sort' => 0,
    'is_discoverable_app_info' => true,
    'is_discoverable_stat_overview' => false,
    'is_discoverable_reports_widget' => false,
    'user' => [
        'icon' => 'heroicon-o-user-group',
        'iconx' => 'heroicon-s-user-group',
        'slug' => 'users-accounts',
        'label' => 'Users',
        'description' => 'The number of Users',
        'group' => 'Accounts',
        'sort' => 0
    ],
    'guests' => [
        'icon' => 'heroicon-o-puzzle-piece',
        'iconx' => 'heroicon-s-puzzle-piece',
        'slug' => 'guest users',
        'label' => 'Guests',
        'description' => 'User Accounts assigned as Guests',
        'group' => 'Accounts',
        'sort' => 1
    ],
    'testimonials' => [
        'icon' => 'heroicon-o-chat-bubble-bottom-center-text',
        'iconx' => 'heroicon-s-chat-bubble-bottom-center-text',
        'slug' => 'user-testimonials',
        'label' => 'Testimonials',
        'description' => 'Testimonials updated by users',
        'group' => 'Accounts',
        'sort' => 2
    ],
    'page_section' => [
        'icon' => 'heroicon-o-rectangle-stack',
        'iconx' => 'heroicon-s-rectangle-stack',
        'slug' => 'page-categories',
        'label' => 'Page Categories',
        'description' => 'The sections for parent & child grouping',
        'group' => 'Dynamic Views',
        'sort' => 0
    ],
    'page' => [
        'icon' => 'heroicon-o-square-3-stack-3d',
        'iconx' => 'heroicon-s-square-3-stack-3d',
        'slug' => 'pages',
        'label' => 'Pages',
        'description' => 'The number of Pages: default & created',
        'group' => 'Dynamic Views',
        'sort' => 1
    ],
    'team_members' => [
        'icon' => 'heroicon-o-hand-raised',
        'iconx' => 'heroicon-s-hand-raised',
        'slug' => 'team-members',
        'label' => 'Team Members',
        'description' => 'Members of your Team',
        'group' => 'Dynamic Views',
        'sort' => 2
    ],
    'content_small' => [
        'icon' => 'heroicon-o-document-text',
        'iconx' => 'heroicon-s-document-text',
        'slug' => 'small-content',
        'label' => 'Small Content',
        'description' => 'Small Content of pages',
        'group' => 'Dynamic Views',
        'sort' => 3
    ],
    'content_large' => [
        'icon' => 'heroicon-o-document-chart-bar',
        'iconx' => 'heroicon-s-document-chart-bar',
        'slug' => 'large-content',
        'label' => 'Large Content',
        'description' => 'Large Content of pages',
        'group' => 'Dynamic Views',
        'sort' => 4
    ],
    'settings_app' => [
        'icon' => 'heroicon-o-wrench-screwdriver',
        'iconx' => 'heroicon-s-wrench-screwdriver',
        'slug' => 'app-settings',
        'label' => 'App settings',
        'description' => 'General configuration applied to the site',
        'group' => 'Settings',
        'sort' => 0
    ],
    'settings_socials' => [
        'icon' => 'heroicon-o-swatch',
        'iconx' => 'heroicon-s-swatch',
        'slug' => 'social-settings',
        'label' => 'Social settings',
        'description' => 'Social Media configuration applied to the site',
        'group' => 'Settings',
        'sort' => 1
    ],
    'settings_tokens' => [
        'icon' => 'heroicon-o-cog-8-tooth',
        'iconx' => 'heroicon-s-cog-8-tooth',
        'slug' => 'tokens-settings',
        'label' => 'Tokens settings',
        'description' => 'Tokens configuration applied to the site',
        'group' => 'Settings',
        'sort' => 3
    ],
    'settings_user' => [
        'icon' => 'heroicon-o-user-plus',
        'iconx' => 'heroicon-s-user-plus',
        'slug' => 'user-settings',
        'label' => 'My settings',
        'description' => 'User configuration applied to my account',
        'group' => 'Settings',
        'sort' => 4
    ],
    'profiles' => [
        'icon' => 'heroicon-o-identification',
        'iconx' => 'heroicon-s-identification',
        'slug' => 'my-profile',
        'label' => 'My Profile',
        'description' => 'Profile of my account',
        'group' => 'Settings',
        'sort' => 5
    ],
    'categories' => [
        'icon' => 'heroicon-o-tag',
        'iconx' => 'heroicon-s-tag',
        'slug' => 'posts-categories',
        'label' => 'Posts Categories',
        'description' => 'Categories for Posts',
        'group' => 'Blog',
        'sort' => 0
    ],
    'posts' => [
        'icon' => 'heroicon-o-calendar-date-range',
        'iconx' => 'heroicon-s-calendar-date-range',
        'slug' => 'posts-updates',
        'label' => 'Posts',
        'description' => 'Updated Posts by users',
        'group' => 'Blog',
        'sort' => 1
    ],
    'comments' => [
        'icon' => 'heroicon-o-chat-bubble-left-right',
        'iconx' => 'heroicon-s-chat-bubble-left-right',
        'slug' => 'posts-comments',
        'label' => 'Comments',
        'description' => 'Comments on Posts & Pages by users',
        'group' => 'Feedbacks',
        'sort' => 0
    ],
    'reactions' => [
        'icon' => 'heroicon-o-hand-thumb-up',
        'iconx' => 'heroicon-s-hand-thumb-up',
        'slug' => 'posts-reactions',
        'label' => 'Reactions',
        'description' => 'Reactions on Posts & Pages by users',
        'group' => 'Feedbacks',
        'sort' => 1
    ],
    'ratings' => [
        'icon' => 'heroicon-o-star',
        'iconx' => 'heroicon-s-star',
        'slug' => 'posts-ratings',
        'label' => 'Ratings',
        'description' => 'Ratings on Posts & Pages by users',
        'group' => 'Feedbacks',
        'sort' => 2
    ],
    'broadcasts' => [
        'icon' => 'heroicon-o-signal',
        'iconx' => 'heroicon-s-signal',
        'slug' => 'app-broadcasts',
        'label' => 'App Broadcasts',
        'description' => 'Broadcasts Messages',
        'group' => 'Broadcasts',
        'sort' => 0
    ],
    'gallery_images' => [
        'icon' => 'heroicon-o-photo',
        'iconx' => 'heroicon-s-photo',
        'slug' => 'app-gallery',
        'label' => 'App Gallery',
        'description' => 'Images uploaded in gallery, carousel or both',
        'group' => 'Gallery',
        'sort' => 0
    ],
    'contact_form' => [
        'icon' => 'heroicon-o-map-pin',
        'iconx' => 'heroicon-s-map-pin',
        'slug' => 'contact-form',
        'label' => 'Contact Form',
        'description' => 'Images uploaded in gallery, carousel or both',
        'group' => 'Mails',
        'sort' => 0
    ],
    'direct_messages' => [
        'icon' => 'heroicon-o-envelope',
        'iconx' => 'heroicon-s-envelope',
        'slug' => 'direct-messages',
        'label' => 'Direct Messages',
        'description' => 'Images uploaded in gallery, carousel or both',
        'group' => 'Mails',
        'sort' => 1
    ],
    'direct_replies' => [
        'icon' => 'heroicon-o-envelope-open',
        'iconx' => 'heroicon-s-envelope-open',
        'slug' => 'direct-replies',
        'label' => 'Direct Replies',
        'description' => 'Images uploaded in gallery, carousel or both',
        'group' => 'Mails',
        'sort' => 2
    ],
    'newsletter_subscribers' => [
        'icon' => 'heroicon-o-users',
        'iconx' => 'heroicon-s-users',
        'slug' => 'newsletter-subscribers',
        'label' => 'Newsletter Subscribers',
        'description' => 'Images uploaded in gallery, carousel or both',
        'group' => 'Newsletters',
        'sort' => 0
    ],
    'newsletter_messages' => [
        'icon' => 'heroicon-o-newspaper',
        'iconx' => 'heroicon-s-newspaper',
        'slug' => 'newsletter-messages',
        'label' => 'Newsletter Messages',
        'description' => 'Images uploaded in gallery, carousel or both',
        'group' => 'Newsletters',
        'sort' => 1
    ],
    'newsletter_logs' => [
        'icon' => 'heroicon-o-chart-bar',
        'iconx' => 'heroicon-s-chart-bar',
        'slug' => 'newsletter-logs',
        'label' => 'Newsletter Logs',
        'description' => 'Images uploaded in gallery, carousel or both',
        'group' => 'Newsletters',
        'sort' => 2
    ],
    'timelines' => [
        'icon' => 'heroicon-o-sparkles',
        'iconx' => 'heroicon-s-sparkles',
        'slug' => 'timelines',
        'label' => 'Timelines',
        'description' => 'Types of Events to be recorded in chronological order with media',
        'group' => 'Chronology',
        'sort' => 0
    ],
    'timeline_records' => [
        'icon' => 'heroicon-o-queue-list',
        'iconx' => 'heroicon-s-queue-list',
        'slug' => 'timeline-records',
        'label' => 'Timeline Records',
        'description' => 'Created chronological events with media types',
        'group' => 'Chronology',
        'sort' => 0
    ],
    'timeline_images' => [
        'icon' => 'heroicon-o-presentation-chart-bar',
        'iconx' => 'heroicon-s-presentation-chart-bar',
        'slug' => 'timeline-images',
        'label' => 'Timeline Images',
        'description' => 'Images included in timeline records',
        'group' => 'Chronology',
        'sort' => 1
    ],
    'timeline_audios' => [
        'icon' => 'heroicon-o-musical-note',
        'iconx' => 'heroicon-s-musical-note',
        'slug' => 'timeline-audios',
        'label' => 'Timeline Audios',
        'description' => 'Audios included in timeline records',
        'group' => 'Chronology',
        'sort' => 2
    ],
    'timeline_videos' => [
        'icon' => 'heroicon-o-video-camera',
        'iconx' => 'heroicon-s-video-camera',
        'slug' => 'timeline-videos',
        'label' => 'Timeline Videos',
        'description' => 'Videos included in timeline records',
        'group' => 'Chronology',
        'sort' => 3
    ],
    'logs' => [
        'icon' => 'heroicon-o-star',
        'iconx' => 'heroicon-s-star',
        'slug' => 'logs',
        'label' => 'Logs',
        'description' => 'Types of chronological records in text only',
        'group' => 'Chronology',
        'sort' => 4
    ],
    'log_records' => [
        'icon' => 'heroicon-o-table-cells',
        'iconx' => 'heroicon-s-table-cells',
        'slug' => 'log-records',
        'label' => 'Log Records',
        'description' => 'Text only record of events',
        'group' => 'Chronology',
        'sort' => 5
    ],
    'image_scroller' => [
        'icon' => 'heroicon-o-wallet',
        'iconx' => 'heroicon-s-wallet',
        'slug' => 'image-scroller',
        'label' => 'Image Scroller',
        'description' => 'Infinite scroller for images',
        'group' => 'Scroller',
        'sort' => 0
    ],
    'note_scroller' => [
        'icon' => 'heroicon-o-window',
        'iconx' => 'heroicon-s-window',
        'slug' => 'note-scroller',
        'label' => 'Note Scroller',
        'description' => 'Infinite scroller for text',
        'group' => 'Scroller',
        'sort' => 1
    ],
]);

define('FILAMENT_CHARTS', [
    'users' => [
        'heading' => 'Users',
        'label' => 'User Accounts created',
        'type' => 'line',
        'sort' => 1,
        'is_discoverable' => false,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'monthly'
    ],
    'blog_posts' => [
        'heading' => 'Posts',
        'label' => 'Blog posts created',
        'type' => 'bar',
        'sort' => 2,
        'is_discoverable' => false,
        'color_name' => 'info',
        'bg_color' => '#FF0000',
        'border_color' => '#000000',
        'default_filter' => 'monthly'
    ],
    'contact_mail_user' => [
        'heading' => 'User Mails',
        'label' => 'User mails sent from contact form',
        'type' => 'line',
        'sort' => 4,
        'is_discoverable' => true,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'monthly'
    ],
    'contact_mail_guest' => [
        'heading' => 'Guest Mails',
        'label' => 'Guest mails sent from contact form',
        'type' => 'line',
        'sort' => 5,
        'is_discoverable' => true,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'monthly'
    ],
    'ratings' => [
        'heading' => 'Ratings',
        'label' => 'Pages ratings',
        'type' => 'line',
        'sort' => 6,
        'is_discoverable' => true,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'monthly'
    ],
    'comments' => [
        'heading' => 'Comments',
        'label' => 'Posts & Pages comments',
        'type' => 'line',
        'sort' => 7,
        'is_discoverable' => true,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'year'
    ],
    'reactions' => [
        'heading' => 'Reactions',
        'label' => 'Posts & Pages reactions',
        'type' => 'line',
        'sort' => 8,
        'is_discoverable' => true,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'monthly'
    ],
    'newsletter_subscribers' => [
        'heading' => 'Subscribers',
        'label' => 'Newsletter Subscribers created',
        'type' => 'line',
        'sort' => 9,
        'is_discoverable' => false,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'year'
    ],
    'newsletter_log' => [
        'heading' => 'Newsletters',
        'label' => 'Newsletter Mails sent',
        'type' => 'line',
        'sort' => 10,
        'is_discoverable' => false,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'monthly'
    ],
    'received_messages' => [
        'heading' => 'Received DM',
        'label' => 'My received messages',
        'type' => 'line',
        'sort' => 11,
        'is_discoverable' => true,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'monthly'
    ],
    'sent_messages' => [
        'heading' => 'Sent DM',
        'label' => 'My sent messages',
        'type' => 'line',
        'sort' => 12,
        'is_discoverable' => true,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'monthly'
    ],
    'direct_messages' => [
        'heading' => 'Users DM',
        'label' => 'Sent & received DM by Users',
        'type' => 'line',
        'sort' => 13,
        'is_discoverable' => true,
        'color_name' => 'info',
        'bg_color' => '#C0C0C0',
        'border_color' => '#FF0CA0',
        'default_filter' => 'year'
    ],
]);

define('MULTIWIDGET_DISPLAY_NAME', [
    'reports' => 'Reports',
    'stats' => 'Stats',
    'users' => 'Users',
    'newsletters' => 'Newsletters',
    'subscribers' => 'Subscribers',
    'posts' => 'Blog Posts',
]);

define('ALLOWED_MIMES', [
    'contact_upload' => 'jpg,jpeg,png,gif,zip,pdf,doc,docx',
    'dm_image' => 'jpg,jpeg,png,gif',
    'dm_file' => 'jpg,jpeg,png,gif,zip,pdf,doc,docx,xls,xlsx,mp4,mp3',
]);
