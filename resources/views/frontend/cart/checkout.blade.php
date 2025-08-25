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

    .shopper-informations {
        margin-bottom: 30px;
    }

    .shopper-info input,
    .bill-to input,
    .bill-to select {
        display: block;
        width: 100%;
        margin-bottom: 15px;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    p {
        color: #696763;
        font-size: 20px;
        font-weight: 300;
    }

    .bill-to {
        display: flex;
        justify-content: space-between;
    }

    .btn-primary {
        background: #FE980F;
        border: none;
        padding: 10px 20px;
        font-weight: bold;
    }
</style>
<section id="cart_items">
    <div class="container">
        <div class="breadcrumbs">
            <ol class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Check out</li>
            </ol>
        </div><!--/breadcrums-->

        <div class="step-one">
            <h2 class="heading">Step1</h2>
        </div>
        <div class="checkout-options">
            <h3>New User</h3>
            <p>Checkout options</p>
            <ul class="nav">
                <li>
                    <label><input type="checkbox"> Register Account</label>
                </li>
                <li>
                    <label><input type="checkbox"> Guest Checkout</label>
                </li>
                <li>
                    <a href=""><i class="fa fa-times"></i>Cancel</a>
                </li>
            </ul>
        </div><!--/checkout-options-->

        <div class="register-req">
            <p>Please use Register And Checkout to easily get access to your order history, or use Checkout as Guest</p>
        </div><!--/register-req-->

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Hiển thị thông báo thành công (nếu có) --}}
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        {{-- Hiển thị thông báo lỗi (nếu có) --}}
        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        @if(Auth::check())
        <h4>Xin chào {{ Auth::user()->name }}</h4>
        <form action="{{ route('frontend.member.cart-checkout-action') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">Checkout</button>
        </form>
        @else
        <form action="{{ route('frontend.member.cart-checkout-action') }}" method="POST">
            @csrf
            <div class="shopper-informations">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="shopper-info">
                            <p>Shopper Information</p>
                            <div class="form-group">
                                <input type="text" name="name" placeholder="User Name" required>
                                <input type="password" name="password" placeholder="Password" required>
                                <input type="password" name="password_confirmation" placeholder="Confirm password" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-5 clearfix">
                        <p>Bill To</p>
                        <div class="bill-to">
                            <div class="form-one">
                                <div class="form-group">
                                    <input type="email" name="email" placeholder="Email*" required>
                                    <input type="text" name="phone" placeholder="Phone *" required>
                                </div>
                            </div>
                            <div class="form-two">
                                <div class="form-group">
                                    <select name="id_country" class="form-control">
                                        @foreach ($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="address" placeholder="Address *" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Đăng ký & Checkout</button>
        </form>
        @endauth
        <div class="review-payment">
            <h2>Review & Payment</h2>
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
                                <input class="cart_quantity_input" type="text" name="quantity" value="{{$item['quantity']}}" autocomplete="off" size="2">
                            </div>
                        </td>
                        <td class="cart_total">
                            <p class="cart_total_price">{{$item['total']}}$</p>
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

        <!-- <div class="payment-options">
            <span>
                <label><input type="checkbox"> Direct Bank Transfer</label>
            </span>
            <span>
                <label><input type="checkbox"> Check Payment</label>
            </span>
            <span>
                <label><input type="checkbox"> Paypal</label>
            </span>
        </div> -->
    </div>
</section>
@endsection