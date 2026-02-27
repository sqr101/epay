<?php

namespace App\Models;

use App\Models\UploadedFiles;
use Illuminate\Database\Eloquent\Model;

class Employees extends Model
{
    //
    protected $table = 'employees';
    protected $primaryKey = 'id';

    public function uploadedFiles()
    {
        return $this->hasMany(UploadedFiles::class, 'employee_id', 'id');
    }

    public function eSignature()
    {
        return $this->hasOne(UploadedFiles::class, 'employee_id', 'id')->where('type', 'eSig');
    }

}
