<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Membuka seluruh kolom agar bisa di-insert/update oleh Filament
    protected $guarded = [];

    public function executive()
    {
        // Parameter kedua adalah nama kolom foreign key (misal: executive_id atau user_id)
        return $this->belongsTo(Executive::class, 'user_id');
    }
    public function category()
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }
}
