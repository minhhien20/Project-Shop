@extends('frontend.layout.no-side')
@section('content')
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

</head>
<style>
    .container {
        padding: 20px;
    }

    .card-profile {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.09);
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 10px;
    }

    .profile-name {
        font-weight: bold;
        font-size: 20px;
    }

    .profile-title {
        color: #999;
        margin-bottom: 15px;
    }

    .info-label {
        font-weight: bold;
        font-size: 14px;
        color: #888;
    }

    .map-box iframe {
        width: 100%;
        height: 150px;
        border: none;
    }

    .btn-social {
        margin-right: 5px;
        width: 36px;
        height: 36px;
        padding: 6px;
        text-align: center;
    }
</style>

<body>
    <div class="container profile-container">
        <div class="row card-profile">
            <!-- Left Column -->
            <div class="col-md-4 text-center">
                <img src="{{ asset('upload/user/avatar/default.jpg') }}" class="profile-avatar" alt="avatar">
                <div class="profile-name"></div>
                <div class="profile-title">Accounts Manager Amix corp</div>

                <div class="row text-center mb-3">
                    <div class="col-6"><strong>254</strong></div>
                    <div class="col-6"><strong>54</strong></div>
                </div>

                <p class="info-label">Email address</p>
                <p></p>
                <p class="info-label">Phone</p>
                <p></p>
                <p class="info-label">Address</p>
                <p></p>

                <div class="map-box mb-2">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d470029.1604841957!2d72.29955005258641!3d23.019996818380896!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e848aba5bd449%3A0x4fcedd11614f6516!2sAhmedabad%2C+Gujarat!5e0!3m2!1sen!2sin!4v1493204785508"></iframe>
                </div>

                <div class="mb-3">
                    <button class="btn btn-default btn-social"><i class="fa fa-facebook"></i></button>
                    <button class="btn btn-default btn-social"><i class="fa fa-twitter"></i></button>
                    <button class="btn btn-default btn-social"><i class="fa fa-youtube-play"></i></button>
                </div>
            </div>
            <!-- Right Column -->
            <div class="col-md-8">
                @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <form method="POST" action="{{ route('frontend.member.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Phone No</label>
                        <input type="text" name="phone" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Avatar</label>
                        <input type="file" name="avatar" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Select Country</label>
                        <select name="id_country" class="form-control">
                            @foreach ($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>User Level</label>
                        <select name="level" class="form-control">
                            <option value="0" {{ old('level') == "0" ? 'selected' : '' }}>User</option>
                            <option value="1" {{ old('level') == "1" ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Create User</button>
                </form>
            </div>
        </div>
    </div>


</html>

@endsection