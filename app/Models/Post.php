<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['titulo', 'contenido', 'estado', 'imagen'])]
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;
    // protected $fillable=['titulo', 'contenido', 'estado', 'imagen'];

    //muttators
    public function titulo(): Attribute{
        return Attribute::make(
            set: fn($valor)=>ucfirst($valor),
            //get: fn($valor)=>"*******"
        );
    }
    public function contenido(): Attribute{
        return Attribute::make(
            set: fn($valor)=>ucfirst($valor),
        );
    }
    
}
