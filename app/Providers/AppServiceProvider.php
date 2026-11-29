<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (file_exists($helper = app_path('helpers.php'))) {
            require_once $helper;
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Share global ACF options and normalized site brand data with all views (memoized once per HTTP request)
        View::composer('*', function ($view) {
            $req = request();
            if ($req->attributes->has('sbf_site_options') && $req->attributes->has('sbf_site_brand')) {
                $view->with('site_options', $req->attributes->get('sbf_site_options'));
                $view->with('site_brand', $req->attributes->get('sbf_site_brand'));
                return;
            }

            try {
                if (Schema::hasTable('acf_field_values')) {
                    $options = \App\Models\AcfFieldValue::where('entity_type', 'option')
                        ->where('entity_id', 0)
                        ->get()
                        ->mapWithKeys(fn ($rec) => [$rec->field_name => $rec->formatted_value])
                        ->all();
                } else {
                    $options = [];
                }
            } catch (\Throwable $e) {
                $options = [];
            }

            $siteBrand = $this->buildSiteBrand($options);
            $req->attributes->set('sbf_site_options', $options);
            $req->attributes->set('sbf_site_brand', $siteBrand);

            $view->with('site_options', $options);
            $view->with('site_brand', $siteBrand);
        });

        // Share active navigation menus with all frontend views
        View::composer('frontend.layout', function ($view) {
            try {
                if (Schema::hasTable('menus')) {
                    $headerMenu = Menu::where('location', 'header')
                        ->where('is_active', true)
                        ->with('items')
                        ->first();

                    $footerQuickMenu = Menu::where('location', 'footer_quick')
                        ->where('is_active', true)
                        ->with(['items'])
                        ->first();

                    $footerServicesMenu = Menu::where('location', 'footer_services')
                        ->where('is_active', true)
                        ->with(['items'])
                        ->first();

                    $view->with(compact('headerMenu', 'footerQuickMenu', 'footerServicesMenu'));
                }
            } catch (\Throwable $e) {
                // Fallback gracefully if database is unreachable
            }
        });
    }

    /**
     * Build the normalized global site brand payload from ACF options.
     */
    private function buildSiteBrand(array $options): array
    {
        $company = is_array($options['company_information'] ?? null) ? $options['company_information'] : [];

        $resolveAsset = fn ($path) => (!empty($path) && is_string($path))
            ? (Str::startsWith($path, ['http://', 'https://']) ? $path : asset($path))
            : null;

        $setting = function (string $key): ?string {
            try {
                return Schema::hasTable('settings') ? Setting::get($key) : null;
            } catch (\Throwable $e) {
                return null;
            }
        };

        $phone = !empty($company['phone_number'])
            ? $company['phone_number']
            : ($options['primary_phone_number'] ?? $setting('contact_phone'));

        $siteName = $company['company_name']
            ?? $company['site_name']
            ?? $options['site_name']
            ?? $setting('site_name')
            ?? '';

        return [
            'site_name' => $siteName,
            'logo_url' => $resolveAsset($options['header_logo'] ?? null),
            'favicon_url' => $resolveAsset($options['site_favicon'] ?? null) ?? asset('frontend/assets/images/sayo.svg'),
            'phone' => $phone,
            'phone_raw' => !empty($company['phone_number'])
                ? preg_replace('/[^\d+]/', '', (string) $company['phone_number'])
                : ($setting('contact_phone_raw') ?: (!empty($phone) ? preg_replace('/[^\d+]/', '', (string) $phone) : null)),
            'email' => !empty($company['email_address']) ? $company['email_address'] : ($options['primary_support_email'] ?? $setting('contact_email')),
            'address' => !empty($company['address']) ? $company['address'] : $setting('contact_address'),
            'office_address' => !empty($company['office_address'])
                ? $company['office_address']
                : (!empty($company['address']) ? $company['address'] : ($options['office_address'] ?? $setting('contact_address'))),
            'service_area' => !empty($company['service_area']) ? $company['service_area'] : ($options['service_area'] ?? $setting('service_area')),
            'abn' => !empty($company['abn']) ? $company['abn'] : ($options['abn'] ?? $setting('abn')),
            'acn' => !empty($company['acn']) ? $company['acn'] : ($options['acn'] ?? $setting('acn')),
            'google_map_embed' => !empty($company['google_map_embed']) ? $company['google_map_embed'] : null,
            'footer_tagline' => !empty($company['footer_tagline']) ? $company['footer_tagline'] : ($options['footer_tagline'] ?? $setting('site_tagline')),
            'footer_intro' => !empty($company['footer_intro']) ? $company['footer_intro'] : ($options['footer_intro'] ?? $setting('site_intro')),
            'footer_copyright' => !empty($company['footer_copyright']) ? $company['footer_copyright'] : ($options['footer_copyright_notice'] ?? null),
            'announcement' => $options['header_announcement_bar'] ?? null,
            'header_cta' => is_array($options['header_cta_button'] ?? null) ? $options['header_cta_button'] : null,
            'social_follow' => is_array($options['social_follow'] ?? null) ? $options['social_follow'] : [],
        ];
    }
}
