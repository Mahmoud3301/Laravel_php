<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ContentImageService
{

    public function uploadImage(UploadedFile $image): string
    {
        return $image->store('contents', 'public');
    }


    public function deleteImage(?string $imagePath): void
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }

    public function replaceImage(
        UploadedFile $newImage,
        ?string $oldImagePath = null
    ): string {
        $newImagePath = $this->uploadImage($newImage);

        $this->deleteImage($oldImagePath);

        return $newImagePath;
    }
}