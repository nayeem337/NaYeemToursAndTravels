@extends('frontend.main')

@section('title')
    Packages
@endsection

@section('content')
    <!-- Banner-area -->
    <section class="same-section-spacing bg-banner"
        style="background-image: url('{{ asset('Frontend/assets/images/banner.jpg') }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-box" style="padding: 20px;">
                        <h2 style="color: white;">Packages</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: white;"
                                        aria-label="Home">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page" style="color: white;">Our Packages
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End-banner-area -->


    <!-- Packages Section -->

    {{-- <section class="py-4 bg-light">
        <div class="container">
            @foreach ($categories as $category)
                <div class="row g-3 mb-5">
                    @foreach ($category->packages as $package)
                        <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                            <div class="card package-card h-100 border-0 shadow-sm overflow-hidden">
                                <img src="{{ asset($package->iconic_photo) }}" class="card-img-top package-img"
                                    alt="{{ $package->name }}">
                                <div class="card-body text-center p-2">
                                    <h5 class="fw-bold fs-6">{{ $package->title }}</h5>
                                    <p class="text-muted small mb-2">
                                        {{ $package->duration }} Start From
                                        <span class="fw-bold text-success">${{ $package->price }}</span>
                                    </p>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="btn btn-white rounded-pill px-3 py-1 book-btn">Book Now</a>
                                        <a href="{{ route('package.details', $package->slug) }}"
                                            class="btn btn-white rounded-pill px-3 py-1 read-btn">Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section> --}}




    <section class="py-4 bg-light">
        <div class="container">
            <h3 class="mb-3">{{ $category->name }}</h3>
            <div class="row g-3 mb-5">
                @foreach ($category->packages as $package)
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                        <div class="card package-card h-100 border-0 shadow-sm overflow-hidden">
                            <img src="{{ asset($package->iconic_photo) }}" class="card-img-top package-img"
                                alt="{{ $package->name }}">
                            <div class="card-body text-center p-2">
                                <h5 class="fw-bold fs-6">{{ $package->title }}</h5>
                                <p class="text-muted small mb-2">
                                    {{ $package->duration }} Start From
                                    <span class="fw-bold text-success">${{ $package->price }}</span>
                                </p>
                                <div class="d-flex justify-content-center gap-2">

                                    {{-- <a href="{{ route('book.now', $package->slug) }}"
                                        class="btn btn-white rounded-pill px-3 py-1 book-btn">Book Now</a>
                                         --}}
                                    <a href="{{ route('book.now', ['package_id' => $package->id]) }}"
                                        class="btn btn-white rounded-pill px-3 py-1 book-btn">Book Now</a>

                                    <a href="{{ route('package.details', $package->slug) }}"
                                        class="btn btn-white rounded-pill px-3 py-1 read-btn">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>




    <!-- Packages Section -->





    <!-- offer-section -->
{{-- 
    <section class="offer-area-one same-section-spacing"
        style="background-image:url('{{ asset('Frontend/assets/images/package.jpg') }}'); background-size: cover; background-position: center; position: relative;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="add-area"
                        style="background: rgba(0, 0, 0, 0.6); padding: 30px; border-radius: 15px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4); backdrop-filter: blur(5px); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                        <h3 style="color: white; font-weight: 700; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);">$1000 per
                            person - 6 nights</h3>
                        <h2 style="color: white; font-weight: 800; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);">Discount
                            <span style="color: #28a745; font-weight: 900;">10-30%</span> Off
                        </h2>
                        <p
                            style="color: white; font-size: 1.1rem; line-height: 1.6; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);">
                            If you’re looking for a truly memorable family break, here you’ll find the lowest price on the
                            right hotel for you. It's indescribable. Stay up to date and check out the deals for these
                            trending destinations.
                        </p>
                        <a href="" class="site-button white" aria-label="View Promotion Tours"
                            style="display: inline-block; padding: 12px 30px; background: white; color: #333; font-weight: 600; border-radius: 25px; text-decoration: none; transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);"
                            onmouseover="this.style.background='#28a745'; this.style.color='white'; this.style.transform='translateY(-3px)';"
                            onmouseout="this.style.background='white'; this.style.color='#333'; this.style.transform='translateY(0)';">See
                            Promotion Tours</a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6"></div>
            </div>
        </div>
    </section>

     --}}
    <!-- End-offer-section -->




    <!-- Hover CSS -->
    <style>
        .package-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 0.5rem;
            overflow: hidden;
            /* Added to contain scaled image */
        }

        .package-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .package-img {
            transition: transform 0.4s ease;
            width: 100%;
            /* Ensure proper sizing */
            height: auto;
            /* Maintain aspect ratio */
        }

        .package-card:hover .package-img {
            transform: scale(1.05);
        }

        .offer-box {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(6px);
        }

        /* Button Styles */
        .btn-white {
            background-color: #fff;
            color: #000;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .btn-white:hover {
            background-color: green !important;
            color: #fff !important;
            border-color: green !important;
        }

        /* Reduced spacing */
        .row.g-3 {
            --bs-gutter-x: 1rem;
            --bs-gutter-y: 1rem;
        }

        .row.g-3>[class*="col-"] {
            padding-right: calc(var(--bs-gutter-x) * 0.5);
            padding-left: calc(var(--bs-gutter-x) * 0.5);
            margin-top: var(--bs-gutter-y);
        }
    </style>
@endsection
