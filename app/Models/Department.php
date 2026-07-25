<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    public function executives()
    {
        return $this->hasMany(Executive::class);
    }

    public function programs()
    {
        return $this->hasMany(Program::class);
    }
}
