<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;

class WebMenu extends Model
{
    use HasFactory;

    protected $primaryKey = "page_no";

    protected $table = "web_menus";

    protected $guarded = [];

    public $timestamps = false;

    public function submenu(){

        return $this->hasMany(WebMenu::class,'module_id','page_no')->where('is_menu','Y')->where('description','Sub Module')->orderBy('menu_order','ASC');
    }

    public function subMenuModule(){

        return $this->hasMany(WebMenu::class,'child_page_no','page_no')->where('is_menu','Y')->whereNull('description')->orderBy('menu_order','ASC');
    }

    public function reverseSubmenu(){

        return $this->belongsTo(WebMenu::class,'child_page_no','page_no')->where('is_menu','Y')->where('description','Sub Module')->orderBy('menu_order','ASC');
    }

    public function modulePermission(){

        return $this->hasOne(Permission::class,'module_id','page_no');
    }

}
