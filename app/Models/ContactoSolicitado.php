<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactoSolicitado extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'contacto_solicitados';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'empresa_id',
        'persona_id',
        'estado',
        'notas_admin',
        'fecha_contacto',
        'fecha_entrevista',
        'fecha_resultado',
    ];

    protected $casts = [
        'fecha_contacto' => 'datetime',
        'fecha_entrevista' => 'datetime',
        'fecha_resultado' => 'datetime',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
}