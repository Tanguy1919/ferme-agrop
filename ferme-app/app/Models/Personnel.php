<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    protected $fillable = [
        'nom','prenom','specialite','operation_id'
    ];

    public function operation()
    {
        return $this->belongsTo(Operation::class);
    }
}
