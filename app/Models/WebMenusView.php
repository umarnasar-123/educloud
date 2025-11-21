<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebMenusView extends Model
{
    use HasFactory;

    use HasFactory;

    protected $table = "web_menus_view";

    protected $guarded = [];

    public $timestamps = false;

    public function subMenu(){

        return $this->hasMany(WebMenu::class,'child_page_no','page_no')->where('description',null);
    }

    public function subMenuModule(){

        return $this->hasMany(WebMenu::class,'child_page_no','module_id');
    }
}
