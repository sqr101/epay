<?php

namespace App\Services\Filehandler;

use App\Models\UploadedFiles;

class FileUploader
{
  public function upload($file, $type, $id, $filename, $filepath)
  {
    $new_uploaded_file = new UploadedFiles;
    $new_uploaded_file->file_path = $filepath;
    $new_uploaded_file->file_name = $filename;
    $new_uploaded_file->employee_id = $id;
    $new_uploaded_file->type = $type;
    $new_uploaded_file->save();
    $file->storeAs($filepath, $filename);
  }
}
