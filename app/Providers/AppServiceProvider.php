<?php

namespace App\Providers;

use App\Models\CmsMenu;
use App\Models\CmsInfo;
use App\Models\Setting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        require_once app_path('helpers.php');
         // Share logo across all views
         View::share('logoPath', get_setting('logo_image'));
         View::share('logoWidth', get_setting('logo_width'));
         View::share('copyright', get_setting('copyright'));
         View::share('signature', get_setting('signature'));
         View::share('site_name',get_setting('site_name'));
         View::share('telephone_orders',get_setting('telephone_orders'));
         View::share('email_public',get_setting('email_public'));
         View::share('address',get_setting('address'));
         View::share('city',get_setting('city'));
         View::share('facebook_url',get_setting('facebook_url'));
         View::share('twitter_url',get_setting('twitter_url'));
         View::share('svoronata_text',get_setting('svoronata_text'));
         View::share('staircase_text',get_setting('staircase_text'));
         View::share('footer_title_about_us',get_setting('footer_title_about_us'));
         View::share('footer_title_sitemap',get_setting('footer_title_sitemap'));
         View::share('footer_about_us_en',get_setting('footer_about_us_en'));
         View::share('footer_sitemap_en',get_setting('footer_sitemap_en'));
         
         // Safely override Stripe config after boot
        if (Schema::hasTable('cms_settings')) { 
            Config::set('services.stripe.key', Setting::getValue('stripe_key') ?? env('STRIPE_KEY'));
            Config::set('services.stripe.secret', Setting::getValue('stripe_secret_key') ?? env('STRIPE_SECRET'));
        }
        
        View::composer('layouts.*', function ($view) {
            $menus = CmsMenu::whereIn('status', ['text', 'link'])->orderBy('lft')->get();
            $view->with('cmsMenus', $menus);
        });
        
        $footerAbout = CmsInfo::where('key', 'footer.about')->first();
        View::share('footerAbout', $footerAbout);
    }
}
