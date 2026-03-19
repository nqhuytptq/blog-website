<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;
    protected $table = 'categories';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'created_by',
        'status',
        'created_at',
        'update_at'
    ];
    public function users()
    {
        return $this->belongsTo(Users::class, 'created_by');
    }

    public function posts()
    {
        return $this->hasMany(Posts::class, 'category_id');
    }
}
