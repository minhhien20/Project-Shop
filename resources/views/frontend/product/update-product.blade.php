@extends('frontend.layout.no-side')
@section('content')
<section>
    <div class="container">
        <div class="row">
            <div class="col-sm-3">
                @include('frontend.layout.nav-side-member')
            </div>
            <div class="col-sm-9">
                <div class="blog-post-area">
                    <h2 class="title text-center">Update Product</h2>
                    <div class="signup-form"><!--sign up form-->
                        <h2>Update Product!</h2>
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                            {{session('success')}}
                        </div>
                        @endif
                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                            <ul>
                                @foreach($errors->all() as $error)
                                <li>{{$error}}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        <form action="{{ route('frontend.member.product-update', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" value="{{ $product->name }}" placeholder="Name" />
                            <input type="price" name="price" value="{{ $product->price }}" placeholder="Price" />
                            <select name="category_id" class="form-control form-control-line">
                                <option value="" selected disabled>Please Choose Category</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                                @endforeach
                            </select>
                            <select name="brand_id" class="form-control form-control-line">
                                <option value="" selected disabled>Please Choose Brand</option>
                                @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                                @endforeach
                            </select>
                            <select name="sale_type" class="form-control form-control-line">
                                <option value="" selected disabled>Type</option>
                                <option value="0" {{ $product->sale_type == 0 ? 'selected' : '' }}>New</option>
                                <option value="1" {{ $product->sale_type == 1 ? 'selected' : '' }}>Sale</option>
                            </select>

                            <div class="discount" style="display: none;">
                                <input type="text" name="discount" placeholder="Discount">
                            </div>
                            <input type="text" name="profile" value="{{ $product->profile }}" placeholder="Company Profile">
                            <div>
                                <label>Hình ảnh hiện tại:</label>
                                <div style="display:flex; gap:20px; flex-wrap:wrap;">
                                    @foreach($images as $img)
                                    <div style="text-align:center;">
                                        <img src="{{ asset('upload/user/product/' . $product->id . '/' . $img) }}"
                                            style="width:120px; height:auto; display:block; margin-bottom:5px;">
                                        <label>
                                            <input type="checkbox" name="delete_images[]" value="{{ $img }}">
                                            Xóa
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div style="margin-top:15px;">
                                <label>Thêm hình ảnh mới:</label>
                                <input type="file" name="images[]" multiple>
                                @error('images')
                                <div style="color:red;">{{ $message }}</div>
                                @enderror
                            </div>
                            <textarea type="text" name="detail" value="{{ $product->detail }}" placeholder="Detail" /> </textarea>
                            <button type="submit" class="btn btn-default">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    $(document).ready(function() {
        let $saleType = $('select[name="sale_type"]');
        let $discount = $('.discount');

        if ($saleType.val() === '1') {
            $discount.show();
        }
        $saleType.on('change', function() {
            if ($(this).val() === '1') {
                $discount.show();
            } else {
                $discount.hide();
            }
        });
    });
</script>
@endsection