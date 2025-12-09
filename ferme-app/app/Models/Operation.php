<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    protected $fillable = ['nom','date_debut','date_fin'];

    public function personnels()
    {
        return $this->hasMany(Personnel::class);
    }
}

