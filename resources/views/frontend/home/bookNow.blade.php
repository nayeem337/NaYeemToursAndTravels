@extends('frontend.main')

@section('title')
    Booking
@endsection

@section('content')
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('/') }}Frontend/assets/css/bootstrap.min-5.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('/') }}Frontend/assets/css/all.min_n.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        /* Banner */
        .booking-banner {
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            position: relative;
        }

        .booking-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
        }

        .booking-banner .banner-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #fff;
        }

        .booking-banner h2 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .booking-banner .breadcrumb {
            justify-content: center;
            background: transparent;
            margin-bottom: 0;
        }

        .booking-banner .breadcrumb .breadcrumb-item a {
            color: #fff;
            text-decoration: none;
        }

        .booking-banner .breadcrumb .breadcrumb-item.active {
            color: #ffc107;
        }

        /* Booking Section */
        .booking-section {
            padding: 70px 0;
        }

        .booking-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            padding: 40px 30px;
            max-width: 700px;
            margin: auto;
        }

        .booking-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .booking-title h2 {
            font-size: 28px;
            font-weight: 700;
            color: #222;
        }

        .form-control,
        .form-select {
            height: 48px;
            border-radius: 8px;
            font-size: 15px;
        }

        .btn-book {
            background: #28a745;
            border: none;
            padding: 14px 32px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-book:hover {
            background: #218838;
        }

        @media (max-width: 768px) {
            .booking-banner h2 {
                font-size: 30px;
            }

            .btn-book {
                width: 100%;
            }
        }
    </style>

    <!-- Banner -->
    <section class="booking-banner"
        style="background-image: url('{{ asset('Frontend/assets/images/banner.jpg') }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-content">
                        <h2>Booking</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Booking Page</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Banner -->

    <!-- Booking Form -->
    <section class="booking-section">
        <div class="container">
            <div class="booking-card">
                <div class="booking-title">
                    <h2>Book Now</h2>
                    <p>Fill in your details and start your journey!</p>
                </div>

                <!-- Success Message -->
                @if (session('message'))
                    <div class="alert alert-success text-center">
                        {{ session('message') }}
                    </div>
                @endif



                {{-- Form --}}
                {{-- 

                <form method="POST" action="{{ route('booking.store') }}">
                    @csrf

                    <div class="row g-4">
                        <!-- Name -->
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                placeholder="Enter your name" required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}"
                                placeholder="Enter your phone number" required>
                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Package -->
                        <div class="col-12">
                            <label class="form-label">Select Package</label>
                            <select name="package" class="form-select" required>
                                <option value="" disabled {{ old('package') ? '' : 'selected' }}>Choose a package
                                </option>
                                @foreach ($packages as $package)
                                    <option value="{{ $package->id }}"
                                        {{ old('package') == $package->id ? 'selected' : '' }}>
                                        {{ $package->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('package')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <div class="col-12 text-center">
                            <button type="submit" class="btn-book"
                                onclick="this.disabled=true; this.form.submit();">Submit</button>
                        </div>
                    </div>
                </form>


                 --}}
                {{-- Form --}}






                <!-- Booking Form -->
                <form method="POST" action="{{ route('booking.store') }}">
                    @csrf
                    <div class="row g-4">
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                placeholder="Enter your name" required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}"
                                placeholder="Enter your phone number" required>
                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Package Selection -->
                        @if (!$selectedPackage)
                            <div class="col-12">
                                <label class="form-label">Select Package</label>
                                <select name="package" class="form-select" required>
                                    <option value="" disabled selected>Choose a package</option>
                                    @foreach ($packages as $package)
                                        <option value="{{ $package->id }}"
                                            {{ old('package') == $package->id ? 'selected' : '' }}>
                                            {{ $package->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('package')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        @else
                            <!-- Hidden input if package already selected -->
                            <input type="hidden" name="package" value="{{ $selectedPackage->id }}">
                            <div class="col-12">
                                <p>Booking Package: <strong>{{ $selectedPackage->name }}</strong></p>
                            </div>
                        @endif

                        <!-- Submit Button -->
                        <div class="col-12 text-center">
                            <button type="submit" class="btn-book">Submit</button>
                        </div>
                    </div>
                </form>
                <!-- End Form -->





            </div>
    </section>
    <!-- End Booking Form -->
@endsection
