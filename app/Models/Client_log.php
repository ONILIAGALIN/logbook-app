<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Client_log extends Model
{
    use SoftDeletes;

    protected $guarded = [];
    
    public function Client_information () {
        return $this->belongsTo(Client_information::class);
    }
    public function virtual () {
        return $this->belongsTo(Virtual::class);
    }
}
