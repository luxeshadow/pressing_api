<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Pressing extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'user_id',
        'name',
        'image',
        'city',
        'region',
        'latitude',
        'longitude',
        'description',
        'primary_phone',
        'secondary_phone',
        'email',
    ];

    protected static function booted()
    {
        static::creating(function ($pressing) {
            if (!$pressing->uuid) {
                $pressing->uuid = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
}