
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> 
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="_token" content="{!! csrf_token() !!}" />
    <meta name="_url" content="{!! URL::to('/') !!}" />
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
    <title>{{ $app_name }} | {{ $page_title }}</title>

    <link rel="stylesheet" href="{{ asset('assets/adminlte3.2/plugins/fontawesome-free/css/all.min.css') }} ">
    <link rel="stylesheet" href="{{ asset('assets/adminlte3.2/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminlte3.2/plugins/toastr/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminlte3.2/plugins/confirm/css/jquery-confirm.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/adminlte3.2/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">    
    <link rel="stylesheet" href="{{ asset('assets/css/override.css') }}">
    

</head>

<body class="hold-transition layout-top-nav text-sm">
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-orange">
        <div class="container">
            <a href="/register" class="navbar-brand">
                <img src="{{ asset('assets/images/tcis_logos_with_texts.png') }}" alt="AdminLTE Logo" class="brand-image" style="width: 400px;">
                {{-- <span class="brand-text font-weight-light">{{ $app_name }}</span> --}}
            </a>
    
            <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-building"></i>
                        TCIS
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('registration') }}">
                        <i class="fas fa-user-plus"></i>
                        Register
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>
                </li>
            </ul>
        </div>
    
      
        </div>
      </nav>
    <div class="content-wrapper bg-system-image pb-4">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        {{-- <h1 class="m-0"> Top Navigation <small>Example 3.0</small></h1> --}}
                    </div>
                    <div class="col-sm-6">
                    {{-- 
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Layout</a></li>
                            <li class="breadcrumb-item active">Top Navigation</li>
                        </ol> 
                    --}}
                    </div>
                </div>
            </div>
        </div>
        <div class="content">