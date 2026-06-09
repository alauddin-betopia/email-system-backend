<?php

namespace App\Http\Controllers\Helpers;

use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Encoders\PngEncoder;
use Intervention\Image\Drivers\Gd\Encoders\JpegEncoder;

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
        // $imageName = time() . '_' . $imagePath->getClientOriginalName();
        $imageName = time() . '_' . Str::random(8) . '.' . $extension;
        // Define the storage path
        $storagePath = $folder ? "$folder/$imageName" : $imageName;

        // If it's a GIF, store it directly without processing
        if ($extension === 'gif') {
            $upload =  Storage::disk('s3')->put($storagePath, file_get_contents($imagePath), 'public'); // <--- make public
            
            \Log::info($upload);
            return $storagePath;
        }

        // If it's a GIF, store it directly without processing
        if ($extension === 'svg') {
         $upload = Storage::disk('s3')->put($storagePath, file_get_contents($imagePath), 'public'); // <--- make public
            return $storagePath;
        }

        // If it's a GIF, store it directly without processing
        if ($extension === 'webp') {
         $upload = Storage::disk('s3')->put($storagePath, file_get_contents($imagePath), 'public'); // <--- make public
           \Log::info($upload);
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
         $upload = Storage::disk('s3')->put($storagePath, (string) $encodedImage);

         \Log::info($upload);

        // Return the path of the uploaded image
        return $storagePath;
        // return Storage::disk('s3')->url($storagePath);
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


// namespace App\Http\Controllers\Helpers;

// use Illuminate\Http\UploadedFile;
// use Illuminate\Support\Facades\Storage;
// use Intervention\Image\ImageManager;
// use Intervention\Image\Drivers\Gd\Driver;
// use Exception;
// use Illuminate\Support\Facades\Log;

// class GlobalResponse
// {
//     /**
//      * Upload and compress an image to AWS S3 (max 5MB)
//      */
//     public static function uploadImage(
//         UploadedFile $imagePath,
//         $folder = null,
//         $width = null,
//         $height = null,
//         $format = 'jpg', // Default format
//         $quality = 85        // Default compression level
//     ) {
//         try {
//             // ✅ File size validation (5MB = 5 * 1024 * 1024 bytes)
//             // if ($imagePath->getSize() > 5 * 1024 * 1024) {
//             //     throw new Exception('Image exceeds the 5MB upload limit.');
//             // }

//             $extension = strtolower($imagePath->getClientOriginalExtension());

//             $allowedFormats = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

//             if (!in_array($extension, $allowedFormats)) {
//                 throw new Exception("Unsupported image format: {$extension}");
//             }

//             $imageName = time() . '_' . uniqid() . '.' . $extension;
//             $storagePath = $folder ? "{$folder}/{$imageName}" : $imageName;

//             // For SVG or GIF → direct upload (no compression)
//             if (in_array($extension, ['gif', 'svg'])) {
//                 $success = Storage::disk('s3')->put($storagePath, file_get_contents($imagePath), 'public');
//                 if (!$success) {
//                     throw new Exception('S3 upload failed for ' . $storagePath);
//                 }
//                 Log::info('Uploaded (no compression): ' . $storagePath);
//                 return $storagePath;
//             }

//             // ✅ Initialize Intervention Image Manager
//             $manager = new ImageManager(new Driver());
//             $image = $manager->read($imagePath->getRealPath());

//             // Resize if width & height are given
//             if ($width && $height) {
//                 $image->resize($width, $height);
//             }

//             // ✅ Auto-compress based on format
//             $targetFormat = in_array($extension, ['jpg', 'jpeg', 'png', 'webp']) ? $extension : $format;

//             $encodedImage = (string) $image->encodeByExtension($targetFormat, quality: $quality);

//             // Upload to AWS S3
//             $success = Storage::disk('s3')->put($storagePath, $encodedImage, 'public');
//             if (!$success) {
//                 throw new Exception('S3 upload failed for ' . $storagePath);
//             }

//             Log::info("Image uploaded successfully: {$storagePath}");
//             return $storagePath;
//         } catch (Exception $e) {
//             Log::error('Image upload failed: ' . $e->getMessage());
//             throw new Exception('Image upload failed: ' . $e->getMessage());
//         }
//     }

//     /**
//      * Delete image from AWS S3
//      */
//     public static function deleteImage($path)
//     {
//         if ($path && Storage::disk('s3')->exists($path)) {
//             Storage::disk('s3')->delete($path);
//             Log::info('Deleted image from S3: ' . $path);
//         }
//     }

//     /**
//      * Generate formatted custom code like IMG-00001
//      */
//     public static function generateFormattedID(string $prefix, int $id): string
//     {
//         return sprintf('%s-%05d', strtoupper($prefix), $id);
//     }
// }




// namespace App\Http\Controllers\Helpers;

// use Illuminate\Http\UploadedFile;
// use Illuminate\Support\Facades\Storage;
// use Intervention\Image\ImageManager;
// use Intervention\Image\Drivers\Gd\Driver;
// use Exception;
// use Illuminate\Support\Facades\Log;

// class GlobalResponse
// {


//     /**
//      * Generate formatted custom code like VOTER-00001
//      */
//     public static function generateFormattedID(string $prefix, int $id): string
//     {
//         return sprintf('%s-%05d', strtoupper($prefix), $id);
//     }
// }
