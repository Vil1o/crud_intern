<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $table = 'games';

    protected $fillable = [
        'id',
        'game_name',
        'game_description',
        'game_price'
    ];

    public function category()
    {
        return $this->belongsToMany(Category::class);
    }
}