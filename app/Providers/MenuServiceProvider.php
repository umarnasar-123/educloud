<?php

namespace App\Providers;

use App\Models\WebMenu;
use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // get all data from menu.json file
        $verticalMenuData = WebMenu::whereNull('child_page_no')->with('subMenu','subMenu.subMenuModule')->orderBy('page_no','DESC')->get();
       /* $verticalMenuJson = file_get_contents(base_path('resources/data/menu-data/verticalMenu.json'));
        $verticalMenuData = json_decode($verticalMenuJson);*/

        // Share all menuData to all the views
//        \View::share('menuData', [$verticalMenuData, $horizontalMenuData]);
        \View::share('menuData', [$verticalMenuData]);
    }
}
