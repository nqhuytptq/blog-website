<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    use HasFactory;
    protected $table = 'comments';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'content',
        'post_id',
        'created_by',
        'status',
        'created_at',
        'update_at'
    ];
    public function posts()
    {
        return $this->belongsTo(Posts::class, 'post_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
