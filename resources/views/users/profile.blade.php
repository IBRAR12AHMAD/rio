@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Manage User Profile</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>User Profile
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="main-body">
                <div class="row">
                    <!-- Profile Image Section -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('updateprofile') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="d-flex flex-column align-items-center text-center">
                                        <label for="profileImageInput" style="cursor: pointer;">
                                            <div id="imgPreview" 
                                                class="rounded-circle" 
                                                style="
                                                    background-image: url('{{ Auth::user()->profile_img ? asset('public/userprofile/' . Auth::user()->profile_img) : asset('public/userprofile/21.jpg') }}');
                                                    width: 110px;
                                                    height: 110px;
                                                    background-size: cover;
                                                    background-position: center;">
                                            </div>
                                        </label>
                                        <input type="file" name="profile_img" id="profileImageInput" class="d-none" accept="image/*" onchange="previewImage(event)">
                                        <div class="mt-3">
                                            <h4>{{ Auth::user()->name }}</h4>
                                            <p class="text-secondary mb-1">{{ Auth::user()->designation }}</p>
                                            <p class="text-muted font-size-sm">{{ Auth::user()->address }}</p>
                                        </div>
                                        <div class="col-sm-12 text-center mt-2">
                                            <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i>Upload</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- User Information Section -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">Full Name</h6></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="{{ Auth::user()->name }}" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">Email</h6></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="{{ Auth::user()->email }}" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">Phone</h6></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="{{ Auth::user()->phone_number }}" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">Address</h6></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="{{ Auth::user()->address }}" />
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button class="btn btn-primary px-4">Save Changes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<!---------Function to preview the selected image--------->
<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('imgPreview');
            output.style.backgroundImage = 'url(' + reader.result + ')';
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
