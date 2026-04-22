<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Models\Contracts\FilamentUser;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory;
    protected $table = 'users';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'status',
        'created_at',
        'update_at'
    ];
    public function roles()
    {
        return $this->belongsTo(Roles::class, 'role_id');
    }

    public function canAccessFilament(): bool
    {
        return in_array($this->role_id, [1, 2]);
    }

    public function categories()
    {
        return $this->hasMany(Categories::class, 'created_by');
    }
    public function createPosts()
    {
        return $this->hasMany(Posts::class, 'created_by');
    }
    public function comments()
    {
        return $this->hasMany(Comments::class, 'created_by');
    }
    public function likePosts()
    {
        return $this->belongsToMany(
            Posts::class,
            'like_posts',
            'user_id',
            'post_id'
        );
    }
}
