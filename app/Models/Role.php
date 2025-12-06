<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name',
    ];

    public function permissions()
    {
        // pivot: role_permission
        return $this->belongsToMany(Permission::class, 'role_permission');
    }

    public function users()
    {
        // users.role_id mengarah ke roles.id
        return $this->hasMany(User::class, 'role_id');
    }
}
