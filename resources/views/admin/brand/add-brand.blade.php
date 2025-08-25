@extends('admin.layout.master')

@section('content')
<div id="main-wrapper" data-navbarbg="skin6" data-theme="light" data-layout="vertical" data-sidebartype="full" data-boxed-layout="full">
    <div class="page-wrapper">
        <!-- Breadcrumb -->
        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-5 align-self-center">
                    <h4 class="page-title">Add Brand</h4>
                </div>
                <div class="col-7 align-self-center">
                    <div class="d-flex align-items-center justify-content-end">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.brand') }}">Brand</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Add Brand</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Create New Brand</h4>
                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            <form action="{{ route('admin.brand.store') }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="name">brand Title</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter Brand Title">
                                </div>

                                <button type="submit" class="btn btn-success mt-3">Save</button>
                                <a href="{{ route('admin.brand') }}" class="btn btn-secondary mt-3">Cancel</a>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection