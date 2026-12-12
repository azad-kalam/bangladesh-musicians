<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\User;

class Reference extends Model
{
    use HasFactory;

    protected $fillable = ['ref_name', 'ref_mobile', 'user_id'];

     public function user()
    {
        return $this->belongsTo(User::class);
    }
}