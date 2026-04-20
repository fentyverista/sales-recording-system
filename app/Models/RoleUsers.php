<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleUsers extends Model
{
    protected $table = 'roles_users';
    protected $fillable = [
        'user_id',
        'role_id',
    ];
}
