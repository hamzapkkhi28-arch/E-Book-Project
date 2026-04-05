<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Result extends Model
{
    use HasFactory;

    // Ye fields table mein data save karne ke liye lazmi hain
    protected $fillable = [
        'user_id',
        'user_name',
        'essay_topic',
        'marks',
        'feedback'
    ];
}
