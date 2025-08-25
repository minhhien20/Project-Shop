<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\File;

class TestController extends Controller
{
    function uploadProductImage(array $images, int $productId, $basePath = 'upload/user/product/')
    {
        $dataImages = [];
        $mainImage = null;

        $folderPath = public_path($basePath . $productId . '/');
        if (!File::exists($folderPath)) {
            File::makeDirectory($folderPath, 0755, true);
        }

        foreach ($images as $img) {
            if ($img->isValid()) {
                $image = Image::read($img);

                $name = $img->getClientOriginalName();
                $name50 = 'hinh50_' . $name;
                $name200 = 'hinh200_' . $name;

                $path = $folderPath . $name;
                $path50 = $folderPath . $name50;
                $path200 = $folderPath . $name200;

                $image->save($path);
                $image->resize(50, 70)->save($path50);
                $image->resize(200, 300)->save($path200);

                $dataImages[] = $name;
                if (preg_match('/-1\.(jpg|jpeg|png)$/i', $name)) {
                    $mainImage = $name;
                }
            }
        }
        if (!$mainImage && !empty($dataImages)) {
            $mainImage = $dataImages[0];
        }
        return [
            'images' => $dataImages,
            'main' => $mainImage,
            'folder' => $folderPath
        ];
    }
}
