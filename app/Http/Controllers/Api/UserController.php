<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Models\Product;
use App\Models\User;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $login = [
            'email' => $request->email,
            'password' => $request->password,
        ];
        $remember = false;
        if ($request->remenber_me) {
            $remember = true;
        }
        if (Auth::attempt($login, $remember)) {
            /** @var \App\Models\User $user */
            $user  = Auth::user();

            $token = $user->createToken('authToken')->plainTextToken;

            return response()->json([
                'status'  => true,
                'message' => 'Login successful',
                'token'   => $token,
                'user'    => $user
            ], 200);
        }
        // Nếu sai email/password
        return response()->json([
            'status'  => false,
            'message' => 'Email or password is not correct',
        ], 401);
    }

    public function myProduct()
    {
        $products = Product::orderBy('created_at', 'desc')
            ->paginate(6);

        return response()->json([
            'status' => true,
            'data' => $products,
        ]);
    }

    public function store(UserRequest $request)
    {
        $avatarName = null;
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            if ($avatar->isValid()) {
                $avatarName = time() . "_" . uniqid() . "." . $avatar->getClientOriginalExtension();
                $avatar->move(public_path('upload/user/avatar'), $avatarName);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'File ảnh không hợp lệ'
                ], 422);
            }
        }
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'avatar' => $avatarName,
            'id_country' => $request->id_country,
            'level' => $request->has('level') ? (int) $request->input('level') : 0,
        ]);
        return response()->json([
            'status' => 'Register Successfully',
            'data' => $user,
            'avatar_url' => $avatarName 
            ? asset('upload/user/avatar/' . $avatarName) 
            : asset('upload/user/avatar/default.jpg'),
        ]);
    }

    public function edit(UserRequest $request)
    {
        $userId = Auth::id();
        $user = User::findOrFail($userId);

        $data = $request->all();
        $avatar = $request->file('avatar');

        if (!empty($avatar)) {
            $avatarName = time() . "_" . uniqid() . "." . $avatar->getClientOriginalExtension();
            $data['avatar'] = $avatarName;
        }

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            $data['password'] = $user->password; // giữ nguyên mật khẩu cũ
        }

        if ($user->update($data)) {
            if (!empty($avatar)) {
                $avatar->move(public_path('upload/user/avatar'), $avatarName);
            }

            return response()->json([
                'success' => true,
                'message' => 'Update profile success.',
                'user' => $user,
                'avatar_url' => $user->avatar
                    ? asset('upload/user/avatar/' . $user->avatar)
                    : asset('upload/user/avatar/default.jpg'),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Update profile error.'
            ], 500);
        }
    }
}
