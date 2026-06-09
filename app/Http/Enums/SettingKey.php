<?php

namespace App\Http\Enums;

enum SettingKey: string
{
    // Global Keys
    case EXTERNAL_VOTER_REGISTRATION = 'external_voter_registration';
    case TABLES_ENCRYPTION = 'tables_encryption';
    case SYSTEM_MAINTENANCE = 'system_maintenance';
    case UI_THEMES = 'ui_themes';
    case FEATURE_BETA_DASHBOARD = 'feature_beta_dashboard';
    case SYSTEM_LANGUAGES = 'system_languages';
    case SYSTEM_CURRENCY = 'system_currency';
    case VOTER_ACTIVATION_MODE = 'voter_activation_mode';
    case PAYMENT_METHODS = 'payment_methods';

        // Tenant Keys
    case AUTH_EXTERNAL_REGISTRATION = 'auth_external_registration_active_status';
    case FEATURE_DYNAMIC_PAGE_LOADING = 'feature_dynamic_page_loading';


        // New separate UI property keys
    case COLOR_SCHEME = 'color_scheme';
    case PRIMARY_COLOR = 'primary_color';
    case LAYOUT = 'layout';
    case DENSITY = 'density';

    /**
     * Define the Scope directly here
     */
    public function scope(): string
    {
        return match ($this) {
            self::AUTH_EXTERNAL_REGISTRATION,
            self::FEATURE_DYNAMIC_PAGE_LOADING => 'tenant',
            default => 'global',
        };
    }

    /**
     * Define the Strategy directly here
     */
    public function strategy(): string
    {
        return match ($this) {
            self::EXTERNAL_VOTER_REGISTRATION,
            self::TABLES_ENCRYPTION,
            self::VOTER_ACTIVATION_MODE => 'on_write',
            default => 'dynamic_load',
        };
    }

