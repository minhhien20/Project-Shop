<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Models\Countries;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $products = Product::orderBy('created_at', 'desc')
                    ->paginate(6);
        $categories = Category::all();
        $brands = Brand::all();

        return view('frontend.product.index', compact('products', 'categories', 'brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Countries::all();
        return view('frontend.account.register', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $avatarName = null;
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            if ($avatar->isValid()) {
                $avatarName = time() . "_" . uniqid() . "." . $avatar->getClientOriginalExtension();
                $avatar->move(public_path('upload/user/avatar'), $avatarName);
            } else {
                return back()->withErrors(['avatar' => 'File ảnh không hợp lệ']);
            }
        }
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'avatar' => $avatarName,
            'id_country' => $request->id_country,
            'level' => $request->has('level') ? (int) $request->input('level') : 0,
        ]);
        return redirect()->route('frontend.member.login-page')->with('success', 'User created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $userId = Auth::id();
        $countries = Countries::all();
        $user = User::find($userId);

        return view('frontend.account.update-account', compact('user', 'countries'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserRequest $request)
      {
        $userId = Auth::id();
        $user = User::findOrFail($userId);

        $data = $request->all();
        $avatar = $request->avatar;
        if(!empty($avatar)){
        $avatarName = time() . "_" . uniqid() . "." . $avatar->getClientOriginalExtension();
        $data['avatar'] = $avatarName;
        }
        if(!empty($data['password'])){
            $data['password'] = bcrypt($data['password']);
        }else{
            $data['password'] = $user->password;
        }

        if ($user->update($data)) {
            if (!empty($avatar)) {
                $avatar->move('upload/user/avatar', $avatarName);
            }
            return redirect()->back()->with('success', __('Update profile success.'));
        } else {
            return redirect()->back()->withErrors('Update profile error.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
