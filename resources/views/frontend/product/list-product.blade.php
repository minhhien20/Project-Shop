<h2 class="title text-center">
    Features Items
</h2>
@forelse ($products as $product)
<div class="col-sm-4">
    <div class="product-image-wrapper">
        <div class="single-products">
            <div class="productinfo text-center">
                <img src="{{ asset('upload/user/product/'. $product->id . '/' . $product->image) }}"
                    alt="" style="height: 250px; width: 100%; object-fit: cover;" />
                <h2>${{ $product->price }}</h2>
                <p>{{ $product->name }}</p>
                <a href="#" class="btn btn-default add-to-cart" data-id="{{ $product->id }}">
                    <i class="fa fa-shopping-cart"></i> Add to cart
                </a>
            </div>
            <div class="product-overlay">
                <div class="overlay-content">
                    <h2>${{ $product->price }}</h2>
                    <p>{{ $product->name }}</p>
                    <a href="{{ route('frontend.member.product-detail', $product->id) }}"
                        class="btn btn-default add-to-cart"><i class="fa fa-solid fa-info"></i>Detail</a>
                    <a href="#" class="btn btn-default add-to-cart add-to-cart_action" data-id="{{ $product->id }}">
                        <i class="fa fa-shopping-cart"></i>Add to cart
                    </a>
                </div>
            </div>
        </div>
        <div class="choose">
            <ul class="nav nav-pills nav-justified">
                <li><a href="#"><i class="fa fa-plus-square"></i>Add to wishlist</a></li>
                <li><a href="#"><i class="fa fa-plus-square"></i>Add to compare</a></li>
            </ul>
        </div>
    </div>
</div>
@empty
<p class="text-center">No products found.</p>
@endforelse
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(".add-to-cart_action").on("click", function(e) {
        e.preventDefault();

        let product_id = $(this).data("id");

        $.ajax({
            url: "{{ route('frontend.member.cart-add') }}",
            method: "POST",
            data: {
                product_id: product_id,
                _token: $('meta[name="csrf-token"]').attr("content")
            },
            success: function(response) {
                if (response.success) {
                    $("#cart-count").text(response.cartCount);
                    alert(response.message);
                    console.log(response.cart);
                }
            },
            error: function(xhr) {
                console.error("Lỗi AJAX:", xhr.responseText);
            }
        });
    });
</script>