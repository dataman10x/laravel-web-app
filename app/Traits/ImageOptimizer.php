<?php

namespace App\Traits;

use Intervention\Image\Laravel\Facades\Image;

trait ImageOptimizer
{
    public function createThumbnail($media, $thumbDisk)
    {
        try {
            // $thumbsDirPath = public_path("storage/$thumbDisk");
            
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

    public function removeAllHrefFromEditor($data)
    {
        $res = $data;
        try {
            $res = preg_replace('/<a href=\"(.*?)\">(.*?)<\/a>/', "\\2", $data);
        } catch (\Throwable $th) {
            //throw $th;
        }

        return $res;
    }

    public function removeHrefAndCaptionFromEditorImages($data)
    {
        $res = $data;
        try {
            $regex = '/<a[^>]*>(<img[^>]*>).*?<figcaption[^>]*>.*?<\/figcaption>.*?<\/a>/is';
            $res = preg_replace($regex, '$1', $data);
        } catch (\Throwable $th) {
            //throw $th;
        }

        return $res;
    }

    public function removeOnlyHrefFromEditorImages($data)
    {
        $res = $data;
        try {
            $res = preg_replace(array('{<a[^>]*><img}', '{/></a>}'), array('<img', '/>'), $data);
            $needle = '</figcaption></a>';
            $replace = '</figcaption>';
            if (strpos($res, $needle) !== false) {
                $res = str_replace($needle, $replace, $res);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        return $res;
    }

    public function formatEditorData($data)
    {
        $res = $data;
        try {
            $needle = '<a href="';
            $replace = '<a class="link-style" href="';
            if (strpos($res, $needle) !== false) {
                $res = str_replace($needle, $replace, $res);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }

        return $res;
    }
}
