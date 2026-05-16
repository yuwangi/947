<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameData extends Model {
    protected $table = 'game_data';
    protected $fillable = ['user_id', 'payload'];
    protected $casts = [
        'payload' => 'array',
    ];
    public $timestamps = false;
}
