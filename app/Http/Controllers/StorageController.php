<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StorageController extends Controller
{
    public function StorageImageServe(string $filename)
    {
        // Support both direct path and images/ prefix
        $filePath = $filename;

        // If file doesn't exist as-is, try with images/ prefix
        if (!Storage::disk('public')->exists($filePath)) {
            $filePath = 'images/' . $filename;
        }

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'Image not found');
        }

        $path = Storage::disk('public')->path($filePath);

        return response()->file($path);
    }
}
