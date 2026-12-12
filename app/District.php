<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Upazila;

class District extends Model
{
    use HasFactory;

    protected $fillable = ['district_name', 'bn_name'];


    public function upazilas()
    {
        return $this->hasMany(Upazila::class);
    }
}