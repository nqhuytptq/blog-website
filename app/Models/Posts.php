<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Posts extends Model
{

    use HasFactory;
    protected $table = 'posts';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'title',
        'content',
        'description',
        'category_id',
        'tag_id',
        'created_by',
        'status',
        'created_at',
        'update_at'
    ];
    public function tags()
    {
        return $this->belongsTo(Tags::class, 'tag_id');
    }
    public function users()
    {
        return $this->belongsTo(Users::class, 'created_by');
    }
    public function categories()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function comments()
    {
        return $this->hasMany(Comments::class, 'post_id');
    }

    public function likePosts()
    {
        return $this->belongsToMany(
            Users::class,
            'like_posts',
            'post_id',
            'user_id'
        );
    }
}
