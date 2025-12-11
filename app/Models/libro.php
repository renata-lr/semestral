<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class libro extends Model
{
    protected $fillable=["titulo","autor", "editorial","portada","fecha_publicacion"];
}
