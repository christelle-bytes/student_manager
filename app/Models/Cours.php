<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cours extends Model
{
 protected $fillable = ['nom' , 'description' , 'filiere_id' ];
    use HasFactory;
   public function filiere(): BelongsTo{
    return $this->belongsTo(Filiere::class);
   }
}
