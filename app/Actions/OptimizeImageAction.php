<?php

namespace App\Actions;

use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class OptimizeImageAction
{
    /**
     * Create a new class instance.
     */
    public function handle(string $input): array
    {
        $image = Image::read($input);
        if ($image->width() > 1000) {
            $image->scale(width: 1000);
        }

        $encoded = $image->toWebp(quality:95)->toString();
        $fileName = Str::random() . '.webp';

        return ['encoded' => $encoded, 'file_name' =>$fileName];
    }
}
