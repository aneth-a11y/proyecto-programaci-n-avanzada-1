<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//  Modelo que representa una materia académica.
//Incluye métodos para evaluar el rendimiento del estudiante.
class Materia extends Model
{
    protected $fillable = [
        'nombre',
        'codigo',
        'creditos',
        'nota_obtenida'
    ];

    public function getNombre(): string { return $this->nombre; }
    public function getCodigo(): string { return $this->codigo; }
    public function getCreditos(): int { return $this->creditos; }
    public function getNota(): float { return $this->nota_obtenida; }

    //Determina si la materia fue aprobada
    public function estaAprobada(): bool
    {
        return $this->nota_obtenida >= 51;
    }

    //Devuelve una descripción textual del rendimiento
    public function getEstado(): string
    {
        if ($this->nota_obtenida >= 86) return 'Excelente';
        if ($this->nota_obtenida >= 71) return 'Bueno';
        if ($this->nota_obtenida >= 51) return 'Aprobado';
        return 'Reprobado';
    }

    //Obtiene el color asociado al estado académico
    public function getColorEstado(): string
    {
        return match (true) {
            $this->nota_obtenida >= 86 => '#d4edda',
            $this->nota_obtenida >= 71 => '#d1ecf1',
            $this->nota_obtenida >= 51 => '#fff3cd',
            default => '#f8d7da',
        };
    }
}