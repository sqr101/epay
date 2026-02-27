<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CedulaDetails extends Model
{
    //
    protected $table = 'cedula_details';
    protected $primaryKey = 'id';
    protected $casts = [
        'date_of_registration_incorporation' => 'date',
        'date_of_birth'                      => 'date',
        'date_issue'                         => 'date',
        'transaction_date_time'              => 'datetime',
        'updated_at'                         => 'datetime',
    ];

}
