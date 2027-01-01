<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabComment extends Model
{
    protected $fillable = ['author_name', 'body'];
}
