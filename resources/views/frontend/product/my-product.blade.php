@extends('frontend.layout.no-side')
@section('content')
<section>
    <div class="container">
        <div class="row">
            <div class="col-sm-3">
                @include('frontend.layout.nav-side-member')
            </div>
            <div class="col-sm-9">
                <div class="table-responsive cart_info">
                    <table class="table table-condensed">
                        <thead>
                            <tr class="cart_menu" style="background-color:#FE980F">
                                <td class="image">Image</td>
                                <td class="name">Name</td>
                                <td class="category">Category</td>
                                <td class="brand">Brand</td>
                                <td class="price">Price</td>
                                <td class="action">Action</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td class="product_img">
                                    <img src="{{ $product->image ? asset('upload/user/product/'. $product->id . '/' . $product->image) : asset('upload/user/avatar/default.jpg') }}"
                                        alt="Product Image"
                                        style="width: 120px; height: 150px; border-radius: 5px;">
                                </td>
                                <td class="product_name">
                                    {{ $product->name }}
                                </td>
                                <td class="product_category">
                                    {{ $product->category ? $product->category->title : '' }}
                                </td>
                                <td class="product_brand">
                                    {{ $product->brand ? $product->brand->name : '' }}
                                </td>
                                <td class="product_price">
                                    {{ $product->price }}
                                </td>
                                <td class="product_action">
                                    <a href="{{ route('frontend.member.product-edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('frontend.member.product-delete', $product->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-end mt-3">
                        {{ $products->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

<script>
    $(document).ready(function() {
        let $saleType = $('select[name="sale_type"]');
        let $discount = $('.discount');

        // Hiển thị nếu load lại form và đang chọn Sale
        if ($saleType.val() === '1') {
            $discount.show();
        }

        // Bắt sự kiện change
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