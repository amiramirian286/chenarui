<?php

namespace App\Providers;

use App\Models\Blog;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Filament\Tables\Table;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Social;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use View;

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
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();
        
        Table::$defaultDateDisplayFormat = 'j F Y';
        Table::$defaultDateTimeDisplayFormat = 'j F Y / H:i';
        
        
        View::composer(['layout.header', 'components.float-button', 'components.user-sidebar', 'components.price-item', 'main.app_development', 'main.digital_marketing', 'main.faq', 'main.faq', 'main.seo','main.web_development', 'main.graphic', 'shop.shop'], function ($view) {
            $data = [
                'shop_name' => 'خدمات شرکت برنامه نویسی چنارخیام',
                'contacts' => Contact::all(),
                'direct_call' => Contact::where('is_direct', 1)->first(),
                'socials' => Social::all(),
                'impo_blogs' => Blog::where('impo', '1')->get(),
                'header_phone' => Contact::where('type','phone')->first(),
                'header_categories' => Category::where('show_menu',1)->orderBy('sort', 'ASC')->get(),
                'route_name'=>Route::currentRouteName(),
                'menu_cart'=>Auth::check() ? Cart::where('user_id', Auth::id() )->get() :Cart::where('user_key', Session::get('user_key'))->whereNotNull('user_key')->get() 
            ];
            $view->with($data);
        });
    }
}
