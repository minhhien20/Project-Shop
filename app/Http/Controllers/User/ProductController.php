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

class ProductController extends Controller
{
    function uploadProductImages(array $images, int $productId, $basePath = 'upload/user/product/')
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

    public function index()
    {
        $products = Product::paginate(4);
        $categories = Category::all();
        $brands = Brand::all();
        return view('frontend.product.my-product', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('frontend.product.add-product', compact('categories', 'brands'));
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'sale_type' => $request->has('sale_type') ? (int) $request->input('sale_type') : 0,
            'discount' => $request->discount,
            'profile' => $request->profile,
            'detail' => $request->detail,
        ]);

        $dataImages = [];
        $mainImage = null;

        if ($request->hasFile('images')) {
            $result = $this->uploadProductImages($request->file('images'), $product->id);
            $dataImages = $result['images'];
            $mainImage = $result['main'];
        }

        $product->update([
            'image' => $mainImage,
            'other_images' => json_encode($dataImages),
        ]);

        return redirect()->route('frontend.member.product-add')->with('success', 'Add product successfully!');
    }

    // Product Detail
    public function show($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        $images = json_decode($product->other_images, true) ?? [];
        $mainImage = $product->image ?? ($images[0] ?? null);

        return view('frontend.product.product-detail', compact('product', 'categories', 'brands', 'images', 'mainImage'));
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        $images = json_decode($product->other_images, true) ?? [];

        return view('frontend.product.update-product', compact('product', 'categories', 'brands', 'images'));
    }

    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'category_id' => $request->category_id,
            'brand_id'    => $request->brand_id,
            'sale_type'   => $request->has('sale_type') ? (int) $request->input('sale_type') : 0,
            'discount'    => $request->discount,
            'profile'     => $request->profile,
            'detail'      => $request->detail,
        ]);

        $hinhCu = json_decode($product->other_images, true) ?? [];
        $hinhXoa = $request->input('delete_images', []);

        foreach ($hinhXoa as $hx) {
            $index = array_search($hx, $hinhCu);
            if ($index !== false) {
                unset($hinhCu[$index]);

                $pathFolder = public_path("upload/user/product/{$product->id}/");
                File::delete(
                    $pathFolder . $hx,
                    $pathFolder . 'hinh50_' . $hx,
                    $pathFolder . 'hinh200_' . $hx
                );
            }
        }

        $hinhCu = array_values($hinhCu);
        $hinhMoi = $request->file('images', []);
        $tongSoHinh = count($hinhCu) + count($hinhMoi);

        if ($tongSoHinh > 3) {
            return back()->withErrors(['images' => 'Tổng số hình tối đa là 3']);
        }

        if (!empty($hinhMoi)) {
            $uploadResult = $this->uploadProductImages($hinhMoi, $product->id);
            $hinhCu = array_merge($hinhCu, $uploadResult['images']);

            if (!empty($uploadResult['main'])) {
                $product->image = $uploadResult['main'];
            }
        }

        if (!in_array($product->image, $hinhCu)) {
            $product->image = !empty($hinhCu) ? $hinhCu[0] : null;
        }

        $product->other_images = json_encode($hinhCu);
        $product->save();

        return redirect()->route('frontend.member.product-view')->with('success', 'Cập nhật sản phẩm thành công');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            $pathFolder = public_path('upload/user/product/' . $product->id . '/');

            File::delete(
                $pathFolder . $product->image,
                $pathFolder . 'hinh50_' . $product->image,
                $pathFolder . 'hinh200_' . $product->image
            );

            if (File::exists($pathFolder)) {
                File::deleteDirectory($pathFolder);
            }
        }
        $product->delete();

        return redirect()->route('frontend.member.product-view')
            ->with('success', 'Product deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = Product::query();
        if ($request->filled('name')) {
            $query->where('name', 'LIKE', '%' . $request->name . '%');
        }

        if ($request->filled('price')) {
            [$min, $max] = explode('-', $request->price);
            $query->whereBetween('price', [(int)$min, (int)$max]);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }

        $products = $query->paginate(6);
        if ($request->ajax()) {
            return view('frontend.product.list-product', compact('products'))->render();
        }

        return view('frontend.product.index', compact('products'));
    }
}
