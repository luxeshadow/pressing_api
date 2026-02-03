<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceKilo extends Model
{
    use SoftDeletes,HasFactory;

    protected $fillable = ['service_id', 'kilo', 'price'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    
}
