<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Etudiant extends Model
{
 protected $fillable = ['nom' , 'prenom' , 'email' , 'telephone' , 'date_naissance' , 'sexe' , 'filiere_id'];
    use HasFactory;
     public function filiere():BelongsTo{
    return $this->belongsTo(Filiere::class);
   }
}
