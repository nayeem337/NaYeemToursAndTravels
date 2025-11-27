@extends('frontend.main')

@section('title')
    Packages Details
@endsection

@section('content')
    <!-- Banner-area -->
    <section class="same-section-spacing bg-banner"
        style="background-image: url('{{ asset('Frontend/assets/images/banner.jpg') }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-box" style="padding: 20px;">
                        <h2 style="color: white;">Package Details</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: white;"
                                        aria-label="Home">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page" style="color: white;">Our Package
                                    Details
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End-banner-area -->



    <!-- Start-Package-Section -->
    {{-- <section class="ws-section-spacing bg-gray ">
        <div class="container">

            <div class="row masonry-item">
                <div class="col-lg-12 col-md-12 col-sm-12 masonry">
                    <div class="package-detail">
                        <div class="package-list-wrap ">
                            <img src="{{ asset('Frontend/assets/images/place.jpg') }}" class="img-fluid" alt="det-img">

                            <div class="package-list-content">
                                <p class="package-list-duration">3Days, 4 NIghts Start From <span class="rate">$350</span>
                                </p>
                                <h3 class="package-list-title">
                                    <a href="package-details.html#">Four Seasons America</a>
                                </h3>
                                <a class="package-list-button" href="package-details.html#">Book Now</a>
                            </div>
                            <span class="off-box">OFF 40%</span>
                        </div>
                        <div class="col-lg-12">
                            <div class="package-info">
                                <p>Sed et rebum et et est eirmod diam. Sanctus et takimata tempor eos, takimata duo kasd
                                    amet
                                    voluptua ipsum amet dolor dolor et. Lorem at takimata eos no et consetetur, amet et
                                    accusam
                                    est diam dolore stet ea invidunt. Eos et accusam no ut amet tempor ut labore.
                                    Dolores
                                    clita
                                    kasd gubergren ate ipsum amet sea ipsum. Justo dolores dolores est magna sit eos
                                    justo
                                    dolore, ipsum sadipscing rebum lorem elitr, et no eos aliquyam gubergren set at
                                    magna,
                                    ipsum at sadipscing at consetetur vero ipsum lorem dolores, et et justo ipsum amet
                                    rebum lorem ut sadipscing, magna eirmod sanctus.</p>
                                <p>Nonumy est ut voluptua kasd justo sit. Voluptua est consetetur et amet no ipsum
                                    takimata
                                    sit.
                                    Voluptua nonumy diam sit clita. Sea dolor amet sit ut voluptua takimata, labore kasd
                                    elitr
                                    sadipscing consetetur aliquyam dolore lorem amet ipsum, lorem aliquyam gubergren ea
                                    nonumy
                                    duo sit nonumy amet dolor. Ut amet ea ea dolores gubergren eirmod aliquyam. Ea ipsum
                                    diam no
                                    elitr accusam clita lorem diam at. </p>
                            </div>
                        </div>
                        <div class="row m-0">
                            <div class="col-lg-5">
                                <div class="hotel-diss">
                                    <h4>HOTELS TO STAY</h4>
                                    <h3>Loss Angeles California hotel</h3>
                                    <p>Travel quia tempore, ex delectus rerum option's sapiente, magnam ptate reiciendis
                                        eligendi cupiditate optimal.</p>
                                    <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star-half-empty"></span>
                                        <span class="fa  fa-star-o"></span>
                                        <span>(3 Ratings)</span>
                                    </div>
                                    <a class="map-viw" href="package-details.html#"><i class="fa fa-map-marker"></i> View on
                                        Map</a>
                                    <a href="booking.html" class="h-book">Booking Now</a>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 ">
                                        <div class="hotel-pics-one">
                                            <img src="{{ asset('/') }}Frontend/assets/images/hot-1.jpg" alt="pack-1">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="{{ asset('/') }}Frontend/assets/hotel-pics-two">
                                            <img src="{{ asset('/') }}Frontend/assets/images/hot-2.jpg" alt="pack-1">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="other-packages">
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="title">Other Packages</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="package-list-wrap ">
                            <img src="{{ asset('/') }}Frontend/assets/images/pack-1.jpg" class="img-fluid"
                                alt="">
                            <div class="package-list-content">
                                <p class="package-list-duration">3Days, 4 NIghts Start From $350</p>
                                <h3 class="package-list-title">
                                    <a href="package-details.html#">Four Seasons America</a>
                                </h3>
                                <a class="package-list-button" href="package-details.html#">Book Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="package-list-wrap ">
                            <img src="{{ asset('/') }}Frontend/assets/images/pack-2.jpg" class="img-fluid"
                                alt="">
                            <div class="package-list-content">
                                <p class="package-list-duration">3Days, 4 NIghts Start From $450</p>
                                <h3 class="package-list-title">
                                    <a href="package-details.html#">Paris city Tour</a>
                                </h3>
                                <a class="package-list-button" href="package-details.html#">Book Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="package-list-wrap ">
                            <img src="{{ asset('/') }}Frontend/assets/images/pack-3.jpg" class="img-fluid"
                                alt="">
                            <div class="package-list-content">
                                <p class="package-list-duration">3Days, 4 NIghts Start From $550</p>
                                <h3 class="package-list-title">
                                    <a href="package-details.html#">Eternal City of Rome</a>
                                </h3>
                                <a class="package-list-button" href="package-details.html#">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section> --}}





    <!-- Start-Package-Section -->
    <section class="ws-section-spacing bg-gray ">
        <div class="container">

            <div class="row masonry-item">
                <div class="col-lg-12 col-md-12 col-sm-12 masonry">
                    <div class="package-detail">
                        <div class="package-list-wrap">
                            <!-- Dynamic Cover Image -->
                            <div class="cover-image-container">
                                <img src="{{ asset($package->cover_image) }}" class="img-fluid cover-img"
                                    alt="{{ $package->name }}">
                            </div>

                            <div class="package-list-content">
                                <p class="package-list-duration">
                                    {{ $package->duration }} Start From
                                    <span class="rate">{{ $package->price }}</span>
                                </p>
                                <h3 class="package-list-title">
                                    <a href="#">{{ $package->name }}</a>
                                </h3>

                                {{-- <a class="package-list-button" href="{{ route('book.now') }}">Book Now</a> --}}

                                <a class="package-list-button"
                                    href="{{ route('book.now', ['package_id' => $package->id]) }}">Book Now</a>

                            </div>

                            @if ($package->discount)
                                <span class="off-box"> OFF {{ $package->discount }}%</span>
                            @endif
                        </div>

                        <div class="col-lg-12">
                            <div class="package-info">
                                <p>{!! $package->long_description !!}</p>
                            </div>
                        </div>

                        <div class="row m-0">
                            <div class="col-lg-5">
                                <div class="hotel-diss">
                                    <h4>HOTELS TO STAY</h4>
                                    <h3>{{ $package->hotel_name }}</h3>
                                    <p>{{ $package->facilities }}</p>

                                    {{-- <div class="rating">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star-half-empty"></span>
                                        <span class="fa fa-star-o"></span>
                                        <span>(3 Ratings)</span>
                                    </div> --}}

                                    <a class="map-viw" href="#"><i class="fa fa-map-marker"></i> View on Map</a>
                                    <a href="{{ route('book.now', ['package_id' => $package->id]) }}"
                                        class="h-book">Booking Now</a>

                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="row">
                                    @if ($package->other_image_1)
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="hotel-pics-one hotel-image-container">
                                                <img src="{{ asset($package->other_image_1) }}" class="img-fluid hotel-img"
                                                    alt="Hotel 1">
                                            </div>
                                        </div>
                                    @endif
                                    @if ($package->other_image_2)
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="hotel-pics-two hotel-image-container">
                                                <img src="{{ asset($package->other_image_2) }}" class="img-fluid hotel-img"
                                                    alt="Hotel 2">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Packages -->
            <div class="other-packages">
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="title">Other Packages</h3>
                    </div>
                </div>
                <div class="row">
                    @foreach ($otherPackages as $other)
                        <div class="col-lg-4 col-md-6">
                            <div class="package-list-wrap">
                                <div class="cover-image-container">
                                    <img src="{{ asset($other->cover_image) }}" class="img-fluid cover-img"
                                        alt="{{ $other->name }}">
                                </div>
                                <div class="package-list-content">
                                    <p class="package-list-duration">{{ $other->duration }} Start From
                                        ${{ $other->price }}</p>
                                    <h3 class="package-list-title">
                                        <a href="{{ route('package.details', $other->slug) }}">{{ $other->name }}</a>
                                    </h3>
                                    <a class="package-list-button" href="">Book Now</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!-- End-Package-Section -->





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
        }

        .package-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .cover-image-container {
            width: 100%;
            height: 400px;
            /* Fixed height for main package cover */
            overflow: hidden;
            position: relative;
        }

        .cover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Ensures image covers container without distortion */
            object-position: center;
            transition: transform 0.4s ease;
        }

        .package-card:hover .cover-img {
            transform: scale(1.05);
        }

        .other-packages .cover-image-container {
            height: 250px;
            /* Smaller height for other packages */
        }

        .hotel-image-container {
            width: 100%;
            height: 200px;
            /* Fixed height for hotel images */
            overflow: hidden;
            position: relative;
        }

        .hotel-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Ensures image covers container without distortion */
            object-position: center;
            transition: transform 0.4s ease;
        }

        .hotel-image-container:hover .hotel-img {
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
