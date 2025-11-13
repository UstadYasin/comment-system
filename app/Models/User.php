<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    use HasFactory;
    protected $fillable = ['name','email','password','is_admin'];
    protected $hidden = ['password'];

    public function posts(){ return $this->hasMany(Post::class); }
    public function comments(){ return $this->hasMany(Comment::class); }
    public function likes(){ return $this->hasMany(Like::class); }
}
