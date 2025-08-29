<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DonacionesModel extends Model
{

    use HasFactory;

    protected $table = 'donaciones';
    protected $primaryKey = 'id_donaciones';

    protected $fillable = [
        'nombre_completo',
        'correo_electronico',
        'telefono',
        'direccion',
        'monto_donacion',
        'mensaje',
        'status'
    ];

}
