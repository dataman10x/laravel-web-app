<?php
namespace App\Custom;

use Intervention\Image\Laravel\Facades\Image;

class ImageOptimizer
{
    public function createThumbnail($media, $thumbDisk)
    {
        try {
            $thumbsDirPath = public_path("storage/$thumbDisk");
            
            $path = "$thumbDisk/$media";
            $sourcePath = public_path("storage/$media");
            $targetPath = public_path("storage/$path");
    
            // if (!file_exists($thumbsDirPath)) {
            //     mkdir($thumbsDirPath, 0777, true);
            // }
    
            // create sub dir
            $thumbSize = config('constants.thumb_size');
            $targetDir = preg_replace('/\/[^\/]*$/', '', $targetPath);
    
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
    
            $img = Image::read($sourcePath);
            $img->scale(width: $thumbSize)->save($targetPath);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}