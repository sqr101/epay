<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallbackUrls extends Model
{
    //
    protected $fillable = ["merchant_reference_number", "url", "ipn"];
}
