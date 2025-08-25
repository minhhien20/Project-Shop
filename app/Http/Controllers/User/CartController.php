<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\MailNotify;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Countries;
use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\History;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CartController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $userId = Auth::id();
            $cartKey = 'cart_user_' . $userId . '.items';
            $cart = session($cartKey, []);
        } else {
            $cart = session('cart_guest.items', []);
        }
        return view('frontend.cart.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        if (Auth::check()) {
            $userId = Auth::id();
            $cartKey = 'cart_user_' . $userId . '.items';
            $cart = session($cartKey, []);
            $imageName = $product->image;
            if (isset($cart[$product->id])) {
                $cart[$product->id]['quantity'] += 1;
                $cart[$product->id]['total'] = $cart[$product->id]['price'] * $cart[$product->id]['quantity'];
            } else {
                $cart[$product->id] = [
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' =>  $imageName,
                    'quantity' => 1,
                    'total' => $product->price * 1,
                ];
            }
            session([$cartKey => $cart]);
        } else {
            $cart = session('cart_guest.items', []);
            $imageName = $product->image;
            if (isset($cart[$product->id])) {
                $cart[$product->id]['quantity'] += 1;
                $cart[$product->id]['total'] = $cart[$product->id]['price'] * $cart[$product->id]['quantity'];
            } else {
                $cart[$product->id] = [
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' =>  $imageName,
                    'quantity' => 1,
                    'total' => $product->price * 1,
                ];
            }
            session(['cart_guest.items' => $cart]);
        }
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = array_sum(array_column($cart, 'total'));
        return response()->json([
            'success' => true,
            'message' => 'Đã thêm vào giỏ hàng',
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal,
        ]);
    }

    public function update(Request $request)
    {
        $productId = $request->product_id;
        $action = $request->action;

        if (Auth::check()) {
            $cartKey = 'cart_user_' . Auth::id() . '.items';
        } else {
            $cartKey = 'cart_guest.items';
        }

        $cart = session($cartKey, []);

        if (isset($cart[$productId])) {
            if ($action === 'up') {
                $cart[$productId]['quantity']++;
            } elseif ($action === 'down') {
                $cart[$productId]['quantity'] = max(1, $cart[$productId]['quantity'] - 1);
            }

            $cart[$productId]['total'] = $cart[$productId]['price'] * $cart[$productId]['quantity'];
            session([$cartKey => $cart]);

            $cartTotal = array_sum(array_column($cart, 'total'));
            $cartCount = array_sum(array_column($cart, 'quantity'));
            return response()->json([
                'success' => true,
                'quantity' => $cart[$productId]['quantity'],
                'total' => $cart[$productId]['total'],
                'cartTotal' => $cartTotal,
                'cartCount' => $cartCount,
            ]);
        }

        return response()->json(['success' => false]);
    }

    public function remove(Request $request)
    {
        $productId = $request->product_id;

        if (Auth::check()) {
            $userId = Auth::id();
            $cartKey = 'cart_user_' . $userId . '.items';
        } else {
            $cartKey = 'cart_guest.items';
        }

        $cart = session()->get($cartKey, []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session([$cartKey => $cart]);
        }

        $cartTotal = array_sum(array_column($cart, 'total'));
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return response()->json([
            'success' => true,
            'cartTotal' => $cartTotal,
            'cartCount' => $cartCount,
        ]);
    }

    public function checkoutView()
    {
        $countries = Countries::all();
        if (Auth::check()) {
            $userId = Auth::id();
            $cartKey = 'cart_user_' . $userId . '.items';
            $cart = session($cartKey, []);
        } else {
            $cart = session('cart_guest.items', []);
        }
        return view('frontend.cart.checkout', compact('cart', 'countries'));
    }

    public function checkout(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $cartKey = 'cart_user_' . $user->id . '.items';
            $cart = session()->get($cartKey, []);
            $id_user = $user->id;
            $name = $user->name;
            $email = $user->email;
            $phone = $user->phone ?? $request->phone ?? '';
            $address = $user->address ?? '';
        } else {
            $cart = session('cart_guest.items', []);

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'phone' => 'required|string|max:20',
                'password' => 'required|string|min:6|confirmed',
                'id_country' => 'required|exists:countries,id',
                'address' => 'required|string|max:255',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => bcrypt($request->password),
                'address' => $request->address,
                'id_country' => $request->id_country,
            ]);
            Auth::login($user);

            $id_user = $user->id;
            $name = $user->name;
            $email = $user->email;
            $phone = $user->phone;
            $address = $user->address;
            $cartKey = 'cart_user_' . $id_user . '.items';
            session([$cartKey => $cart]);
        }

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Giỏ hàng trống!');
        }

        $total = array_sum(array_column($cart, 'total'));

        $order = Order::create([
            'user_id' => $id_user,
            'total'   => $total,
            'status'  => 'pending',
        ]);

        foreach ($cart as $items => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $items,
                'name'       => $item['name'],
                'price'      => $item['price'],
                'quantity'   => $item['quantity'],
                'total'      => $item['total'],
            ]);
        }

        History::create([
            'email'   => $email,
            'phone'   => $phone,
            'name'    => $name,
            'id_user' => $id_user,
            'price'   => $total,
        ]);

        $data = [
            'order' => $order,
            'cart'  => $cart,
            'name'  => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
        ];

        Mail::to($email)->send(new MailNotify($data));

        session()->forget($cartKey);
        session()->forget('cart_guest.items');

        return redirect()->route('frontend.member.cart-view')
            ->with('success', 'Đặt hàng thành công!');
    }
}
