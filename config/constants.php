<?php

/*
 * App settings
 */
return [
    'superadmin_id' => 1,
    'admin_id' => 2,
    'max_navigation_items' => 4,
    'max_search_result' => 20,
    'max_broadcast_items' => 20,
    'max_featured_items' => 6,
    'min_comment_words' => 3,
    'max_comment_chars' => 499,
    'min_testimonial_words' => 3,
    'max_testimonial_chars' => 499,
    'max_mail_chars' => 2000,
    'max_mail_upload' => 5,
    'max_dm_file_upload' => 2,
    'max_newsletter_upload' => 10,
    'max_gallery_upload' => 20,
    'max_timeline_image_upload' => 10,
    'max_timeline_audio_upload' => 5,
    'max_timeline_video_upload' => 3,
    'max_comment_avatars_display' => 3,
    'max_replies_preview' => 7,
    'max_image_size' => 1024 * 2,
    'max_audio_size' => 1024 * 10,
    'max_video_size' => 1024 * 30,
    'thumb_size' => 300,
    'page_paginator_max' => 8,
    'comment_paginator_max' => 10,
    'messenger_paginator_max' => 20,
    'items_paginator_max' => 3,
    'views_cooldown_hours_max' => 3,
    'notify_duration' => 4000,
    'polling_interval' => 10,
    'maintenance_secret' => 'xxx-unlock',
    'default_user_role' => 'registered',
    'guest_ref_name' => 'guest',
    'default_typing_text' => 'Welcome to our Site',
    'disks' => [
        'thumbs' => 'thumbs',
        'avatar' => 'avatar',
        'team' => 'team',
        'page' => 'page',
        'post' => 'post',
        'gallery' => 'gallery',
        'content' => 'content',
        'content_small' => 'content_small',
        'profile' => 'profile',
        'about' => 'about',
        'guests' => 'guests',
        'attachments' => 'attachments',
        'newsletters' => 'newsletters',
        'messenger' => 'messenger',
        'timelines' => 'timelines',
        'records' => 'records',
        'logs' => 'logs',
        'infinite_scroller' => 'infinite_scroller'
    ],
    'file_extensions' => [
        'image' => ['jpg', 'jpeg', 'png', 'gif'],
        'audio' => ['mp3', 'aac', 'wav'],
        'video' => ['mp4'],
        'pdf' => ['pdf']
    ],
    'file_mimetypes' => [
        'image' => [
            'image/jpeg',
            'image/webp',
            'image/jpeg',
            'image/gif',
            'image/png',
            'image/bmp'
        ],
        'audio' => [
            'audio/mpeg',
            'audio/basic',
            'audio/midi',
            'audio/mp4',
            'audio/x-aiff'
        ],
        'video' => [
            'video/mp4',
            'video/mpeg',
            'video/x-msvideo',
            'video/ogg',
            'video/webm',
            'video/3gpp',
            'video/quicktime',
        ],
        'pdf' => [
            'application/pdf',
            'application/x-pdf'
        ]
    ],
    'cookies' => [
        'superadmin_activation_key' => 'superadmin-activation-key',
        'admin_activation_key' => 'admin-activation-key',
        'pages' => '-pages-'
    ],
    'enable_email_verification' => false,
    'filament_custom_nav_label' => 'External',
    'url_paths' => [
        'superadmin_login' => 'superadmin/login'
    ],
    'inline_notice_mode' => 1,
    'notice_types' => [
        'info' => 'info',
        'success' => 'success',
        'warning' => 'warning',
        'danger' => 'danger',
        'message' => 'message'
    ],
    'default_images_paths' => [
        'no_image' => 'demo/no-image.jpg',
        'avatar' => 'demo/avatar.png',
        'timeline_avatar' => 'demo/timeline-avatar.jpeg',
        'record_avatar' => 'demo/record-avatar.jpg',
        'admin_page' => 'demo/admin.jpg',
        '404_page' => 'demo/404.jpg',
        'groups_page' => 'demo/groups.jpg',
        'inactive_admin_page' => 'demo/inactive-admin-page.png',
        'register_page' => 'demo/register.png',
        'profile_page' => 'demo/profile.png',
        'settings_page' => 'demo/settings.png',
        'site_page' => 'demo/site.jpg',
        'blog_page' => 'demo/blog.jpg'
    ],
    'default_sound_paths' => [
        'info' => 'storage/sounds/info-1.mp3',
        'success' => 'storage/sounds/success-1.mp3',
        'warning' => 'storage/sounds/warning-1.mp3',
        'danger' => 'storage/sounds/error-1.mp3',
        'message' => 'storage/sounds/message-1.mp3'
    ],
    'carousel_interval_speeds' => [
        'very_slow' => 10000,
        'slow' => 8000,
        'normal' => 4000,
        'fast' => 2000,
        'very_fast' => 1000,
        'bullet' => 500,
        'atomic' => 100
    ],
    'reactions_icons' => [
        'like' => [
            'name' => 'Like',
            'icon' => 'heroicon-s-hand-thumb-up'
        ],
        'love' => [
            'name' => 'Love',
            'icon' => 'heroicon-s-heart'
        ],
        'dislike' => [
            'name' => 'Dislike',
            'icon' => 'heroicon-s-hand-thumb-down'
        ],
        'sad' => [
            'name' => 'Sad',
            'icon' => 'heroicon-s-face-frown'
        ]
    ],
    'search_types' => [
        'all' => [
            'label' => 'All Categories',
            'key' => 'all'
        ],
        'users' => [
            'label' => 'Users',
            'key' => 'users'
        ],
        'posts' => [
            'label' => 'Posts',
            'key' => 'posts'
        ],
        'pages' => [
            'label' => 'Pages',
            'key' => 'pages'
        ]
    ],
    'broadcasts_types_1' => [
        'ALERT' => 'heroicon-s-bell-alert',
        'ANNOUNCEMENT' => 'heroicon-s-signal',
        'EVENT' => 'heroicon-s-user-group',
        'MESSAGE' => 'heroicon-s-envelope',
        'NEWS' => 'heroicon-s-newspaper',
        'STATISTICS' => 'heroicon-s-chart-pie',
        'TRAINING' => 'heroicon-s-academic-cap',
        'IDEA' => 'heroicon-s-light-bulb',
        'SALES' => 'heroicon-s-shopping-cart',
        'ACHIEVEMENT' => 'heroicon-s-trophy',
        'BONUS' => 'heroicon-s-gift',
        'ACCOUNT' => 'heroicon-s-wrench-screwdriver',
        'WARNING' => 'heroicon-s-exclamation-triangle',
    ],
    'timeline_types_1' => [
        'NONE' => null,
        'ACADEMIC' => 'heroicon-s-academic-cap',
        'TROPHY' => 'heroicon-s-trophy',
        'STAR' => 'heroicon-s-star',
        'GIFT' => 'heroicon-s-gift',
        'PERSON' => 'heroicon-s-user',
        'PEOPLE' => 'heroicon-s-user-group',
        'WALLET' => 'heroicon-s-wallet',
        'DELIVERY' => 'heroicon-s-truck',
        'HOUSE' => 'heroicon-s-home-modern',
        'HEART' => 'heroicon-s-heart'
    ],
    'logs_types_1' => [
        'NONE' => null,
        'TALK' => 'heroicon-s-chat-bubble-left-right',
        'ACTIVITY' => 'heroicon-s-flag',
        'IDEA' => 'heroicon-s-light-bulb',
        'PRODUCT' => 'heroicon-s-shopping-cart',
        'SERVICE' => 'heroicon-s-paper-airplane',
        'BONUS' => 'heroicon-s-gift',
        'STATS' => 'heroicon-s-chart-bar',
        'BILLING' => 'heroicon-s-banknotes',
        'STRUCTURE' => 'heroicon-s-adjustments-vertical',
        'FINANCE' => 'heroicon-s-credit-card',
        'RELEASE' => 'heroicon-s-rocket-launch',
        'BUGFIX' => 'heroicon-s-bug-ant',
        'PATCH' => 'heroicon-s-cpu-chip',
        'FEATURE' => 'heroicon-s-code-bracket-square',
    ],
    'post_extras' => [
        'commenters' => 'commenters',
        'reacters' => 'reacters',
        'raters' => 'raters'
    ],
    'chart_filters' => [
        'today' => 'today',
        'week' => 'week',
        'month' => 'month',
        'year' => 'year',
        'daily' => 'daily',
        'weekly' => 'weekly',
        'monthly' => 'monthly',
        'yearly' => 'yearly'
    ],
    'chart_types' => [
        'line' => 'line',
        'bar' => 'bar',
        'pie' => 'pie',
        'bubble' => 'bubble',
        'doughnut' => 'doughnut',
        'polarArea' => 'polarArea',
        'radar' => 'radar',
        'scatter' => 'scatter'
    ],
    'mail_templates' => [
        'main' => 'main',
        'newsletter' => 'newsletter'
    ],
    'infinite_scroller_speeds' => [
        'slow' => 'slow',
        'normal' => 'norm',
        'fast' => 'fast',
        'bolt' => 'bolt'
    ],
    'gradient_direction_prefix' => 'bg-gradient-to-',
    'gradient_directions' => [
        'NONE' => null,
        'TOP_TO_BOTTOM' => 'b',
        'TOP_TO_BOTTOM_RIGHT' => 'br',
        'TOP_TO_BOTTOM_LEFT' => 'bl',
        'BOTTOM_TO_TOP' => 't',
        'BOTTOM_TO_TOP_RIGHT' => 'tr',
        'BOTTOM_TO_TOP_LEFT' => 'tl',
        'LEFT_TO_RIGHT' => 'r',
        'RIGHT_TO_LEFT' => 'l'
    ],
    'scroller_widths' => [
        'AUTO' => 'auto',
        'LOGO' => '32',
        'SMALL' => '40',
        'LARGE' => '52',
        'VERY_LARGE' => '60',
        'HUGE' => '80'
    ],

    /**
     * DB SCHEMA settings
     * DO NOT CHANGE UNLESS YOU KNOW WHAT YOU ARE DOING
     */
    'guards' => [
        'web' => 'web',
        'api' => 'api',
        'admin' => 'admin'
    ],
    'roles' => [
        'registered' => 'registered',
        'editor' => 'editor',
        'manager' => 'manager',
        'admin' => 'admin',
        'superadmin' => 'superadmin'
    ],
    'roles_ids' => [
        'registered' => 1,
        'editor' => 2,
        'manager' => 3,
        'admin' => 4,
        'superadmin' => 5
    ],
    'boolean_enum_type_1' => ['ACTIVE', 'INACTIVE'],
    'range_enum_type_1' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10'],
    'post_enum_type_1' => ['PUBLISHED', 'DRAFT', 'PENDING'],
    'gallery_enum_type_1' => ['GALLERY', 'SLIDER', 'BOTH'],
    'broadcasts_enum_type_1' => ['ALERT', 'ANNOUNCEMENT', 'EVENT', 'MESSAGE', 'NEWS', 'STATISTICS',
        'TRAINING', 'IDEA', 'SALES', 'ACHIEVEMENT', 'BONUS', 'ACCOUNT', 'WARNING'],
    'timeline_enum_type_1' => ['NONE', 'ACADEMIC', 'TROPHY', 'STAR', 'GIFT', 'PERSON', 
        'PEOPLE', 'WALLET', 'DELIVERY', 'HOUSE', 'HEART'

    ],
    'logs_enum_type_1' => ['NONE', 'TALK', 'IDEA', 'ACTIVITY', 'PRODUCT', 'SERVICE', 'BONUS', 'STATS', 'BILLING', 'STRUCTURE',
        'FINANCE', 'RELEASE', 'BUGFIX', 'PATCH', 'FEATURE'
    ],
    'gradient_direction_enum_type_1' => [
        'NONE',
        'TOP_TO_BOTTOM', 'TOP_TO_BOTTOM_RIGHT', 'TOP_TO_BOTTOM_LEFT',
        'BOTTOM_TO_TOP', 'BOTTOM_TO_TOP_RIGHT', 'BOTTOM_TO_TOP_LEFT',
        'LEFT_TO_RIGHT', 'RIGHT_TO_LEFT'
    ],
    'scroller_width_enum_type_1' => [
        'AUTO',
        'LOGO', 'SMALL', 'LARGE',
        'VERY_LARGE', 'HUGE'
    ],
    'scroller_width_enum_type_2' => [
        'LARGE', 'VERY_LARGE', 'HUGE'
    ],
    'settings_app_keys' => [
        'users_can_register' => 'users_can_register',
        'users_can_login' => 'users_can_login',
        'users_can_comment' => 'users_can_comment',
        'users_can_react' => 'users_can_react',
        'users_can_upload' => 'users_can_upload',
        'carousel_display' => 'carousel_display',
        'carousel_autoplay' => 'carousel_autoplay',
        'notify_sound' => 'notify_sound',
        'inline_alert_mode' => 'inline_alert_mode'
    ],
    'settings_token_keys' => [
        'override_maintenance' => 'override_maintenance',
    ],
    'settings_socials_keys' => [
        'meta' => 'meta',
        'youtube' => 'youtube',
        'github' => 'github',
        'whatsapp' => 'whatsapp',
        'instagram' => 'instagram',
        'x' => 'x',
        'linkedin' => 'linkedin',
        'telegram' => 'telegram',
        'website' => 'website',
        'phone' => 'phone',
        'email' => 'email',
        'contact_form_email' => 'contact_form_email'
    ],
    'settings_user_keys' => [
        'my_about' => 'my_about',
        'my_photos' => 'my_photos',
        'my_socials' => 'my_socials',
        'my_phone' => 'my_phone',
        'my_email' => 'my_email',
        'my_address' => 'my_address'
    ],
    'content_small_keys' => [
        'gallery_intro' => 'gallery_intro',
        'contact_intro' => 'contact_intro',
        'footer_note' => 'footer_note',
        'home_typing_text' => 'home_typing_text'
    ],
    'content_large_keys' => [
        'home_intro' => 'home_intro',
        'pages_intro' => 'pages_intro',
        'posts_intro' => 'posts_intro',
        'about_intro' => 'about_intro',
        'team_intro' => 'team_intro'
    ],
    'profile_type_keys' => [
        'type1' => 'type1',
        'type2' => 'type2',
        'type3' => 'type3',
        'type4' => 'type4',
        'type5' => 'type5'
    ],


];