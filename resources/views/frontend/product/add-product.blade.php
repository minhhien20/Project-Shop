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
                    <h2 class="title text-center">Add Product</h2>
                    <div class="signup-form"><!--sign up form-->
                        <h2>Add New Product!</h2>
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
                        <form action="{{ route('frontend.member.product-store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="text" name="name" value="" placeholder="Name" />
                            <input type="price" name="price" value="" placeholder="Price" />
                            <select name="category_id" class="form-control form-control-line">
                                <option value="" selected disabled>Please Choose Category</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->title }}
                                </option>
                                @endforeach
                            </select>
                            <select name="brand_id" class="form-control form-control-line">
                                <option value="" selected disabled>Please Choose Brand</option>
                                @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">
                                    {{ $brand->name }}
                                </option>
                                @endforeach
                            </select>
                            <select name="sale_type" class="form-control form-control-line">
                                <option value="" selected disabled>Type</option>
                                <option value="0" {{ old('sale_type') == "0" ? 'selected' : '' }}>New</option>
                                <option value="1" {{ old('sale_type') == "1" ? 'selected' : '' }}>Sale</option>
                            </select>

                            <div class="discount" style="display: none;">
                                <input type="text" name="discount" placeholder="Discount">
                            </div>
                            <input type="text" name="profile" placeholder="Company Profile">
                            <input type="file" name="images[]" multiple/>
                            <textarea type="text" name="detail" placeholder="Detail" /> </textarea>
                            <button type="submit" class="btn btn-default">Add</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

<script>
$(document).ready(function (){
    let $saleType = $('select[name="sale_type"]');
    let $discount = $('.discount');

    // Hiển thị nếu load lại form và đang chọn Sale
    if ($saleType.val() === '1') {
        $discount.show();
    }

    // Bắt sự kiện change
    $saleType.on('change', function(){
        if ($(this).val() === '1') {
            $discount.show();
        } else {
            $discount.hide();
        }
    });
});
</script>
@endsection