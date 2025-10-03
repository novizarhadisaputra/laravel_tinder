<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matching extends Model
{
    protected $fillable = ['user_a_id', 'user_b_id'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
