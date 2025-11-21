<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectAccessibleToUser extends Model
{
    use HasFactory;

    protected $table = 'projects_accessible_to_user';
}
