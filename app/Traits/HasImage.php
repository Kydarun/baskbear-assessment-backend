<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasImage
{

    /**
     * Handle the image upload and replace the old one.
     * 
     * @param UploadedFile $file
     * @param string $column The DB column to update
     * @param string $folder The folder to store in
     */
    public function updateImage(UploadedFile $file, string $column = 'image', string $folder = 'images'): void
    {
        if ($this->{$column}) {
            Storage::delete($this->{$column});
        }

        $this->update([
            $column => $file->store($folder),
        ]);
    }
}
