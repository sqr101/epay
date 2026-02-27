<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EtracsPostingLogs extends Model
{
    //
    protected $table = 'etracs_posting_logs';
    protected $primaryKey = 'id';
    protected $fillable = [
        'request_response',
    ];
}
