<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Spatie\Image\Image as SpatieImage;
use Spatie\Image\OptimizerChainFactory;
use App\Models\Notulen;

class DokumentasiService
{
    public static function simpan(array $files, Notulen $notulen)
    {
        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $tempPath = $file->store('temp');
                $fullPath = storage_path('app/' . $tempPath);

                if (!file_exists($fullPath)) continue;

                try {
                    SpatieImage::load($fullPath)
                        ->width(1024)
                        ->height(768)
                        ->quality(70)
                        ->save();

                    OptimizerChainFactory::create()->optimize($fullPath);
                } catch (\Exception $e) {
                    \Log::error('Gagal proses gambar: ' . $e->getMessage());
                    continue;
                }

                $filename = uniqid('foto_') . '.' . $file->getClientOriginalExtension();
                $finalPath = 'dokumentasi/' . $filename;

                if (Storage::exists($tempPath)) {
                    Storage::disk('public')->put($finalPath, file_get_contents($fullPath));
                    Storage::delete($tempPath);

                    $notulen->dokumentasi()->create(['path' => $finalPath]);
                }
            }
        }
    }
}
