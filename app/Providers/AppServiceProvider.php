<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\View; // Share globally with all views


use App\Models\Category; // Category Model

use App\Models\AboutUs;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;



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


     
    // public function boot(): void
    // {
    //      // Share categories globally with all views
    //     View::share('categories', Category::all());
    // }



//     public function boot(): void{
//     // Share categories globally with all views
//     View::share('categories', Category::all());

//     // Share the latest About Us entry with all views and ***slug based URL***
//     View::composer('*', function ($view) {
//         $latestAbout = AboutUs::latest()->first();
//         $view->with('latestAbout', $latestAbout);
//     });

    
// }




//    public function boot(): void{
//     // Share categories globally
//     //  View::share('categories', Category::all());

//     // Share the latest About Us entry globally
//       View::share('latestAbout', AboutUs::latest()->first());
//   }





//    public function boot(): void
//     {
//         //  Share categories globally (only if table exists)
//         if (Schema::hasTable('categories')) {
//             View::share('categories', Category::all());
//         }

//         //  Share latest About Us globally
//         if (Schema::hasTable('about_us')) {
//             View::share('latestAbout', AboutUs::latest()->first());
//         }
//     }







    public function boot(): void {
        // Share categories globally with caching (1 hour)
        if (Schema::hasTable('categories')) {
            $categories = Cache::remember('categories', 60 * 60, function () {
                return Category::all();
            });
            View::share('categories', $categories);
        }

        // Share latest About Us globally with caching (1 hour)
        if (Schema::hasTable('about_us')) {
            $latestAbout = Cache::remember('latestAbout', 60 * 60, function () {
                return AboutUs::latest()->first();
            });
            View::share('latestAbout', $latestAbout);
        }
    }

    
}