    /**
     * Available options for the JSON blob
     */
    public function options(): array
    {
        return match ($this) {
            self::EXTERNAL_VOTER_REGISTRATION,
            self::SYSTEM_MAINTENANCE,
            self::AUTH_EXTERNAL_REGISTRATION,
            self::FEATURE_BETA_DASHBOARD => [
                ['key' => 'enabled', 'name' => 'Enabled', 'is_editable' => false],
                ['key' => 'disabled', 'name' => 'Disabled', 'is_editable' => true],
            ],

            self::TABLES_ENCRYPTION => [
                ['key' => 'voter_registrations', 'name' => 'Voter Registrations', 'columns' => ['email', 'phone_number', 'national_id'], 'algorithm' => 'AES-256-GCM', 'is_editable' => true],
                ['key' => 'candidates', 'name' => 'Candidates', 'columns' => null, 'algorithm' => 'AES-256-GCM', 'is_editable' => true],
                ['key' => 'votes', 'name' => 'Votes', 'columns' => null, 'algorithm' => null, 'is_editable' => true],
            ],

            // self::UI_THEMES => [
            //     ['key' => 'dark', 'name' => 'Dark Mode', 'config' => ['primary_color' => '#1E1E1E'], 'is_editable' => false],
            //     ['key' => 'light', 'name' => 'Light Mode', 'config' => ['primary_color' => '#FFFFFF'], 'is_editable' => false],
            //     ['key' => 'solarized', 'name' => 'Solarized', 'config' => ['primary_color' => '#002B36'], 'is_editable' => true],
            // ],

            // {"state":{"colorScheme":"dark","primaryColor":"#6366F1","layout":"vertical","density":"wide"},"version":0}

            // {"state":{"colorScheme":"light","primaryColor":"#282A42","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"light","primaryColor":"#6366F1","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"light","primaryColor":"#22C55E","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"light","primaryColor":"#F97316","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"light","primaryColor":"#EF4444","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"light","primaryColor":"#0EA5E9","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"light","primaryColor":"#282A42","layout":"vertical","density":"wide"},"version":0}

            // {"state":{"colorScheme":"dark","primaryColor":"#282A42","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#6366F1","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#22C55E","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#F97316","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#EF4444","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#0EA5E9","layout":"vertical","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#282A42","layout":"vertical","density":"wide"},"version":0}

            // {"state":{"colorScheme":"dark","primaryColor":"#282A42","layout":"vertical/collapsed","density":"wide/compact"},"version":0}

            // {"state":{"colorScheme":"dark","primaryColor":"#6366F1","layout":"collapsed","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#22C55E","layout":"collapsed","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#F97316","layout":"collapsed","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#EF4444","layout":"collapsed","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#0EA5E9","layout":"collapsed","density":"wide"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#282A42","layout":"collapsed","density":"wide"},"version":0}

            // {"state":{"colorScheme":"dark","primaryColor":"#6366F1","layout":"collapsed","density":"compact"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#22C55E","layout":"collapsed","density":"compact"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#F97316","layout":"collapsed","density":"compact"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#EF4444","layout":"collapsed","density":"compact"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#0EA5E9","layout":"collapsed","density":"compact"},"version":0}
            // {"state":{"colorScheme":"dark","primaryColor":"#282A42","layout":"collapsed","density":"compact"},"version":0}


            self::UI_THEMES => [
                [
                    'key' => 'dark',
                    'name' => 'Dark Mode',
                    'config' =>
                    [
                        'primary_color' => '#6366F1',
                        'layout' => 'vertical',
                        'density' => 'wide',
                    ],
                    'is_editable' => false
                ],
                [
                    'key' => 'light',
                    'name' => 'Light Mode',
                    'config' => ['primary_color' => '#FFFFFF'],
                    'is_editable' => false
                ],
                [
                    'key' => 'solarized',
                    'name' => 'Solarized',
                    'config' => ['primary_color' => '#002B36'],
                    'is_editable' => true
                ],
            ],

            self::UI_THEMES => [
                // LIGHT THEMES
                [
                    'key' => 'light-indigo',
                    'name' => 'Light Indigo',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'light',
                            'primaryColor' => '#6366F1',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => false,
                ],
                [
                    'key' => 'light-slate',
                    'name' => 'Light Slate',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'light',
                            'primaryColor' => '#282A42',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => false,
                ],
                [
                    'key' => 'light-emerald',
                    'name' => 'Light Emerald',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'light',
                            'primaryColor' => '#22C55E',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'light-orange',
                    'name' => 'Light Orange',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'light',
                            'primaryColor' => '#F97316',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'light-red',
                    'name' => 'Light Red',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'light',
                            'primaryColor' => '#EF4444',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'light-sky',
                    'name' => 'Light Sky Blue',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'light',
                            'primaryColor' => '#0EA5E9',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],

                // DARK THEMES
                [
                    'key' => 'dark-slate',
                    'name' => 'Dark Slate',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#282A42',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => false,
                ],
                [
                    'key' => 'dark-indigo',
                    'name' => 'Dark Indigo',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#6366F1',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => false,
                ],
                [
                    'key' => 'dark-emerald',
                    'name' => 'Dark Emerald',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#22C55E',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-orange',
                    'name' => 'Dark Orange',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#F97316',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-red',
                    'name' => 'Dark Red',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#EF4444',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-sky',
                    'name' => 'Dark Sky Blue',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#0EA5E9',
                            'layout' => 'vertical',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],

                [
                    'key' => 'dark-collapsed-indigo-wide',
                    'name' => 'Dark Indigo (Collapsed · Wide)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#6366F1',
                            'layout' => 'collapsed',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-emerald-wide',
                    'name' => 'Dark Emerald (Collapsed · Wide)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#22C55E',
                            'layout' => 'collapsed',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-orange-wide',
                    'name' => 'Dark Orange (Collapsed · Wide)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#F97316',
                            'layout' => 'collapsed',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-red-wide',
                    'name' => 'Dark Red (Collapsed · Wide)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#EF4444',
                            'layout' => 'collapsed',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-sky-wide',
                    'name' => 'Dark Sky Blue (Collapsed · Wide)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#0EA5E9',
                            'layout' => 'collapsed',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-slate-wide',
                    'name' => 'Dark Slate (Collapsed · Wide)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#282A42',
                            'layout' => 'collapsed',
                            'density' => 'wide',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => false,
                ],

                //

                [
                    'key' => 'dark-collapsed-indigo-compact',
                    'name' => 'Dark Indigo (Collapsed · Compact)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#6366F1',
                            'layout' => 'collapsed',
                            'density' => 'compact',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-emerald-compact',
                    'name' => 'Dark Emerald (Collapsed · Compact)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#22C55E',
                            'layout' => 'collapsed',
                            'density' => 'compact',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-orange-compact',
                    'name' => 'Dark Orange (Collapsed · Compact)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#F97316',
                            'layout' => 'collapsed',
                            'density' => 'compact',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-red-compact',
                    'name' => 'Dark Red (Collapsed · Compact)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#EF4444',
                            'layout' => 'collapsed',
                            'density' => 'compact',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-sky-compact',
                    'name' => 'Dark Sky Blue (Collapsed · Compact)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#0EA5E9',
                            'layout' => 'collapsed',
                            'density' => 'compact',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => true,
                ],
                [
                    'key' => 'dark-collapsed-slate-compact',
                    'name' => 'Dark Slate (Collapsed · Compact)',
                    'config' => [
                        'state' => [
                            'colorScheme' => 'dark',
                            'primaryColor' => '#282A42',
                            'layout' => 'collapsed',
                            'density' => 'compact',
                        ],
                        'version' => 0,
                    ],
                    'is_editable' => false,
                ],

            ],


            self::COLOR_SCHEME => [
                ['key' => 'light', 'name' => 'Light', 'is_editable' => true],
                ['key' => 'dark', 'name' => 'Dark', 'is_editable' => true],
            ],
            self::PRIMARY_COLOR => [
                ['key' => '#282A42', 'name' => 'Slate', 'is_editable' => false],
                ['key' => '#6366F1', 'name' => 'Indigo', 'is_editable' => false],
                ['key' => '#22C55E', 'name' => 'Emerald', 'is_editable' => true],
                ['key' => '#F97316', 'name' => 'Orange', 'is_editable' => true],
                ['key' => '#EF4444', 'name' => 'Red', 'is_editable' => true],
                ['key' => '#0EA5E9', 'name' => 'Sky Blue', 'is_editable' => true],
            ],
            self::LAYOUT => [
                ['key' => 'vertical', 'name' => 'Vertical', 'is_editable' => true],
                ['key' => 'collapsed', 'name' => 'Collapsed', 'is_editable' => true],
            ],
            self::DENSITY => [
                ['key' => 'wide', 'name' => 'Wide', 'is_editable' => true],
                ['key' => 'compact', 'name' => 'Compact', 'is_editable' => true],
            ],


            self::SYSTEM_LANGUAGES => [
                ['key' => 'en', 'name' => 'English', 'native' => 'English', 'is_editable' => false],
                ['key' => 'bn', 'name' => 'Bengali', 'native' => 'বাংলা', 'is_editable' => true],
                ['key' => 'fr', 'name' => 'French', 'native' => 'Français', 'is_editable' => true],
                ['key' => 'es', 'name' => 'Spanish', 'native' => 'Español', 'is_editable' => true],
            ],

            self::SYSTEM_CURRENCY => [
                ['key' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'is_editable' => false],
                ['key' => 'BDT', 'name' => 'Bangladeshi Taka', 'symbol' => '৳`', 'is_editable' => false],
                ['key' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'is_editable' => true],
            ],

            self::VOTER_ACTIVATION_MODE => [
                ['key' => 'automatic', 'name' => 'Automatic', 'is_editable' => false],
                ['key' => 'manual_admin', 'name' => 'Manual Admin Approval', 'is_editable' => true],
                ['key' => 'payment_verification', 'name' => 'Payment Verified', 'is_editable' => true],
            ],

            self::FEATURE_DYNAMIC_PAGE_LOADING => [
                ['key' => 'lazy', 'name' => 'Lazy Loading', 'is_editable' => true],
                ['key' => 'eager', 'name' => 'Eager Loading', 'is_editable' => true],
            ],

            self::PAYMENT_METHODS => [
                ['key' => 'stripe', 'name' => 'Stripe', 'is_editable' => true],
                ['key' => 'paypal', 'name' => 'PayPal', 'is_editable' => true],
                ['key' => 'bkash', 'name' => 'bKash', 'is_editable' => true],
                ['key' => 'nagad', 'name' => 'Nagad', 'is_editable' => true],
            ],
        };
    }

