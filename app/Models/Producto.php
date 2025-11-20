<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'precio',
        'foto',
        'descripcion',
    ];

    
    public function pedidos()
    {
        return $this->belongsToMany(Pedido::class)->withPivot('cantidad')->withTimestamps();
    }
}