<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quran extends Model
{
    protected $table = 'quran';
    public $timestamps = false;
    protected $guarded = ['index', 'sura', 'aya', 'text'];
}
