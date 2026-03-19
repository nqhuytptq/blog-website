<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tags extends Model
{
    use HasFactory;
    protected $table = 'tags';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'status',
        'created_at',
        'updated_at'
    ];
    public function tags()
    {
        return $this->hasMany(Posts::class, 'tag_id');
    }
}
