@extends('frontend.layout.no-side')
@section('content')
<style>
    .full-height-center {
        min-height: 50vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-form {
        width: 100%;
        max-width: 400px;
        min-width: 200px;
        padding: 20px;
        background-color: #fff;
    }

    .login-form h2 {
        margin-bottom: 20px;
        text-align: center;
    }

    .login-form input[type="text"],
    .login-form input[type="email"] {
        width: 100%;
        margin-bottom: 15px;
        padding: 10px;
        background: #f2f2eb;
        border: 1px solid #ddd;
    }

    .login-form span {
        display: inline-block;
        margin-bottom: 15px;
    }

    .login-form .btn {
        background-color: #FE980F;
        color: #fff;
        border: none;
        padding: 10px 25px;
    }
</style>

<div class="container full-height-center">
    <div class="login-form">
        <h2>Login to your account</h2>
        <form action="{{route('frontend.member.login')}}" method="POST">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin-bottom: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <input type="email" name="email" placeholder="Email Address" />
            <input type="password" name="password" placeholder="Password" />
            <span>
                <input type="checkbox" name="remember_me" class="checkbox"> Keep me signed in
            </span>
            <br>
            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</div>
@endsection
