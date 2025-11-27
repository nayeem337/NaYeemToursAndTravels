@extends('frontend.main')

@section('title')
    About Us
@endsection

@section('content')
    <!-- Banner-area -->
    <section class="same-section-spacing bg-banner"
        style="background-image: url('{{ asset('Frontend/assets/images/banner.jpg') }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-box" style="padding: 20px;">
                        <h2 style="color: white;">About Us</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: white;"
                                        aria-label="Home">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page" style="color: white;">
                                    Service</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End-banner-area -->





    <!-- About Detail Section -->
    <section class="same-section-spacing about-detail-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="about-detail-box">


                        {{-- @if ($about->image)
                            <div class="about-image mb-4">
                                <img src="{{ asset($about->image) }}" alt="{{ $about->title }}">
                            </div>
                        @endif --}}

                        {{-- <h2 class="about-title mb-3">{{ $about->title }}</h2> --}}

                        {{-- <div class="about-content mb-4">
                            {!! $about->description !!}
                        </div> --}}


                        @if ($about->service_title && $about->service_description)
                            <h3 class="service-title">{{ $about->service_title }}</h3>
                            <p class="service-description">{!! $about->service_description !!}</p>
                        @endif

                        <a href="{{ route('about.us') }}" class="read-btn mt-4 d-inline-block">
                            ← Back to About Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End About Detail Section -->




    <!-- Custom CSS -->
    <style>
        .about-detail-box {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .about-detail-box .about-title {
            font-size: 1.8rem;
            color: #198754;
            margin-bottom: 15px;
        }

        .about-detail-box .about-image img {
            width: 100%;
            border-radius: 8px;
        }

        .about-detail-box .about-content,
        .about-detail-box .service-description {
            font-size: 1rem;
            line-height: 1.8;
            color: #555555;
            margin-top: 10px;
        }

        .about-detail-box .service-title {
            font-size: 1.3rem;
            color: #28a745;
            margin-top: 20px;
        }

        .about-detail-box .read-btn {
            font-weight: 500;
            color: #198754;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .about-detail-box .read-btn:hover {
            color: #145c32;
        }

        @media (max-width: 768px) {
            .about-detail-box {
                padding: 20px;
            }

            .about-detail-box .about-title {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .about-detail-box {
                padding: 15px;
            }

            .about-detail-box .about-title {
                font-size: 1.3rem;
            }

            .about-detail-box .about-content,
            .about-detail-box .service-description {
                font-size: 0.95rem;
            }
        }
    </style>
@endsection
