<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mcq extends Model
{
    protected $fillable = ['quiz_id', 'question', 'options', 'correct_option'];
    protected $table = 'mcqs';
}
