<?php

namespace Database\Seeders;

use App\Models\WebMenu;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class SyncMainMenuPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /**
         * get main menus
         */
        $web_menus = WebMenu::where('child_page_no', null)->orderBy('page_no')->get();

        /**
         * loop main menus
         */
        foreach ($web_menus as $key => $menu) {

            /**
             * get menu permission
             */
            $permission_list = Permission::where('name', $menu->responsibility . "-list")->get();

            /**
             * create menu permission if not exist
             */
            if ($permission_list->count() == 0) {

                if($menu->responsibility == "Dashboard"){
                    $item = "Dashboard_new";
                }else{
                    $item = "$menu->responsibility";
                }
                //create permissions for each collection item
                Permission::create(['name' => $item . '-list', 'module_id' => $menu->page_no,'type' => 'main']);

            }

            echo "created " . $menu->responsibility . "-list</br>";

            $menu->slug = $menu->responsibility;
            $menu->save();
            echo "Created $menu->responsibility Successfully";
        }
        echo "Completed Successfully";
    }
}
