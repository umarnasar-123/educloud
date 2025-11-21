<?php

namespace Database\Seeders;

use App\Models\WebMenu;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class SyncSubMenuPermissionSeeder extends Seeder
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
        $web_menus = WebMenu::where('description', 'Sub Module')->orderBy('page_no')->get();
        /**
         * loop main menus
         */
        foreach ($web_menus as $key => $menu) {

            /**
             * get menu permission
             */
            $permission_list = Permission::where('name', $menu->responsibility . "-list")->get();

            if($menu->responsibility == "Dashboard"){
                $item = "Dashboard_new";
                continue;
            }else{
                $item = "$menu->responsibility";
            }
            /**
             * create menu permission if not exist
             */
            if ($permission_list->count() == 0) {
                $item = $item . '-list';
            }else {
                $item = $item . '-s-list';

            }

                //create permissions for each collection item
                Permission::create(['name' =>$item, 'module_id' => $menu->page_no,'type' => 'sub']);



            $menu->slug = $menu->responsibility;
            $menu->save();
            echo "Created responsibility $menu->responsibility Successfully";
        }
        echo "Completed Successfully";
    }
}
