<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LikePosts extends Model
{
    use HasFactory;
    protected $table = 'like_posts';

    public $timestamps = false;
    protected $primaryKey = null;
    protected $fillable = [
        'post_id',
        'user_id'
    ];
    public function users()
    {
        return $this->belongsTo(Users::class, 'user_id');
    }
    public function posts()
    {
        return $this->belongsTo(Posts::class, 'post_id');
    }
}
