<?php

namespace App\Models;

use App\Models\Artiste;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Oeuvre extends Model
{
    use HasFactory;
    protected $primaryKey='idOeuvre';

    protected $fillable = ['nom', 'description', 'annee', 'idArtiste', 'idCategorie', 'image'];

    public function artiste(){
        // return $this->belongsTo(Artiste::class);

        return $this->belongsTo(Artiste::class, 'idArtiste', 'idArtiste');
    }
    public function categorie(){
        // return $this->belongsTo(Categorie::class);
        return $this->belongsTo(Categorie::class, 'idCategorie', 'idCategorie');
    }
}
