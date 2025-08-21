<?php

namespace App\Providers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Generalsetting;
use App\Models\Socialsetting;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        App::bind('path.public', function () {
            return '/home/mm8market/htdocs/www.mm8market.com/public';
        });
        // View::share('ss', Socialsetting::findOrFail(1));

        // $admin_lang = DB::table('admin_languages')->where('is_default', '=', 1)->first();
        // App::setlocale($admin_lang->name);
        // User::chekValidation();

        // view()->composer('*', function ($settings) {
        //     $json_shipping_countries = Generalsetting::where('id', 1)->get('shipping_countries')->first();
        //     $shipping_countries = json_decode($json_shipping_countries->shipping_countries);
        //     $settings->with('shipping_countries', $shipping_countries);

        //     $settings->with(
        //         'gs',
        //         cache()->remember('generalsettings', now()->addDay(), function () {
        //             return DB::table('generalsettings')->first();
        //         }),
        //     );

        //     $settings->with('support', DB::table('pagesettings')->first());

        //     $settings->with(
        //         'seo',
        //         cache()->remember('seotools', now()->addDay(), function () {
        //             return DB::table('seotools')->first();
        //         }),
        //     );

        //     $settings->with(
        //         'socialsetting',
        //         cache()->remember('socialsettings', now()->addDay(), function () {
        //             return DB::table('socialsettings')->first();
        //         }),
        //     );

        //     $settings->with(
        //         'categories',
        //         cache()->remember('categories', now()->addDay(), function () {
        //             return Category::with('subs')->where('status', '=', 1)->get();
        //         }),
        //     );
        //     if (Session::has('language')) {
        //         $data = cache()->remember('session_language', now()->addDay(), function () {
        //             return DB::table('languages')->find(Session::get('language'));
        //         });
        //         $settings->with('lang', $data->code);

        //         $data_results = file_get_contents(public_path() . '/assets/languages/' . $data->file);
        //         $lang = json_decode($data_results);
        //         $settings->with('langg', $lang);
        //     } else {
        //         //cache()->clear();
        //         $data = cache()->remember('default_language', now()->addDay(), function () {
        //             return DB::table('languages')->where('is_default', '=', 1)->first();
        //         });
        //         $settings->with('lang', $data->code);
        //         $data_results = file_get_contents(public_path() . '/assets/languages/' . $data->file);
        //         $lang = json_decode($data_results);
        //         $settings->with('langg', $lang);
        //     }
        //     $recent_blogs = Blog::orderBy('created_at', 'desc')->limit(4)->get();
        //     $settings->with('recent_blogs', $recent_blogs);
        //     $recent_pages = DB::table('pages')->where('header', '=', 1)->get();
        //     $settings->with('recent_pages', $recent_pages);
        //     if (!Session::has('popup')) {
        //         $settings->with('visited', 1);
        //     }

        //     Session::put('popup', 1);
        // });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Collection::macro('paginate', function ($perPage, $total = null, $page = null, $pageName = 'page') {
            $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);
            return new LengthAwarePaginator($this->forPage($page, $perPage), $total ?: $this->count(), $perPage, $page, [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => $pageName,
            ]);
        });
    }
}
