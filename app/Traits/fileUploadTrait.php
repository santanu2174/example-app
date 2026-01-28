<?php
namespace App\Traits;

trait fileUploadTrait
{
    public function uploadFile($file, $folder, $existingFile = null)
    {
        if ($file) {
            //define the target directory
            $targetFolder = public_path("upload/{$folder}");

            //Ensure the folder exist
            if (!file_exists($targetFolder)) {
                mkdir($targetFolder, 0755, true);
            }

            //Delete existing file if present
            if ($existingFile && file_exists(public_path(parse_url($existingFile, PHP_URL_PATH)))) {
                unlink(public_path(parse_url($existingFile, PHP_URL_PATH)));
            }
            //Generate a unique filename
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($targetFolder, $filename);
            
            return "upload/{$folder}/{$filename}";
        }
        return $existingFile;
    
    }
}