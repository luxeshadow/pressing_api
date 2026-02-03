<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceItem extends Model
{
    use HasFactory;

    // Champs remplissables
    protected $fillable = [
        'service_id',
        'name',
        'price',
        'excluded_from_kilo',
    ];

    /**
     * Un item appartient à un service
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
