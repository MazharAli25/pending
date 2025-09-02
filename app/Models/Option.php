<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Option extends Model
{
    use HasFactory;
    protected $table = 'options';
    protected $fillable = ['question_id','options','correct_option'];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
