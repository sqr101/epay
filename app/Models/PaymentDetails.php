<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentDetails extends Model
{
    //
    protected $table = 'payment_details';
    protected $primaryKey = 'id';

    public function natureCollections()
    {
        return $this->hasMany(NatureCollections::class, 'payment_id', 'id');
    }

    public function uploadedFiles()
    {
        return $this->hasMany(UploadedFiles::class, 'payment_id', 'id');
    }

    public function eorFile()
    {
        return $this->hasOne(UploadedFiles::class,'payment_id','id')
        ->where('type','EOR');
    }

    public function department(){
        return $this->hasOne(Departments::class,'id','department_id');
    }

    public function applicationTypes(){
        return $this->hasOne(ApplicationType::class,'id','application_type_id');
    }

    public function cedulaFile()
    {
        return $this->hasOne(UploadedFiles::class,'payment_id','id')
        ->where('type', 'like', '%Cedula%');
    }
}
