<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMile extends Model
{
    protected $table = 'project_miles';

    protected $fillable = ['project', 'milestone', 'promised', 'landed'];

    protected $casts = ['promised' => 'date', 'landed' => 'boolean'];
}
