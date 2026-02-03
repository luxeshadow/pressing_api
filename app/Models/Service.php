<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'pressing_id',
        'name',
        'description',
        'price_per_kilo',
    ];

    public function pressing()
    {
        return $this->belongsTo(Pressing::class);
    }
    public function items()
    {
        return $this->hasMany(ServiceItem::class);
    }
     public function kilos()
    {
        return $this->hasMany(ServiceKilo::class);
    }
}

