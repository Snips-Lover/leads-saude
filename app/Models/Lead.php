<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * O atributo $fillable define quais campos podem ser preenchidos 
     * via formulário de forma em massa. Segurança em primeiro lugar.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'age',
        'current_plan',
        'profile_type',
        'status',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
        'utm_term',
        'ip_address',
        'user_agent',
    ];

    /**
     * Casts garantem que os dados venham no formato certo.
     * Útil para integrações futuras com APIs de corretoras.
     */
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'status' => 'string',
    ];
}