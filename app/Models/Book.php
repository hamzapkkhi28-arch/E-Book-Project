<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Yeh lines add karne se Laravel ko permission mil jayegi data save karne ki
    protected $fillable = [
        'title',
        'author',
        'description',
        'price',
        'category',
        'cover_image',
        'pdf_file',
        'weight',
    ];
}
