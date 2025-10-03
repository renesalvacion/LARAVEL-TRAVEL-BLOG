<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'country',
        'title',
        'content',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Alias for likes() used in controller
    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes')->withTimestamps();
    }

    // Alias for saves() used in controller
    public function saves()
    {
        return $this->belongsToMany(User::class, 'saves')->withTimestamps();
    }

    // Optional: more descriptive versions if needed
    public function likedByUsers()
    {
        return $this->likes(); // or leave it if you need both
    }

    public function savedByUsers()
    {
        return $this->saves(); // or leave it if you need both
    }
}
