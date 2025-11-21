<?php

namespace Database\Seeders;

use App\Models\WebMenu;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class SyncRightToPermissions extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $web_menus  =   WebMenu::where('description',null)->orderBy('page_no')->get();

        foreach ($web_menus as $key => $menu){
            $menu->slug = $menu->responsibility;

            $permission_list    =Permission::where('name',$menu->responsibility."-list")->get();
            if($permission_list->count() == 0){

                if($menu->responsibility == "Dashboard"){
                    $item = "Dashboard_new";
                }else{
                    $item = "$menu->responsibility";
                }

                if ($permission_list->count() == 0) {
                    $item = $item;
                }else {
                    $item = $item . '-s';

                }

                //create permissions for each collection item
                Permission::create(['name' => $item.'-list' ,'type' => 'module','module_id'=> $menu->page_no,'sub_module_id'=> $menu->child_page_no,'main_module_id'=> $menu->module_id]);
                Permission::create(['name' => $item.'-create' ,'type' => 'module','module_id'=> $menu->page_no,'sub_module_id'=> $menu->child_page_no,'main_module_id'=> $menu->module_id]);
                Permission::create(['name' => $item.'-edit' ,'type' => 'module','module_id'=> $menu->page_no,'sub_module_id'=> $menu->child_page_no,'main_module_id'=> $menu->module_id ]);
                Permission::create(['name' => $item.'-delete' ,'type' => 'module','module_id'=> $menu->page_no,'sub_module_id'=> $menu->child_page_no,'main_module_id'=> $menu->module_id ]);

            }
            echo "created ".$menu->responsibility."-list</br>";

            $menu->save();

        }
        echo "Completed Successfully";
    }
}
