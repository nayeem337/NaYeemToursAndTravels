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
                                <li class="breadcrumb-item active" aria-current="page" style="color: white;">About Us</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End-banner-area -->



    <!-- about-area -->

    {{-- <section class="ws-section-spacing about-three">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="img-wapper">
                        <img src="{{ asset('/') }}Frontend/assets/images/abt.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <h2>We make the best for all our customers.</h2>
                        <p>Ut et justo invidunt et sit takimata dolor accusam erat. Duo amet consetetur diam stet vero
                            dolor no est accusam, aliquyam dolor vero sit sea. No et justo consetetur at lorem clita sit
                            ea. Dolor sed clita dolor ea elitr sed elitr
                            sea. At est ut lorem voluptua lorem elitr.Amet erat nonumy amet sed takimata clita, invidunt
                            lorem ut no sit aliquyam justo.</p>
                        <p>Tempor dolor vero dolor sadipscing eos erat dolor sanctus aliquyam et, et justo labore lorem
                            kasd clita sed, sanctus sit consetetur no no ut erat dolor, nonumy sanctus labore takimata
                            erat amet lorem magna nonumy justo. </p>
                        <ul class="about-listing">
                            <li><i class="fas fa-check"></i> Lorem dolor eirmod dolor dolores labore amet voluptua
                                justo.
                            </li>
                            <li><i class="fas fa-check"></i> Sadipscing stet et magna dolore sea. Amet est dolores
                                gubergren.
                            </li>
                            <li><i class="fas fa-check"></i> Justo magna ut gubergren tempor et duo, tempor accusam
                                gubergren.
                            </li>
                        </ul>
                        <a href="about.html#" class="read-btn"
                            style="transition: background-color 0.3s ease, color 0.3s ease;"
                            onmouseover="this.style.backgroundColor='#28a745'; this.style.color='white';"
                            onmouseout="this.style.backgroundColor=''; this.style.color='';">Read More</a>
                    </div>
                </div>
            </div>



            <div class="row mt-5">

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="servicebox-one" style="transition: box-shadow 0.3s ease;"
                        onmouseover="this.style.boxShadow='0 8px 16px rgba(0, 0, 0, 0.2)';"
                        onmouseout="this.style.boxShadow='none';">
                        <div class="service-box-icon" style="color: #28a745;"><i class="fas fa-route"></i></div>
                        <h3 class="service-box-title">Best Travel Agent</h3>
                        <p class="service-box-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                            eiusmod tempor incididunt ut labore et dolore.</p>
                        <a class="btn" href="about.html#" style="transition: color 0.3s ease;"
                            onmouseover="this.style.color='#28a745';" onmouseout="this.style.color='';">See more</a>
                    </div>
                </div>

                <!-- item -->

            </div>
        </div>
    </section> --}}

    <!-- End-about-area -->




    <!--Dynamic about-area -->
    <section class="ws-section-spacing about-three">
        <div class="container">
            <div class="row">
                <!-- Image -->
                <div class="col-lg-6">
                    <div class="img-wapper">
                        @if ($about && $about->image)
                            <img src="{{ asset($about->image) }}" alt="{{ $about->title }}">
                        @else
                            <img src="{{ asset('Frontend/assets/images/abt.jpg') }}" alt="About Image">
                        @endif
                    </div>
                </div>

                <!-- Content -->
                <div class="col-lg-6">
                    <div class="about-content">
                        <h2>{{ $about->title ?? 'We make the best for all our customers.' }}</h2>
                        {{-- <p>{!! $about->description ?? 'Default description here...' !!}</p> --}}

                        <p>{!! Str::limit($about->description ?? 'Default description here...', 300) !!}</p>


                        @if ($about && $about->service_title && $about->service_description)
                            <ul class="about-listing">
                                <li><i class="fas fa-check"></i> {{ $about->service_title }}</li>
                                {{-- <li><i class="fas fa-check"></i> {!! Str::limit($about->service_description, 150) !!}</li> --}}
                            </ul>
                        @endif

                        {{-- <a href="" class="read-btn" style="transition: background-color 0.3s ease, color 0.3s ease;"
                            onmouseover="this.style.backgroundColor='#28a745'; this.style.color='white';"
                            onmouseout="this.style.backgroundColor=''; this.style.color='';">
                            Read More
                        </a> --}}


                        {{-- using slug Read More button --}}


                        <a href="{{ route('about.us.detail', $about->slug) }}" class="read-btn"
                            style="transition: background-color 0.3s ease, color 0.3s ease;"
                            onmouseover="this.style.backgroundColor='#28a745'; this.style.color='white';"
                            onmouseout="this.style.backgroundColor=''; this.style.color='';">
                            Read More
                        </a>



                    </div>
                </div>
            </div>

            <div class="row mt-5">
                @if ($about && $about->service_title && $about->service_description)
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="servicebox-one" style="transition: box-shadow 0.3s ease;"
                            onmouseover="this.style.boxShadow='0 8px 16px rgba(0, 0, 0, 0.2)';"
                            onmouseout="this.style.boxShadow='none';">
                            <div class="service-box-icon" style="color: #28a745;">
                                <i class="fas fa-route"></i>
                            </div>
                            <h3 class="service-box-title">{{ $about->service_title }}</h3>
                            <p class="service-box-desc">{!! Str::limit($about->service_description, 120) !!}</p>

                            {{-- <a class="btn" href="" style="transition: color 0.3s ease;"
                                onmouseover="this.style.color='#28a745';" onmouseout="this.style.color='';">See more</a> --}}

                            <a class="btn" href="{{ route('about.us.service.detail', $about->slug) }}"
                                style="transition: color 0.3s ease;" onmouseover="this.style.color='#28a745';"
                                onmouseout="this.style.color='';">See more</a>

                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Dynamic End-about-area -->






    <!-- offer-section -->

    {{-- <section class="offer-area-one same-section-spacing"
        style="background-image: url('{{ asset('Frontend/assets/images/back-1.jpg') }}'); background-size: cover; background-position: center; position: relative;">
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
    </section> --}}

    <!-- End-offer-section -->




    <!-- service-section -->

    {{-- <section class="service-one ws-section-spacing">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="center-title">
                        <h2 class="title">Why Choose Us</h2>
                        <h4 class="sub-title">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua minim veniam.</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                    <img src="{{ asset('/') }}Frontend/assets/images/img-5/abt-2.PNG" alt="about-2"
                        class="img-fluid">
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
                            <div class="servicebox-one service-type-two card h-100"
                                style="border-radius: 10px; padding: 20px; transition: box-shadow 0.3s ease;"
                                onmouseover="this.style.boxShadow='0 8px 16px rgba(0, 0, 0, 0.2)';"
                                onmouseout="this.style.boxShadow='none';">
                                <div class="service-box-icon"
                                    style="color: #28a745; font-size: 2.5rem; margin-bottom: 15px;"><i
                                        class="fas fa-route"></i></div>
                                <h3 class="service-box-title" style="font-size: 1.25rem; font-weight: 600;">Best Travel
                                    Agent</h3>
                                <p class="service-box-desc" style="font-size: 0.9rem; line-height: 1.5;">Lorem ipsum dolor
                                    sit amet, consectetur adipiscing elit.</p>
                                <a class="btn" href="about.html#" style="transition: color 0.3s ease;"
                                    onmouseover="this.style.color='#28a745';" onmouseout="this.style.color='';">See
                                    more</a>
                            </div>
                        </div>
                        <!-- item -->
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
                            <div class="servicebox-one service-type-two card h-100"
                                style="border-radius: 10px; padding: 20px; transition: box-shadow 0.3s ease;"
                                onmouseover="this.style.boxShadow='0 8px 16px rgba(0, 0, 0, 0.2)';"
                                onmouseout="this.style.boxShadow='none';">
                                <div class="service-box-icon"
                                    style="color: #28a745; font-size: 2.5rem; margin-bottom: 15px;"><i
                                        class="fab fa-avianex"></i></div>
                                <h3 class="service-box-title" style="font-size: 1.25rem; font-weight: 600;">Best Price
                                </h3>
                                <p class="service-box-desc" style="font-size: 0.9rem; line-height: 1.5;">Lorem ipsum dolor
                                    sit amet, consectetur adipiscing elit.</p>
                                <a class="btn" href="about.html#" style="transition: color 0.3s ease;"
                                    onmouseover="this.style.color='#28a745';" onmouseout="this.style.color='';">See
                                    more</a>
                            </div>
                        </div>
                        <!-- item -->
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
                            <div class="servicebox-one service-type-two card h-100"
                                style="border-radius: 10px; padding: 20px; transition: box-shadow 0.3s ease;"
                                onmouseover="this.style.boxShadow='0 8px 16px rgba(0, 0, 0, 0.2)';"
                                onmouseout="this.style.boxShadow='none';">
                                <div class="service-box-icon"
                                    style="color: #28a745; font-size: 2.5rem; margin-bottom: 15px;"><i
                                        class="fas fa-bullhorn"></i></div>
                                <h3 class="service-box-title" style="font-size: 1.25rem; font-weight: 600;">Trust & Safety
                                </h3>
                                <p class="service-box-desc" style="font-size: 0.9rem; line-height: 1.5;">Lorem ipsum dolor
                                    sit amet, consectetur adipiscing elit.</p>
                                <a class="btn" href="about.html#" style="transition: color 0.3s ease;"
                                    onmouseover="this.style.color='#28a745';" onmouseout="this.style.color='';">See
                                    more</a>
                            </div>
                        </div>
                        <!-- item -->
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
                            <div class="servicebox-one service-type-two card h-100"
                                style="border-radius: 10px; padding: 20px; transition: box-shadow 0.3s ease;"
                                onmouseover="this.style.boxShadow='0 8px 16px rgba(0, 0, 0, 0.2)';"
                                onmouseout="this.style.boxShadow='none';">
                                <div class="service-box-icon"
                                    style="color: #28a745; font-size: 2.5rem; margin-bottom: 15px;"><i
                                        class="fa fa-home"></i></div>
                                <h3 class="service-box-title" style="font-size: 1.25rem; font-weight: 600;">Amazing Tour
                                </h3>
                                <p class="service-box-desc" style="font-size: 0.9rem; line-height: 1.5;">Lorem ipsum dolor
                                    sit amet, consectetur adipiscing elit.</p>
                                <a class="btn" href="about.html#" style="transition: color 0.3s ease;"
                                    onmouseover="this.style.color='#28a745';" onmouseout="this.style.color='';">See
                                    more</a>
                            </div>
                        </div>
                        <!-- item -->
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
                            <div class="servicebox-one service-type-two card h-100"
                                style="border-radius: 10px; padding: 20px; transition: box-shadow 0.3s ease;"
                                onmouseover="this.style.boxShadow='0 8px 16px rgba(0, 0, 0, 0.2)';"
                                onmouseout="this.style.boxShadow='none';">
                                <div class="service-box-icon"
                                    style="color: #28a745; font-size: 2.5rem; margin-bottom: 15px;"><i
                                        class="fas fa-ticket-alt"></i></div>
                                <h3 class="service-box-title" style="font-size: 1.25rem; font-weight: 600;">Ticket Booking
                                </h3>
                                <p class="service-box-desc" style="font-size: 0.9rem; line-height: 1.5;">Lorem ipsum dolor
                                    sit amet, consectetur adipiscing elit.</p>
                                <a class="btn" href="about.html#" style="transition: color 0.3s ease;"
                                    onmouseover="this.style.color='#28a745';" onmouseout="this.style.color='';">See
                                    more</a>
                            </div>
                        </div>
                        <!-- item -->
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-4">
                            <div class="servicebox-one service-type-two card h-100"
                                style="border-radius: 10px; padding: 20px; transition: box-shadow 0.3s ease;"
                                onmouseover="this.style.boxShadow='0 8px 16px rgba(0, 0, 0, 0.2)';"
                                onmouseout="this.style.boxShadow='none';">
                                <div class="service-box-icon"
                                    style="color: #28a745; font-size: 2.5rem; margin-bottom: 15px;"><i
                                        class="fa fa-bed"></i></div>
                                <h3 class="service-box-title" style="font-size: 1.25rem; font-weight: 600;">Hotel Booking
                                </h3>
                                <p class="service-box-desc" style="font-size: 0.9rem; line-height: 1.5;">Lorem ipsum dolor
                                    sit amet, consectetur adipiscing elit.</p>
                                <a class="btn" href="about.html#" style="transition: color 0.3s ease;"
                                    onmouseover="this.style.color='#28a745';" onmouseout="this.style.color='';">See
                                    more</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <!-- End-service-section -->





    <!-- Partner-section -->

    {{-- <section class="same-section-spacing bg-gray">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="center-title">
                        <h2 class="title">Our Partners</h2>
                        <h4 class="sub-title">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua minim veniam.</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="client-slide">
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/client1.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/client2.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/client3.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/client4.png" alt="">
                            </div>
                        </div>
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/client1.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/client2.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/client3.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/client4.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <!-- End-Partner-section -->
@endsection
