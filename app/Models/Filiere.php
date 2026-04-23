<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Filiere extends Model
{

     use HasFactory;
     protected $fillable = ['nom'];
    public function etudiant():hasMany{
        return $this->hasMany(Etudiant::class);
    }
    public function Cours():hasMany{
        return $this->hasMany(Cours::class);
    }
}
