<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{
    use HasFactory;

    // Mass assignment üçün icazə verilən sahələr
    protected $fillable = [
        'blog_id',
        'user_id',
        'content',
        // lazım olsa başqa sahələr əlavə edə bilərsən
    ];

    // Əgər comment bloga aid olursa, əlaqəni göstərmək üçün
    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }

    // Əgər comment yazan istifadəçini göstərmək istəyirsənsə
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
