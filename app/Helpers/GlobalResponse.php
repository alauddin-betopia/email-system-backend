<?php

namespace App\Helper;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Drivers\Gd\Encoders\JpegEncoder;
use Intervention\Image\Drivers\Gd\Encoders\PngEncoder;
use Intervention\Image\ImageManager;

class GlobalResponse
{
    public $data;
    public $message;

    public $status_code;

    public function __construct($data, $message, $status_code)
    {
        $this->data = $data;
        $this->message = $message;
        $this->status_code = $status_code;
    }

     public static function uploadImage(UploadedFile $imagePath, $folder = null, $width = null, $height = null, $format = 'png', $quality = 100)
    {
        // Get original extension
        $extension = strtolower($imagePath->getClientOriginalExtension());

        // Generate a unique name for the image
        $imageName = time() . '_' . $imagePath->getClientOriginalName();

        // Define the storage path
        $storagePath = $folder ? "$folder/$imageName" : $imageName;

        // If it's a GIF, store it directly without processing
        if ($extension === 'gif') {
            Storage::disk('s3')->put($storagePath, file_get_contents($imagePath));
            return $storagePath;
        }

        // If it's a GIF, store it directly without processing
        if ($extension === 'svg') {
            Storage::disk('s3')->put($storagePath, file_get_contents($imagePath));
            return $storagePath;
        }

        // If it's a GIF, store it directly without processing
        if ($extension === 'webp') {
            Storage::disk('s3')->put($storagePath, file_get_contents($imagePath));
            return $storagePath;
        }

        // For non-GIF images, process using GD
        $image = ImageManager::gd()->read($imagePath);

        // Resize only if width & height are provided
        if ($width && $height) {
            $image->resize($width, $height);
        }

        // Set appropriate encoder based on format
        $encoder = match ($format) {
            'jpg', 'jpeg' => new JpegEncoder($quality),
            'png' => new PngEncoder($quality),
            default => throw new \InvalidArgumentException("Unsupported format: $format"),
        };

        // Encode the image using the specified encoder
        $encodedImage = $image->encode($encoder);

        // Save the image to DigitalOcean Spaces
        Storage::disk('s3')->put($storagePath, (string) $encodedImage);

        // Return the path of the uploaded image
        return $storagePath;
    }

    public static function deleteImage($path)
    {
        try {
            if (Storage::disk('s3')->exists($path)) {
                Storage::disk('s3')->delete($path);
            }
        } catch (\Exception $e) {
            // Silently continue if file check/delete fails
            // Optionally log the error
            // \Log::info("Unable to delete image: {$path}");
        }
    }
}