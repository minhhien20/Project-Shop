@extends('frontend.layout.no-side')
@section('content')
<section>
	<div class="container">
		<div class="row">
			<div class="col-sm-3">
				@include('frontend.layout.nav-side-member')
			</div>
			<div class="col-sm-9">
				<div class="blog-post-area">
					<h2 class="title text-center">Update User</h2>
					<div class="signup-form"><!--sign up form-->
						<h2>New User Signup!</h2>
						@if(session('success'))
						<div class="alert alert-success alert-dismissible">
							<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
							<h4><i class="icon fa fa-check"></i> Thông báo!</h4>
							{{session('success')}}
						</div>
						@endif
						@if($errors->any())
						<div class="alert alert-danger alert-dismissible">
							<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
							<h4><i class="icon fa fa-check"></i> Thông báo!</h4>
							<ul>
								@foreach($errors->all() as $error)
								<li>{{$error}}</li>
								@endforeach
							</ul>
						</div>
						@endif
						<form action="{{ route('frontend.member.account-update') }}" method="POST" enctype="multipart/form-data">
							@csrf
							@method('PUT')
							<input type="text" name="name" value="{{ $user->name }}" placeholder="Name" />
							<input type="email" name="email" value="{{ $user->email }}" placeholder="Email Address" />
							<input type="password" name="password" placeholder="Password" >
							<input type="password" name="password_confirmation" placeholder="Confirm Password" >
							<input type="text" name="address" value="{{ $user->address }}" placeholder="Address" />
							<select name="id_country" class="form-control form-control-line">
								@foreach ($countries as $country)
								<option value="{{ $country->id }}" {{ $user->id_country == $country->id ? 'selected' : '' }}>
									{{ $country->name }}
								</option>
								@endforeach
							</select>
							<input type="text" name="phone" value="{{ $user->phone }}" placeholder="Phone" />
							<input type="file" name="avatar" placeholder="Avatar" />
							<button type="submit" class="btn btn-default">Update</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection