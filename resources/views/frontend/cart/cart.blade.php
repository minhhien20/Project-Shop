@extends('frontend.layout.no-side')
@section('content')
<style>
    .cart_summary {
        text-align: right;
        background: #f9f9f9;
        padding: 10px 15px;
        border-radius: 6px;
        margin-top: 10px;
        font-size: 18px;
        font-weight: bold;
        border: 1px solid #ddd;
    }
</style>
<section id="cart_items">
    <div class="container">
        <div class="breadcrumbs">
            <ol class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Shopping Cart</li>
            </ol>
        </div>
        <div class="table-responsive cart_info">
            <table class="table table-condensed">
                <thead>
                    <tr class="cart_menu">
                        <td class="image">Item</td>
                        <td class="description"></td>
                        <td class="price">Price</td>
                        <td class="quantity">Quantity</td>
                        <td class="total">Total</td>
                        <td></td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                    <tr>
                        <td class="cart_product">
                            <a href=""><img src="{{ asset('upload/user/product/' .$id.'/' . $item['image']) }}" style="height: 150px;" alt=""></a>
                        </td>
                        <td class="cart_description">
                            <h4><a href="">{{$item['name']}}</a></h4>
                            <p>Web ID: 1089772</p>
                        </td>
                        <td class="cart_price">
                            <p>{{$item['price']}}$</p>
                        </td>
                        <td class="cart_quantity">
                            <div class="cart_quantity_button">
                                <a class="cart_quantity_up" data-id="{{ $id }}" href=""> + </a>
                                <input class="cart_quantity_input" type="text" name="quantity" value="{{$item['quantity']}}" autocomplete="off" size="2">
                                <a class="cart_quantity_down" data-id="{{ $id }}" href=""> - </a>
                            </div>
                        </td>
                        <td class="cart_total">
                            <p class="cart_total_price">{{$item['total']}}$</p>
                        </td>
                        <td class="cart_delete">
                            <a class="cart_quantity_delete" data-id="{{ $id }}" href=""><i class="fa fa-times"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
            <div class="cart_summary">
                <strong>Cart Total: </strong>
                <span id="cart-total">{{ array_sum(array_column($cart, 'total')) }}$</span>
            </div>
        </div>
    </div>
</section> <!--/#cart_items-->

<section id="do_action">
    <div class="container">
        <div class="heading">
            <h3>What would you like to do next?</h3>
            <p>Choose if you have a discount code or reward points you want to use or would like to estimate your delivery cost.</p>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <div class="chose_area">
                    <ul class="user_option">
                        <li>
                            <input type="checkbox">
                            <label>Use Coupon Code</label>
                        </li>
                        <li>
                            <input type="checkbox">
                            <label>Use Gift Voucher</label>
                        </li>
                        <li>
                            <input type="checkbox">
                            <label>Estimate Shipping & Taxes</label>
                        </li>
                    </ul>
                    <ul class="user_info">
                        <li class="single_field">
                            <label>Country:</label>
                            <select>
                                <option>United States</option>
                                <option>Bangladesh</option>
                                <option>UK</option>
                                <option>India</option>
                                <option>Pakistan</option>
                                <option>Ucrane</option>
                                <option>Canada</option>
                                <option>Dubai</option>
                            </select>

                        </li>
                        <li class="single_field">
                            <label>Region / State:</label>
                            <select>
                                <option>Select</option>
                                <option>Dhaka</option>
                                <option>London</option>
                                <option>Dillih</option>
                                <option>Lahore</option>
                                <option>Alaska</option>
                                <option>Canada</option>
                                <option>Dubai</option>
                            </select>

                        </li>
                        <li class="single_field zip-field">
                            <label>Zip Code:</label>
                            <input type="text">
                        </li>
                    </ul>
                    <a class="btn btn-default update" href="">Get Quotes</a>
                    <a class="btn btn-default check_out" href="">Continue</a>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="total_area">
                    <ul>
                        <li>Cart Sub Total <span>$59</span></li>
                        <li>Eco Tax <span>$2</span></li>
                        <li>Shipping Cost <span>Free</span></li>
                        <li>Total <span>$61</span></li>
                    </ul>
                    <a class="btn btn-default update" href="">Update</a>
                    <a class="btn btn-default check_out" href="{{ Route('frontend.member.cart-checkout') }}">Check Out</a>
                </div>
            </div>
        </div>
    </div>
</section><!--/#do_action-->
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.cart_quantity_up, .cart_quantity_down').on('click', function(e) {
            e.preventDefault();

            let product_id = $(this).data('id');
            let action = $(this).hasClass('cart_quantity_up') ? 'up' : 'down';
            let row = $(this).closest('tr');

            $.ajax({
                url: "{{ route('frontend.member.cart-update')}}",
                method: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    product_id: product_id,
                    action: action
                },
                success: function(response) {
                    if (response.success) {
                        row.find('.cart_quantity_input').val(response.quantity);
                        row.find('.cart_total_price').text(response.total + '$');
                        $('#cart-total').text(response.cartTotal + '$');
                        $("#cart-count").text(response.cartCount);
                    }
                }
            });
        });
    });
    $(document).on('click', '.cart_quantity_delete', function(e) {
        e.preventDefault();

        let button = $(this);
        let product_id = button.data('id');

        $.ajax({
            url: "{{ route('frontend.member.cart-remove')}}",
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                product_id: product_id
            },
            success: function(response) {
                if (response.success) {
                    button.closest('tr').remove();
                    $('#cart-total').text(response.cartTotal + '$');
                    if (response.cartTotal == 0) {
                        $('.cart_summary').html('<strong>Cart is empty</strong>');
                    }
                    $("#cart-count").text(response.cartCount);
                }
            }
        });
    });
</script>