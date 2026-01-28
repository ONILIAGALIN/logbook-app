<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Client_information extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'fname',
        'mname',
        'lname',
        'email_address',
        'gender',
        'region_address',
        'province_address',
        'municipality_address',
        'barangay_address',
        'birth_date',
        'contact_number',
        'client_type'
    ];

    public function gender (){
        return $this->hasOne(Gender_option::class);
    }

    public function client_type (){
        return $this->hasOne(Client_type_option::class);
    }
    public function logs () {
        return $this->hasMany(Client_log::class);
    }
}
