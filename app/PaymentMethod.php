<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\User;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_method',
        'payment_month',
        'payment_number',
        'payment_amount',
        'organization',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'payment_method_id');
        // User টেবিলে payment_method_id কলাম থাকতে হবে
    }
}