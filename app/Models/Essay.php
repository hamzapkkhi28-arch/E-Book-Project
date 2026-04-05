<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Essay extends Model
{
    protected $fillable = ['user_id', 'user_name', 'topic', 'content'];
}
