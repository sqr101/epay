<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UploadedFilesController extends Controller
{
    //
    public function fileDownload(Request $rq)
    {
        $filePath = $rq->filePath;
        $fileName = $rq->fileName;

        if (!$filePath || !$fileName) {
            return response()->json([
                'status' => 422,
                'message' => 'filePath and fileName query parameters are required.',
            ], 422);
        }

        $path = storage_path('app/private/' . $filePath . $fileName);
        // return $path;
        if (!file_exists($path)) {
            return response()->json([
                'status' => 404,
                'message' => 'File not found.',
            ], 404);
        }

        return response()->download($path);
    }
}
