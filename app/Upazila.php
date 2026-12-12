<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\District;
use App\User;

class Upazila extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'bn_name', 'district_id'];

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}