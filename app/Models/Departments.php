<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departments extends Model
{
    //
    protected $table = 'departments';
    protected $primaryKey = 'id';

    public function applicationTypes()
    {
        return $this->hasOne(ApplicationType::class, 'id', 'application_types_id');
    }
}
