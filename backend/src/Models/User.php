<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model {
    protected $table = 'users';
    protected $fillable = ['username', 'password_hash', 'api_secret'];
    public $timestamps = false; // We use created_at manually handled by DB default or set it
}
