<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamos extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_persona', 
        'id_libro', 
        'fec_prestamo'
    ];
    protected $casts = [
        'fec_prestamo' => 'date',
    ];
    public $timestamps = false;
    public function persona()
    {
        return $this->belongsTo(Personas::class, 'id_persona');
    }

    public function libro()
    {
        return $this->belongsTo(Libros::class, 'id_libro');
    }
}