    /**
     * Default selected value
     */
    public function selected(): mixed
    {
        return match ($this) {
            self::TABLES_ENCRYPTION => ['voter_registrations', 'candidates'],
            self::UI_THEMES => 'dark',
            self::SYSTEM_LANGUAGES => 'en',
            self::SYSTEM_CURRENCY => 'USD',
            self::VOTER_ACTIVATION_MODE => 'manual_admin',
            self::FEATURE_DYNAMIC_PAGE_LOADING => 'lazy',
            self::PAYMENT_METHODS => 'stripe',

            self::COLOR_SCHEME => 'light',
            self::PRIMARY_COLOR => '#282A42',
            self::LAYOUT => 'vertical',
            self::DENSITY => 'wide',
            default => 'enabled',
        };
    }

    /**
     * Description for both the table column and the JSON blob
     */
    public function description(): string
    {
        return match ($this) {
            self::EXTERNAL_VOTER_REGISTRATION => 'Toggle for external voter registration',
            self::TABLES_ENCRYPTION => 'Table-level encryption toggle for voting tables',
            self::SYSTEM_MAINTENANCE => 'System maintenance toggle',
            self::UI_THEMES => 'Global UI theme settings',
            self::AUTH_EXTERNAL_REGISTRATION => 'Tenant external registration toggle',
            self::FEATURE_DYNAMIC_PAGE_LOADING => 'Dynamic page loading configuration',
            self::FEATURE_BETA_DASHBOARD => 'Enable beta dashboard feature flag',
            self::SYSTEM_LANGUAGES => 'Global language configuration',
            self::SYSTEM_CURRENCY => 'Global currency configuration',
            self::VOTER_ACTIVATION_MODE => 'Logic for voter activation and eligibility',
            self::PAYMENT_METHODS => 'Available payment methods for transactions',
            self::COLOR_SCHEME => 'UI color scheme preference',
            self::PRIMARY_COLOR => 'Primary color for the UI theme',
            self::LAYOUT => 'Layout style for the application UI',
            self::DENSITY => 'UI density settings for compactness',

        };
    }
}
