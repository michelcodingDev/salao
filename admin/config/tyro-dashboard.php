<?php

use App\Models\Attraction;
use App\Models\Faq;
use App\Models\GalleryPhoto;
use App\Models\MenuItem;
use App\Models\Package;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Video;

return [
    /*
    |--------------------------------------------------------------------------
    | Route Configuration
    |--------------------------------------------------------------------------
    |
    | Configure the dashboard routes prefix and middleware.
    |
    */
    'routes' => [
        'prefix' => env('TYRO_DASHBOARD_PREFIX', 'dashboard'),
        'middleware' => ['web', 'auth'],
        'name_prefix' => 'tyro-dashboard.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Roles
    |--------------------------------------------------------------------------
    |
    | Users with these roles will have full access to admin features
    | (user management, role management, privilege management, settings).
    |
    */
    'admin_roles' => ['admin', 'super-admin'],

    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    |
    | The user model to use throughout the dashboard.
    |
    */
    'user_model' => env('TYRO_DASHBOARD_USER_MODEL', 'App\Models\User'),

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    |
    | Default pagination settings for lists.
    |
    */
    'pagination' => [
        'users' => 15,
        'roles' => 15,
        'privileges' => 15,
    ],

    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    |
    | Customize the dashboard appearance.
    |
    */
    'branding' => [
        'app_name' => env('TYRO_DASHBOARD_APP_NAME', 'Espaço Vila Renata'),
        'logo' => env('TYRO_DASHBOARD_LOGO', '/images/logo-vila-renata.webp'),
        'logo_height' => env('TYRO_DASHBOARD_LOGO_HEIGHT', '32px'),
        'favicon' => env('TYRO_DASHBOARD_FAVICON', '/images/logo-vila-renata.webp'),

        // Sidebar colors (supports any CSS color value: hex, rgb, hsl, etc.)
        'sidebar_bg' => env('TYRO_DASHBOARD_SIDEBAR_BG', '#0e0e0e'), // Background color for sidebar
        'sidebar_text' => env('TYRO_DASHBOARD_SIDEBAR_TEXT', '#f8fafc'), // Text color for sidebar
        'sidebar_primary' => env('TYRO_DASHBOARD_SIDEBAR_PRIMARY', '#333333'), // Highlight color for sidebar
        'sidebar_accent' => env('TYRO_DASHBOARD_SIDEBAR_ACCENT', '#f5f5f5'), // Hover color for sidebar
        'sidebar_accent_foreground' => env('TYRO_DASHBOARD_SIDEBAR_ACCENT_FOREGROUND', '#171717'), // Hover text color for sidebar
        'sidebar_header_border' => env('TYRO_DASHBOARD_SIDEBAR_HEADER_BORDER', '#333c56'), // Separator color for sidebar
        'sidebar_accordion_compact' => filter_var(env('TYRO_DASHBOARD_SIDEBAR_ACCORDION_COMPACT', false), FILTER_VALIDATE_BOOLEAN),
        'sidebar_accordion_open_sections' => (int) env('TYRO_DASHBOARD_SIDEBAR_ACCORDION_OPEN_SECTIONS', 1),
        'sidebar_logo' => env('TYRO_DASHBOARD_SIDEBAR_LOGO', '/images/logo-vila-renata.webp'),
        'sidebar_logo_shape' => env('TYRO_DASHBOARD_SIDEBAR_LOGO_SHAPE', 'rectangle'), // circle | rectangle
        'sidebar_logo_border_radius' => env('TYRO_DASHBOARD_SIDEBAR_LOGO_BORDER_RADIUS', '0'), // CSS corner radius for rectangle logos
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Bar
    |--------------------------------------------------------------------------
    |
    | Configuration for the admin notice bar displayed at the top of the dashboard.
    |
    */
    'admin_bar' => [
        'enabled' => env('TYRO_DASHBOARD_ADMIN_BAR_ENABLED', false),
        'message' => env('TYRO_DASHBOARD_ADMIN_BAR_MESSAGE', ''),
        'bg_color' => env('TYRO_DASHBOARD_ADMIN_BAR_BG_COLOR', '#000000'),
        'text_color' => env('TYRO_DASHBOARD_ADMIN_BAR_TEXT_COLOR', '#ffffff'),
        'align' => env('TYRO_DASHBOARD_ADMIN_BAR_ALIGN', 'left'),
        'height' => env('TYRO_DASHBOARD_ADMIN_BAR_HEIGHT', '40px'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Collapsible Sidebar
    |--------------------------------------------------------------------------
    |
    | Enable or disable the collapsible sidebar feature.
    |
    */
    'collapsible_sidebar' => env('TYRO_DASHBOARD_COLLAPSIBLE_SIDEBAR', true),

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    |
    | Enable or disable specific dashboard features.
    |
    */
    'features' => [
        'user_management' => true,
        'role_management' => true,
        'privilege_management' => true,
        'settings_management' => true,
        'profile_management' => true,
        'invitation_system' => env('TYRO_DASHBOARD_ENABLE_INVITATION', true),
        'audit_logs' => env('TYRO_DASHBOARD_ENABLE_AUDIT_LOGS', false),
        'system_settings' => env('TYRO_DASHBOARD_ENABLE_SYSTEM_SETTINGS', true),
        'smtp_settings' => env('TYRO_DASHBOARD_ENABLE_SMTP_SETTINGS', true),
        'emailer' => env('TYRO_DASHBOARD_ENABLE_EMAILER', false),
        'checkpoints' => env('TYRO_DASHBOARD_ENABLE_CHECKPOINTS', true),
        'health' => env('TYRO_DASHBOARD_ENABLE_HEALTH', true),
        'log_viewer' => env('TYRO_DASHBOARD_ENABLE_LOG_VIEWER', true),
        'show_roles_menu' => env('TYRO_DASHBOARD_SHOW_ROLES_MENU', true),
        'show_privileges_menu' => env('TYRO_DASHBOARD_SHOW_PRIVILEGES_MENU', true),
        'show_resources_menu' => env('TYRO_DASHBOARD_SHOW_RESOURCES_MENU', true),
        'activity_log' => false, // Future feature
        'profile_photo_upload' => env('TYRO_DASHBOARD_ENABLE_PROFILE_PHOTO', false),
        'gravatar' => env('TYRO_DASHBOARD_ENABLE_GRAVATAR', false),
        'heartbeat' => env('TYRO_DASHBOARD_ENABLE_HEARTBEAT', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Heartbeat
    |--------------------------------------------------------------------------
    |
    | Online-user detection window (in seconds) for the cache-based heartbeat.
    | Should be at least twice the 5-minute frontend interval so a single
    | missed beat does not mark a user offline.
    |
    */
    'heartbeat_ttl' => (int) env('TYRO_DASHBOARD_HEARTBEAT_TTL', 600),

    /*
    |--------------------------------------------------------------------------
    | Protected Resources
    |--------------------------------------------------------------------------
    |
    | Resources that cannot be deleted through the dashboard.
    |
    */
    'protected' => [
        'roles' => ['admin', 'super-admin', 'user'],
        'users' => [], // Add user IDs that cannot be deleted
    ],

    /*
    |--------------------------------------------------------------------------
    | Dashboard Widgets
    |--------------------------------------------------------------------------
    |
    | Configure which widgets appear on the dashboard home.
    |
    */
    'widgets' => [
        'stats' => true,
        'recent_users' => true,
        'role_distribution' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    |
    | Configure dashboard notifications behavior.
    |
    */
    'notifications' => [
        'show_flash_messages' => true,
        'auto_dismiss_seconds' => 5,
        'notification_style' => env('TYRO_DASHBOARD_NOTIFICATION_STYLE', 'legacy'), // 'legacy' or 'toast'
        'toast_position' => env('TYRO_DASHBOARD_TOAST_POSITION', 'bottom-right'), // 'top-right' or 'bottom-right'
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Configuration
    |--------------------------------------------------------------------------
    |
    | Configure default settings for file uploads in resources.
    |
    */
    'uploads' => [
        'disk' => env('TYRO_DASHBOARD_UPLOAD_DISK', 'public'),
        'directory' => env('TYRO_DASHBOARD_UPLOAD_DIRECTORY', 'uploads'),
        'auto_delete_on_resource_delete' => env('TYRO_DASHBOARD_AUTO_DELETE_UPLOADS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Profile Photo Configuration
    |--------------------------------------------------------------------------
    |
    | Configure settings for user profile photos and gravatar support.
    |
    */
    'profile_photo' => [
        'disk' => env('TYRO_DASHBOARD_PROFILE_PHOTO_DISK', 'public'),
        'directory' => env('TYRO_DASHBOARD_PROFILE_PHOTO_DIRECTORY', 'profile_images'),
        'max_size' => env('TYRO_DASHBOARD_PROFILE_PHOTO_MAX_SIZE', 10240), // in KB (default 10MB)
        'width' => env('TYRO_DASHBOARD_PROFILE_PHOTO_WIDTH', 400),
        'height' => env('TYRO_DASHBOARD_PROFILE_PHOTO_HEIGHT', 400),
        'quality' => env('TYRO_DASHBOARD_PROFILE_PHOTO_QUALITY', 90),
        'crop_position' => env('TYRO_DASHBOARD_PROFILE_PHOTO_CROP', 'center'), // top, center, bottom
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'auto_delete_on_user_delete' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Dynamic Resources (CRUD)
    |--------------------------------------------------------------------------
    |
    | Define your resources here to automatically generate CRUD interfaces.
    |
    */
    'resources' => [
        'attractions' => [
            'model' => Attraction::class,
            'title' => 'Atrações',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>',
            'roles' => ['admin', 'manager', 'editor'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Título', 'rules' => 'required', 'sortable' => true],
                'selo' => ['type' => 'text', 'label' => 'Selo', 'sortable' => true],
                'description' => ['type' => 'textarea', 'label' => 'Descrição', 'hide_in_index' => true],
                'accent' => ['type' => 'text', 'label' => 'Acento', 'hide_in_index' => true],
                'credit' => ['type' => 'text', 'label' => 'Crédito', 'hide_in_index' => true],
                'credit_url' => ['type' => 'url', 'label' => 'URL Crédito', 'hide_in_index' => true],
                'image' => ['type' => 'file', 'label' => 'Imagem'],
                'sort_order' => ['type' => 'number', 'label' => 'Ordem', 'default' => 0, 'sortable' => true, 'hide_in_index' => true, 'hide_in_form' => true],
                'is_active' => ['type' => 'checkbox', 'label' => 'Ativo', 'default' => true, 'sortable' => true],
            ],
        ],
        'menu_items' => [
            'model' => MenuItem::class,
            'title' => 'Cardápio',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 19.22l5.21-5.21a2 2 0 010-2.83L17.77 6.59l7.17 7.17a2 2 0 010 2.83zM12 14l9-5-9-5-9 5 9 5z" /></svg>',
            'roles' => ['admin', 'manager', 'editor'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Nome', 'rules' => 'required', 'sortable' => true],
                'short_name' => ['type' => 'text', 'label' => 'Nome Curto', 'hide_in_index' => true],
                'category' => ['type' => 'text', 'label' => 'Categoria', 'sortable' => true],
                'description' => ['type' => 'textarea', 'label' => 'Descrição', 'hide_in_index' => true],
                'tags' => ['type' => 'json', 'label' => 'Tags', 'hide_in_index' => true],
                'icon' => ['type' => 'text', 'label' => 'Ícone', 'hide_in_index' => true],
                'accent' => ['type' => 'text', 'label' => 'Acento', 'hide_in_index' => true],
                'image' => ['type' => 'file', 'label' => 'Imagem'],
                'packages' => ['type' => 'json', 'label' => 'Pacotes', 'hide_in_index' => true],
                'sort_order' => ['type' => 'number', 'label' => 'Ordem', 'default' => 0, 'sortable' => true, 'hide_in_index' => true, 'hide_in_form' => true],
                'is_active' => ['type' => 'checkbox', 'label' => 'Ativo', 'default' => true, 'sortable' => true],
            ],
        ],
        'gallery_photos' => [
            'model' => GalleryPhoto::class,
            'title' => 'Galeria',
            'singular_title' => 'Galeria',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>',
            'roles' => ['admin', 'manager', 'editor'],
            'fields' => [
                'image' => ['type' => 'file', 'label' => 'Imagem', 'rules' => 'required'],
                'label' => ['type' => 'text', 'label' => 'Título', 'sortable' => true],
                'position_x' => ['type' => 'number', 'label' => 'Posição X', 'default' => 0, 'hide_in_index' => true, 'hide_in_form' => true],
                'position_y' => ['type' => 'number', 'label' => 'Posição Y', 'default' => 0, 'hide_in_index' => true, 'hide_in_form' => true],
                'depth_z' => ['type' => 'number', 'label' => 'Profundidade', 'default' => 0, 'hide_in_index' => true, 'hide_in_form' => true],
                'rotation' => ['type' => 'number', 'label' => 'Rotação', 'default' => 0, 'hide_in_index' => true, 'hide_in_form' => true],
                'width' => ['type' => 'number', 'label' => 'Largura', 'default' => 14, 'hide_in_index' => true, 'hide_in_form' => true],
                'mobile_x' => ['type' => 'number', 'label' => 'Mobile X', 'default' => 0, 'hide_in_index' => true, 'hide_in_form' => true],
                'mobile_y' => ['type' => 'number', 'label' => 'Mobile Y', 'default' => 0, 'hide_in_index' => true, 'hide_in_form' => true],
                'color' => ['type' => 'text', 'label' => 'Cor', 'hide_in_index' => true, 'hide_in_form' => true],
                'sort_order' => ['type' => 'number', 'label' => 'Ordem', 'default' => 0, 'sortable' => true, 'hide_in_index' => true, 'hide_in_form' => true],
                'is_active' => ['type' => 'checkbox', 'label' => 'Ativo', 'default' => true, 'sortable' => true],
            ],
        ],
        'packages' => [
            'model' => Package::class,
            'title' => 'Planos',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
            'roles' => ['admin', 'manager', 'editor'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Título', 'rules' => 'required', 'sortable' => true],
                'slug' => ['type' => 'text', 'label' => 'Slug', 'rules' => 'required', 'hide_in_index' => true],
                'tagline' => ['type' => 'text', 'label' => 'Subtítulo', 'sortable' => true],
                'accent' => ['type' => 'text', 'label' => 'Acento', 'hide_in_index' => true],
                'bg' => ['type' => 'text', 'label' => 'Fundo', 'hide_in_index' => true],
                'featured' => ['type' => 'checkbox', 'label' => 'Destaque', 'default' => false, 'sortable' => true, 'hide_in_index' => true],
                'prices' => ['type' => 'json', 'label' => 'Preços', 'hide_in_index' => true],
                'features_repeater' => ['type' => 'feature_list', 'label' => 'O que terá no plano', 'hide_in_index' => true],
                'sort_order' => ['type' => 'number', 'label' => 'Ordem', 'default' => 0, 'sortable' => true, 'hide_in_index' => true, 'hide_in_form' => true],
                'is_active' => ['type' => 'checkbox', 'label' => 'Ativo', 'default' => true, 'sortable' => true],
            ],
            'accent' => ['type' => 'text', 'label' => 'Acento', 'hide_in_index' => true, 'hide_in_form' => true],
            'bg' => ['type' => 'text', 'label' => 'Fundo', 'hide_in_index' => true, 'hide_in_form' => true],
        ],
        'testimonials' => [
            'model' => Testimonial::class,
            'title' => 'Depoimentos',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>',
            'roles' => ['admin', 'manager', 'editor'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Nome', 'rules' => 'required', 'sortable' => true],
                'role' => ['type' => 'text', 'label' => 'Cargo', 'hide_in_index' => true],
                'text' => ['type' => 'textarea', 'label' => 'Depoimento', 'rules' => 'required', 'hide_in_index' => true],
                'rating' => ['type' => 'number', 'label' => 'Avaliação', 'default' => 5, 'sortable' => true],
                'source' => ['type' => 'text', 'label' => 'Fonte', 'hide_in_index' => true],
                'sort_order' => ['type' => 'number', 'label' => 'Ordem', 'default' => 0, 'sortable' => true, 'hide_in_index' => true, 'hide_in_form' => true],
                'is_active' => ['type' => 'checkbox', 'label' => 'Ativo', 'default' => true, 'sortable' => true],
            ],
        ],
        'faqs' => [
            'model' => Faq::class,
            'title' => 'FAQs',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.213 0 4.137.47 5.82 1.253M6 5c0 .952-.168 1.84-.5 2.347a5 5 0 011.218-.346c1.395-.278 2.885-.176 4.065.433M6 17c0 .952-.168 1.84-.5 2.347a5 5 0 011.218-.346c1.395-.278 2.885-.176 4.065.433m0 0c.386-.042.767-.168 1.055-.345.203-.123.47-.293.797-.514.376-.254.527-.596.527-.99v-.01c0-.392-.151-.734-.527-.99-.327-.221-.594-.391-.797-.514-.288-.177-.669-.303-1.055-.345zM8 13c0 .952-.168 1.84-.5 2.347a5 5 0 011.218-.346c1.395-.278 2.885-.176 4.065.433M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z" /></svg>',
            'roles' => ['admin', 'manager', 'editor'],
            'fields' => [
                'question' => ['type' => 'text', 'label' => 'Pergunta', 'rules' => 'required', 'sortable' => true],
                'answer' => ['type' => 'textarea', 'label' => 'Resposta', 'rules' => 'required', 'hide_in_index' => true],
                'sort_order' => ['type' => 'number', 'label' => 'Ordem', 'default' => 0, 'sortable' => true, 'hide_in_index' => true, 'hide_in_form' => true],
                'is_active' => ['type' => 'checkbox', 'label' => 'Ativo', 'default' => true, 'sortable' => true],
            ],
        ],
        'videos' => [
            'model' => Video::class,
            'title' => 'Vídeos',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.5 2l-11 7v7l11-7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M10 13L5 3l4.666 6.668L11 3z"/></svg>',
            'roles' => ['admin', 'manager', 'editor'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Título', 'rules' => 'required', 'sortable' => true],
                'subtitle' => ['type' => 'text', 'label' => 'Subtítulo', 'hide_in_index' => true],
                'src' => ['type' => 'text', 'label' => 'URL do Vídeo (YouTube/Vimeo)', 'rules' => 'nullable|url', 'hide_in_index' => true, 'help_text' => 'Cole a URL de incorporação do YouTube/Vimeo. Deixe vazio se for usar o upload abaixo.'],
                'video_file' => ['type' => 'file', 'label' => 'Upload do Vídeo', 'rules' => 'nullable|file|mimetypes:video/mp4,video/webm|max:102400', 'help_text' => 'Opcional: arraste ou clique para enviar MP4/WebM. O Tipo vira "self" automaticamente.', 'hide_in_index' => true],
                'type' => ['type' => 'select', 'label' => 'Tipo', 'options' => ['youtube', 'vimeo', 'self'], 'sortable' => true, 'help_text' => 'É ajustado automaticamente: "self" para arquivo enviado, YouTube/Vimeo pela URL informada.'],
                'cover' => ['type' => 'text', 'label' => 'Capa', 'help_text' => 'URL ou caminho da imagem de capa (miniatura).'],
                'sort_order' => ['type' => 'number', 'label' => 'Ordem', 'sortable' => true, 'hide_in_index' => true, 'hide_in_form' => true],
                'is_active' => ['type' => 'checkbox', 'label' => 'Ativo', 'default' => true, 'sortable' => true],
                'is_main' => ['type' => 'checkbox', 'label' => 'Vídeo Principal', 'default' => false, 'sortable' => true, 'hide_in_index' => true],
            ],
        ],
        'site_settings' => [
            'model' => SiteSetting::class,
            'title' => 'Configurações do Site',
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 01.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a2 2 0 010 2.83a1.65 1.65 0 01-1.82-.33 1.65 1.65 0 01-1-1.51L12 4.5h4a1.5 1.5 0 010 3H6a1.5 1.5 0 010-3h4a1.5 1.5 0 011-.51z"/><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.2l.06.06c.39.39.39 1.02 0 1.41l-.06.06a2 2 0 01-2.83 0l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a2 2 0 010 2.83a1.65 1.65 0 01-1.82-.33 1.65 1.65 0 01-1-1.51L6.66 7.5h-4a1.5 1.5 0 010-3H4c-.27 0-.52.08-.75.27l.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a2 2 0 010 2.83a1.65 1.65 0 01-1 .51H4a1.5 1.5 0 010 3h1a1.5 1.5 0 011 .51l.06-.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a2 2 0 010-2.83A2 2 0 014 6.66v4a1.5 1.5 0 011.5 1.5v4a1.5 1.5 0 01-1 1.51z" /></svg>',
            'roles' => ['admin', 'manager', 'editor'],
            'fields' => [
                'key' => ['type' => 'text', 'label' => 'Chave', 'rules' => 'required', 'sortable' => true],
                'value' => ['type' => 'textarea', 'label' => 'Valor', 'sortable' => true],
                'hero_title' => ['type' => 'text', 'label' => 'Título do Hero', 'sortable' => true],
                'hero_lead' => ['type' => 'textarea', 'label' => 'Subtítulo do Hero', 'sortable' => true],
                'hero_video_type' => ['type' => 'select', 'label' => 'Tipo do Vídeo do Hero', 'options' => ['youtube', 'vimeo', 'self'], 'sortable' => true],
                'hero_video_src' => ['type' => 'text', 'label' => 'URL/Arquivo do Vídeo do Hero', 'sortable' => true],
                'hero_video_cover' => ['type' => 'text', 'label' => 'Capa do Vídeo do Hero', 'sortable' => true],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resource UI Settings
    |--------------------------------------------------------------------------
    |
    | Configure the appearance and behavior of resource forms and lists.
    |
    */
    'resource_ui' => [
        'show_global_errors' => env('TYRO_SHOW_GLOBAL_ERRORS', true),
        'show_field_errors' => env('TYRO_SHOW_FIELD_ERRORS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Disable Examples
    |--------------------------------------------------------------------------
    |
    | If this is true, the "Examples" section in the sidebar will be hidden
    | and the example routes will be disabled.
    |
    */
    'disable_examples' => env('TYRO_DASHBOARD_DISABLE_EXAMPLES', false),

    /*
    |--------------------------------------------------------------------------
    | Log Viewer
    |--------------------------------------------------------------------------
    |
    | Configure the admin log viewer for application log files in storage/logs.
    |
    */
    'log_viewer' => [
        'max_read_bytes' => env('TYRO_DASHBOARD_LOG_MAX_READ_BYTES', 16777216), // tail cap: 16MB
        'per_page' => 25,
    ],

    /*
    |--------------------------------------------------------------------------
    | Media
    |--------------------------------------------------------------------------
    |
    | Configure media library API keys for external image import providers.
    |
    */
    'media' => [
        'max_size' => env('TYRO_DASHBOARD_MEDIA_MAX_SIZE', 10240),
        'gallery_columns' => (int) env('TYRO_DASHBOARD_MEDIA_GALLERY_COLUMNS', 6),
        'api_keys' => [
            'freepik' => env('TYRO_DASHBOARD_FREEPIK_KEY'),
            'pexels' => env('TYRO_DASHBOARD_PEXELS_KEY'),
            'unsplash' => env('TYRO_DASHBOARD_UNSPLASH_ACCESS_KEY'),
            'pixabay' => env('TYRO_DASHBOARD_PIXABAY_KEY'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Markdown Editor
    |--------------------------------------------------------------------------
    |
    | Configure the assets used by the `<x-tyro-dashboard-editor>` component
    | (EasyMDE). Override these URLs to point at pinned or self-hosted copies.
    |
    */
    'editor' => [
        'css_url' => env('TYRO_DASHBOARD_EDITOR_CSS', 'https://cdn.jsdelivr.net/npm/easymde@2.20.0/dist/easymde.min.css'),
        'js_url' => env('TYRO_DASHBOARD_EDITOR_JS', 'https://cdn.jsdelivr.net/npm/easymde@2.20.0/dist/easymde.min.js'),
    ],
];
