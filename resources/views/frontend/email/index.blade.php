<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; color:#333;">
    <h2>Xin chào {{ $data['name'] }}</h2>
    <p>Cảm ơn bạn đã đặt hàng! Đây là thông tin đơn hàng của bạn:</p>

    <table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse: collapse; text-align: left;">
        <thead style="background: #f2f2f2;">
            <tr>
                <th>Item</th>
                <th>Description</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['cart'] as $id => $item)
                <tr>
                    <td style="text-align:center;">
                        <img src="{{ asset('upload/user/product/' .$id. '/' . $item['image']) }}" alt="" style="height:80px;">
                    </td>
                    <td>
                        <strong>{{ $item['name'] }}</strong><br>
                        Web ID: {{ $id }}
                    </td>
                    <td>{{ $item['price'] }}$</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ $item['total'] }}$</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top: 20px; font-size: 16px;">
        <strong>Cart Total: </strong>
        {{ array_sum(array_column($data['cart'], 'total')) }}$
    </p>

    <hr>
    <p>Thông tin khách hàng:</p>
    <ul>
        <li><strong>Tên:</strong> {{ $data['name'] }}</li>
        <li><strong>Email:</strong> {{ $data['email'] }}</li>
        <li><strong>Phone:</strong> {{ $data['phone'] }}</li>
    </ul>

    <p style="margin-top:30px;">Chúng tôi sẽ liên hệ sớm để xác nhận đơn hàng. Xin cảm ơn!</p>
</body>
</html>