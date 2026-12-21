<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait ImageUploadTrait
{
    /**
     * Sube una imagen con formato: tabla_id_sufijo.extension
     */
    public function uploadImage($file, $tableName, $recordId, $suffix = '')
    {
        $extension = $file->getClientOriginalExtension();
        $nombre = $tableName . '_' . $recordId . ($suffix ? '_' . $suffix : '') . '.' . $extension;
        $path = $file->storeAs($tableName, $nombre, 'public');

        return $path;
    }

    /**
     * Elimina una imagen del storage
     */
    public function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return true;
        }
        return false;
    }

    /**
     * Actualiza una imagen (elimina anterior + sube nueva)
     */
    public function updateImage($newFile, $oldPath, $tableName, $recordId, $suffix = '')
    {
        $this->deleteImage($oldPath);
        return $this->uploadImage($newFile, $tableName, $recordId, $suffix);
    }
}