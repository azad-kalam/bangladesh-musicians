<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Upazila;
use App\Reference;
use App\PaymentMethod;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'full_name',
        'father_name',
        'mother_name',
        'user_photo',
        'nid_file',
        'date_of_birth',
        'birth_certificate',
        'present_address',
        'permanent_address',
        'status',
        'ref_name',
        'ref_mobile',
        'instruments',
        'instrument_other',
        'mobile',
        'email',
        'password'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'instruments' => 'array',
        'email_verified' => 'boolean',
    ];

    // Relationships
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function upazila()
    {
        return $this->belongsTo(Upazila::class);
    }

    public function references()
    {
        return $this->hasMany(Reference::class);
    }
}