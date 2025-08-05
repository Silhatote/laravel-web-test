<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feriados extends Model
{
    public $timestamps = false;
    
    protected $table = "feriados";

    protected $fillable = ["nome", "data"];
}
