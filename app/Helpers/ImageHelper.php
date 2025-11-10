<?php

// app/Helpers/ImageHelper.php
namespace App\Helpers;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Imagick\Driver;

class ImageHelper
{
    public static function resizeAndSave($path, $outputPath, $width = 1024, $height = 768)
    {
        $imageManager = new ImageManager(new Driver());
        $image = $imageManager->read($path);
        $image->resize($width, $height);
        $image->save($outputPath);
    }
}
