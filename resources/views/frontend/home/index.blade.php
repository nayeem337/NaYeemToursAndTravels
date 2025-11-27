@extends('frontend.main')


@section('title')
    Home
@endsection

@section('content')
    <!-- Start-Main-Section -->

    {{--     
    <main class="hero-slide-three ">
        <div class="item">
            <img src="{{ asset('/') }}Frontend/assets/images/img/slider1.jpg" alt="hero-1">
            <div class="hero-slider__content-wrapper">
                <div class="container">
                    <div class="row justify-content-lg-center">
                        <div class="col-lg-10 text-center">
                            <div class="hero-slider__content">
                                <h2 class="hero-slider__title">The Trip of Your Dream</h2>
                                <p class="hero-slider__text">Our travel agency is ready to offer you an exciting
                                    vacation that is designed
                                    to fit your own needs and wishes. Whether it’s an exotic cruise or a trip to your
                                    favorite resort,
                                    you will surely have the best experience.</p>
                                <a class="hero-slider__btn active mr-2" href="{{ route('about.us') }}"> Get Start</a>
                                <a class="hero-slider__btn" href="{{ route('contact.us') }}"> Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="item">
            <img src="{{ asset('/') }}Frontend/assets/images/img/slider2.jpg" alt="hero-1">
            <div class="hero-slider__content-wrapper">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7 col-md-12">
                            <div class="hero-slider__content">
                                <h2 class="hero-slider__title">Choose The Best Tour Package</h2>
                                <p class="hero-slider__text">Lorem ipsum dolor sit amet consectetur adipisicing elit
                                    sed
                                    do eiusm tempor incididunt ut labore et dolore.</p>
                                <a class="hero-slider__btn active mr-2" href="{{ route('about.us') }}"> Get Start</a>
                                <a class="hero-slider__btn" href="{{ route('contact.us') }}"> Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="item">
            <img src="{{ asset('/') }}Frontend/assets/images/img/slider3.jpg" alt="hero-1">
            <div class="hero-slider__content-wrapper">
                <div class="container">
                    <div class="row justify-content-lg-center">
                        <div class="col-lg-10 text-center">
                            <div class="hero-slider__content">
                                <h2 class="hero-slider__title">Planing Trip To Anywhere in The World?</h2>
                                <p class="hero-slider__text">Sed ipsum et eos clita elitr vero invidunt et sanctus. Et
                                    takimata ipsum consetetur dolores consetetur amet lorem magna. Justo eos eirmod diam
                                    et invidunt dolor amet rebum..</p>
                                <a class="hero-slider__btn active mr-2" href="{{ route('about.us') }}"> Contact Us</a>
                            </div>"> Get Start</a>
                            <a class="hero-slider__btn" href="{{ route('contact.us') }}"> Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <div class="item">
            <img src="{{ asset('/') }}Frontend/assets/images/img/slider4.jpg" alt="hero-1">
            <div class="hero-slider__content-wrapper">
                <div class="container">
                    <div class="row justify-content-lg-center">
                        <div class="col-lg-10 text-center">
                            <div class="hero-slider__content">
                                <h2 class="hero-slider__title">Travel To The Best Beautiful Place</h2>
                                <p class="hero-slider__text">Sed ipsum et eos clita elitr vero invidunt et sanctus. Et
                                    takimata ipsum consetetur dolores consetetur amet lorem magna. Justo eos eirmod diam
                                    et invidunt dolor amet rebum..</p>
                                <a class="hero-slider__btn active mr-2" href="{{ route('about.us') }}"> Get Start</a>
                                <a class="hero-slider__btn" href="{{ route('contact.us') }}"> Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main> --}}





    <main class="hero-slide-three">
        @foreach ($sliders as $slider)
            <div class="item">
                <img src="{{ asset($slider->image) }}" alt="{{ $slider->title }}">
                <div class="hero-slider__content-wrapper">
                    <div class="container">
                        <div class="row justify-content-lg-center">
                            <div class="col-lg-10 text-center">
                                <div class="hero-slider__content">
                                    <h2 class="hero-slider__title">{{ $slider->title }}</h2>
                                    <p class="hero-slider__text">{{ $slider->short_description }}</p>
                                    <a class="hero-slider__btn active mr-2" href="{{ route('book.now') }}">Get Start</a>
                                    <a class="hero-slider__btn" href="{{ route('contact.us') }}">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </main>


    <!-- End-Main-Section -->





    <!-- searching area -->
    <div class="search_area search_area_three">
        <div class="container">

            <!--Search Form-->
            <form class=" row search_area-inner">
                <div class="form-group icon_down">
                    <select class="selectpicker search-fields form-control">
                        <option value="0"> Select Tour</option>
                        <option value="1"> Russia</option>
                        <option value="2"> Japan</option>
                        <option value="3"> Red Fort</option>
                        <option value="4"> New York</option>
                        <option value="5"> Thailand</option>
                    </select>
                </div>

                <div class="form-group">
                    <input type="number" class="zt-control" placeholder="Adults" min="1" max="100">
                </div>
                <div class="form-group">
                    <input type="number" class="zt-control" placeholder="Childs" min="1" max="100">
                </div>
                <div class="form-group date input-datepicker">
                    <input type="text" class="form-control " id="datepicker" name="DateFron"
                        data-date-format="yyyy-mm-dd" placeholder="Check In" value="">
                    <span class="input-group-addon"><i class="far fa-calendar-alt"></i></span>
                </div>
                <div>
                    <button type="submit" class="btn-tour"> Search</button>
                </div>
            </form>
        </div>
    </div>
    <!-- End-searching-area-->




    <!-- START WHY CHOOSE US -->
    <section class="why_choose">
        <div class="container">
            <div class="row text-left align-items-center">

                <div class="col-md-12 pl-30">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="why-choose-img">
                                <img src="{{ asset('/') }}Frontend/assets/images/img/why-choose-us.jpg" alt="Big image">
                            </div>
                        </div>
                        <div class="col-md-6" data-aos="fade-up">
                            <div class="section-title text-left why_title">
                                <span>Why Choose Us?</span>
                                <h2>Every Time We Provide <br> best Service</h2>
                                <p>Ut et justo invidunt et sit takimata dolor accusam erat.
                                    Duo amet consetetur diam stet vero dolor no est accusam,
                                    aliquyam dolor vero sit sea. No et justo consetetur at lorem clita sit ea.
                                    Dolor sed clita dolor ea elitr sed elitr sea. At est ut lorem voluptua lorem elitr.
                                    Amet erat nonumy amet sed takimata clita, invidunt lorem ut no sit aliquyam justo.
                                </p>
                                <p>Tempor dolor vero dolor sadipscing eos erat dolor sanctus aliquyam et,
                                    et justo labore lorem kasd clita sed, sanctus sit consetetur no no ut erat dolor,
                                    nonumy sanctus labore takimata erat amet lorem magna nonumy justo.</p> <br><br>
                                <div class="about-content1"> <a href="index-4.html#" class="read-btn">Read More</a>
                                </div>
                            </div>
                        </div><!-- END COL -->
                    </div><!-- END ROW -->
                    <div class="row">
                        <div class="col-lg-3 col-xs-12">
                            <div class="single-choose mb-20">
                                <i class="icofont-man-in-glasses"></i>
                                <div class="choose-content">
                                    <h4>Best Travel Guide</h4>
                                    <p>Lorem Ipsum is simply dummy text of the printing typesetting</p>
                                </div>
                            </div>
                        </div><!-- END COL -->

                        <div class="col-lg-3 col-xs-12 pr-0">
                            <div class="single-choose mb-20">
                                <i class="icofont-world"></i>
                                <div class="choose-content">
                                    <h4>World Class Service</h4>
                                    <p>Lorem Ipsum is simply dummy text of the printing typesetting</p>
                                </div>
                            </div>
                        </div><!-- END COL -->

                        <div class="col-lg-3 col-xs-12">
                            <div class="single-choose">
                                <i class="icofont-ui-wifi"></i>
                                <div class="choose-content">
                                    <h4>Free Wifi</h4>
                                    <p>Lorem Ipsum is simply dummy text of the printing typesetting</p>
                                </div>
                            </div>
                        </div><!-- END COL -->

                        <div class="col-lg-3 col-xs-12 pr-0">
                            <div class="single-choose">
                                <i class="icofont-live-support"></i>
                                <div class="choose-content">
                                    <h4>24/7 Support</h4>
                                    <p>Lorem Ipsum is simply dummy text of the printing typesetting</p>
                                </div>
                            </div>
                        </div><!-- END COL -->
                    </div>
                </div><!-- END COL -->

            </div><!-- END ROW -->
        </div><!-- END CONTAINER -->
    </section>
    <!-- END WHY CHOOSE US -->



    <!-- Destinantion v1 -->
    <div class="destinantion-block destinantion-v1 border-bottom border-color-8">
        <div class="container space-bottom-1 space-top-lg-3">
            <div class="w-md-80 w-lg-50 text-center mx-md-auto mb-5 mt-4">
                <h2 class="section-title text-black font-size-30 font-weight-bold mb-0">Top Destination</h2><br>
            </div>
            <div class="row mb-1">


                <!-- Card Block -->
                <div class="col-md-6 mb-3 mb-md-4">
                    <div id="fh5co-destination-list"
                        class="animate-box min-height-350 bg-img-hero rounded-border p-5 gradient-overlay-half-bg-gradient transition-3d-hover shadow-hover-2 border-0 dropdown"
                        style="background-image: url({{ asset('/') }}Frontend/assets/images/img/s1.jpg);">
                        <li class="one-forth text-center"><a href="index-4.html#">
                                <div class="case-studies-summary">
                                    <h2 style="font-size: 25px; font-weight: 700;">United Kingdom</h2>
                                </div>
                            </a>
                        </li>
                    </div>
                </div>

                <!-- End Card Block -->



                <!-- Card Block -->
                <div class="col-md-6 mb-3 mb-md-4">
                    <div id="fh5co-destination-list"
                        class="animate-box min-height-350 bg-img-hero rounded-border p-5 gradient-overlay-half-bg-gradient transition-3d-hover shadow-hover-2 border-0 dropdown"
                        style="background-image: url({{ asset('/') }}Frontend/assets/images/img/s2.jpg);">

                        <li class="one-forth text-center"><a href="index-4.html#">
                                <div class="case-studies-summary">
                                    <h2 style="font-size: 25px; font-weight: 700;">Turkey</h2>
                                </div>
                            </a></li>



                    </div>
                </div>
                <!-- End Card Block -->

                <!-- Card Block -->
                <div class="col-md-6 col-xl-3 mb-3 mb-md-4">
                    <div id="fh5co-destination-list"
                        class="animate-box min-height-350 gradient-overlay-half-bg-gradient rounded-border p-5 bg-img-hero transition-3d-hover shadow-hover-2 border-0 dropdown"
                        style="background-image: url({{ asset('/') }}Frontend/assets/images/img/s3.jpg);">


                        <li class="one-forth text-center"><a href="index-4.html#">
                                <div class="case-studies-summary">
                                    <h2 style="font-size: 25px; font-weight: 700;">United States</h2>
                                </div>
                            </a></li>


                    </div>
                </div>
                <!-- End Card Block -->

                <!-- Card Block -->
                <div class="col-md-6 col-xl-3 mb-3 mb-md-4">
                    <div id="fh5co-destination-list"
                        class="animate-box min-height-350 gradient-overlay-half-bg-gradient rounded-border p-5 bg-img-hero transition-3d-hover shadow-hover-2 border-0 dropdown"
                        style="background-image: url({{ asset('/') }}Frontend/assets/images/img/s4.jpg);">

                        <li class="one-forth text-center"><a href="index-4.html#">
                                <div class="case-studies-summary">
                                    <h2 style="font-size: 25px; font-weight: 700;">Ukraine</h2>
                                </div>
                            </a></li>



                    </div>
                </div>
                <!-- End Card Block -->

                <!-- Card Block -->
                <div class="col-md-6 col-xl-3 mb-3 mb-md-4">
                    <div id="fh5co-destination-list"
                        class="animate-box min-height-350 gradient-overlay-half-bg-gradient rounded-border p-5 bg-img-hero transition-3d-hover shadow-hover-2 border-0 dropdown"
                        style="background-image: url({{ asset('/') }}Frontend/assets/images/img/s5.jpg);">
                        <li class="one-forth text-center"><a href="index-4.html#">
                                <div class="case-studies-summary">
                                    <h2 style="font-size: 25px; font-weight: 700;">France</h2>
                                </div>
                            </a></li>




                    </div>
                </div>
                <!-- End Card Block -->

                <!-- Card Block -->
                <div class="col-md-6 col-xl-3 mb-3 mb-md-4">
                    <div id="fh5co-destination-list"
                        class="animate-box min-height-350 gradient-overlay-half-bg-gradient rounded-border p-5 bg-img-hero transition-3d-hover shadow-hover-2 border-0 dropdown"
                        style="background-image: url({{ asset('/') }}Frontend/assets/images/img/s6.jpg);">
                        <li class="one-forth text-center"><a href="index-4.html#">
                                <div class="case-studies-summary">
                                    <h2 style="font-size: 25px; font-weight: 700;">India</h2>
                                </div>
                            </a></li>
                    </div>
                </div>
                <!-- End Card Block -->
            </div>
        </div>
    </div>
    <!-- End Destinantion v1 -->
    <!-- START COUNTER -->
    <section class="counterup-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12 aos-init aos-animate" data-aos="fade-up">
                    <div class="section-title text-center">
                        <span>Company Statistics</span>
                        <h2>We Expert our Goals & We Strive <br> To Provide Best</h2>
                    </div>
                </div>
            </div>

            <div class="row text-center">
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="single-counter">
                        <i class="icofont-users-alt-3"></i>
                        <div class="counter-content">
                            <h2 class="counter-num">22140</h2>
                            <p>Happy Customers <span></span></p>
                        </div>
                    </div>
                </div><!-- END COL -->

                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="single-counter">
                        <i class="fas fa-umbrella-beach"></i>
                        <div class="counter-content">
                            <h2 class="counter-num">540</h2>
                            <p>Destination <span></span></p>
                        </div>
                    </div>
                </div><!-- END COL -->

                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="single-counter">
                        <i class="fas fa-luggage-cart"></i>
                        <div class="counter-content">
                            <h2 class="counter-num">5660</h2>
                            <p>Tours <span></span></p>
                        </div>
                    </div>
                </div><!-- END COL -->

                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="single-counter">
                        <i class="icofont-live-support"></i>
                        <div class="counter-content">
                            <h2 class="counter-num">240</h2>
                            <p>Support Cases <span></span></p>
                        </div>
                    </div>
                </div><!-- END COL -->
            </div>
        </div><!-- END CONTAINER -->
    </section>
    <!-- END COUNTER -->

    <!-- Trending Tabs Start -->
    <div class="tabs-block tab-v1">
        <div class="container space-1">
            <div class="w-md-80 w-lg-50 text-center mx-md-auto my-3">
                <h2 class="section-title text-black font-size-30 font-weight-bold mb-0">Trending</h2>
            </div><br>

            <!-- End Nav Classic -->
            <div class="tab-content">
                <div class="tab-pane fade active show" id="pills-one-example-t1" role="tabpanel"
                    aria-labelledby="pills-one-example-t1-tab">
                    <div class="row">
                        <div class="col-md-6 col-lg-4 col-xl-3 mb-3 mb-md-4 pb-1">
                            <div class="card mb-1 transition-3d-hover shadow-hover-2 tab-card h-100">
                                <div class="position-relative mb-2">
                                    <a href="index-4.html" class="d-block gradient-overlay-half-bg-gradient-v5">
                                        <img class="card-img-top"
                                            src="{{ asset('/') }}Frontend/assets/images/img/f1.jpg" alt="img">
                                    </a>
                                    <div class="position-absolute top-0 left-0 pt-5 pl-3">
                                        <!--<span class="badge badge-pill bg-white text-primary px-4 py-2 font-size-14 font-weight-normal">Featured</span>
                                                                                                            <span class="badge badge-pill bg-white text-danger px-3 ml-3 py-2 font-size-14 font-weight-normal">%25</span>-->
                                    </div>
                                    <div class="position-absolute top-0 right-0 pt-5 pr-3">

                                    </div>
                                    <div class="position-absolute bottom-0 left-0 right-0">
                                        <div class="px-3 pb-2">
                                            <span class="text-white font-weight-normal font-size-14">Amazing Tours
                                            </span>
                                            <h2 class="h5 text-white mb-0 font-weight-bold"><small
                                                    class="mr-2">From</small>£350.00</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-4 py-2">
                                    <a href="index-4.html#" class="d-block">
                                        <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                            <i class="icon flaticon-pin-1 mr-2 font-size-15"></i> London, United
                                            Kingdom
                                        </div>
                                    </a>
                                    <a href="index-4.html#"
                                        class="card-title font-size-17 font-weight-bold mb-0 text-dark">Stonehenge,
                                        Windsor Castle, and Bath from London</a>
                                    <div class="my-2">
                                        <div class="d-inline-flex align-items-center font-size-17 text-lh-1 text-primary">
                                            <div class="green-lighter mr-2">
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                            </div>
                                            <span class="text-secondary font-size-14 mt-1">48 Reviews</span>
                                        </div>
                                    </div>
                                    <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                        <i class="icon flaticon-clock-circular-outline mr-2 font-size-14"></i> 3 hours
                                        45 minutes
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 col-xl-3 mb-3 mb-md-4 pb-1">
                            <div class="card mb-1 transition-3d-hover shadow-hover-2 tab-card h-100">
                                <div class="position-relative mb-2">
                                    <a href="index-4.html" class="d-block gradient-overlay-half-bg-gradient-v5">
                                        <img class="card-img-top"
                                            src="{{ asset('/') }}Frontend/assets/images/img/f2.jpg" alt="img">
                                    </a>
                                    <div class="position-absolute top-0 left-0 pt-5 pl-3">

                                    </div>
                                    <div class="position-absolute top-0 right-0 pt-5 pr-3">

                                    </div>
                                    <div class="position-absolute bottom-0 left-0 right-0">
                                        <div class="px-3 pb-2">
                                            <span class="text-white font-weight-normal font-size-14">Multi-day
                                                Tours</span>
                                            <h2 class="h5 text-white mb-0 font-weight-bold"><small
                                                    class="mr-2">From</small>£899.00</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-4 py-2">
                                    <a href="index-4.html#" class="d-block">
                                        <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                            <i class="icon flaticon-pin-1 mr-2 font-size-15"></i> Istanbul, Turkey
                                        </div>
                                    </a>
                                    <a href="index-4.html#"
                                        class="card-title text-dark font-size-17 font-weight-bold">Bosphorus Strait and
                                        Black Sea Half-Day Cruise from Istanbul</a>
                                    <div class="my-2">
                                        <div class="d-inline-flex align-items-center font-size-17 text-lh-1 text-primary">
                                            <div class="green-lighter mr-2">
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                            </div>
                                            <span class="text-secondary font-size-14 mt-1">48 Reviews</span>
                                        </div>
                                    </div>
                                    <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                        <i class="icon flaticon-clock-circular-outline mr-2 font-size-14"></i> 3 hours
                                        45 minutes
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 col-xl-3 mb-3 mb-md-4 pb-1">
                            <div class="card mb-1 transition-3d-hover shadow-hover-2 tab-card h-100">
                                <div class="position-relative mb-2">
                                    <a href="index-4.html" class="d-block gradient-overlay-half-bg-gradient-v5">
                                        <img class="card-img-top"
                                            src="{{ asset('/') }}Frontend/assets/images/img/f3.jpg" alt="img">
                                    </a>
                                    <div class="position-absolute top-0 right-0 pt-5 pr-3">

                                    </div>
                                    <div class="position-absolute bottom-0 left-0 right-0">
                                        <div class="px-3 pb-2">
                                            <span class="text-white font-weight-normal font-size-14">Attraction
                                                Tickets</span>
                                            <h2 class="h5 text-white mb-0 font-weight-bold"><small
                                                    class="mr-2">From</small>£590.00</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-4 py-2">
                                    <a href="index-4.html#" class="d-block">
                                        <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                            <i class="icon flaticon-pin-1 mr-2 font-size-15"></i> Istanbul, Turkey
                                        </div>
                                    </a>
                                    <a href="index-4.html#" class="card-title text-dark font-size-17 font-weight-bold">NYC
                                        One World
                                        Observatory Skip-the-Line Ticket</a>
                                    <div class="my-2">
                                        <div class="d-inline-flex align-items-center font-size-17 text-lh-1 text-primary">
                                            <div class="green-lighter mr-2">
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                            </div>
                                            <span class="text-secondary font-size-14 mt-1">48 Reviews</span>
                                        </div>
                                    </div>
                                    <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                        <i class="icon flaticon-clock-circular-outline mr-2 font-size-14"></i> 3 hours
                                        45 minutes
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 col-xl-3 mb-3 mb-md-4 pb-1">
                            <div class="card mb-1 transition-3d-hover shadow-hover-2 tab-card h-100">
                                <div class="position-relative mb-2">
                                    <a href="index-4.html" class="d-block gradient-overlay-half-bg-gradient-v5">
                                        <img class="card-img-top"
                                            src="{{ asset('/') }}Frontend/assets/images/img/f4.jpg" alt="img">
                                    </a>
                                    <div class="position-absolute top-0 right-0 pt-5 pr-3">

                                    </div>
                                    <div class="position-absolute bottom-0 left-0 right-0">
                                        <div class="px-3 pb-2">
                                            <span class="text-white font-weight-normal font-size-14">Culturals
                                                Tours</span>
                                            <h2 class="h5 text-white mb-0 font-weight-bold"><small
                                                    class="mr-2">From</small>£550.00</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-4 py-2">
                                    <a href="index-4.html#" class="d-block">
                                        <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                            <i class="icon flaticon-pin-1 mr-2 font-size-15"></i> Istanbul, Turkey
                                        </div>
                                    </a>
                                    <a href="index-4.html#"
                                        class="card-title text-dark font-size-17 font-weight-bold">Small-Group Blue
                                        Mountains Day Trip from Sydney with River Cruise</a>
                                    <div class="my-2">
                                        <div class="d-inline-flex align-items-center font-size-17 text-lh-1 text-primary">
                                            <div class="green-lighter mr-2">
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                            </div>
                                            <span class="text-secondary font-size-14 mt-1">48 Reviews</span>
                                        </div>
                                    </div>
                                    <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                        <i class="icon flaticon-clock-circular-outline mr-2 font-size-14"></i> 3 hours
                                        45 minutes
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 col-xl-3 mb-3 mb-md-4 pb-1">
                            <div class="card mb-1 transition-3d-hover shadow-hover-2 tab-card h-100">
                                <div class="position-relative mb-2">
                                    <a href="index-4.html" class="d-block gradient-overlay-half-bg-gradient-v5">
                                        <img class="card-img-top"
                                            src="{{ asset('/') }}Frontend/assets/images/img/f5.jpg" alt="img">
                                    </a>
                                    <div class="position-absolute top-0 left-0 pt-5 pl-3">

                                    </div>
                                    <div class="position-absolute top-0 right-0 pt-5 pr-3">

                                    </div>
                                    <div class="position-absolute bottom-0 left-0 right-0">
                                        <div class="px-3 pb-2">
                                            <span class="text-white font-weight-normal font-size-14">Amazing Tours
                                            </span>
                                            <h2 class="h5 text-white mb-0 font-weight-bold"><small
                                                    class="mr-2">From</small>£350.00</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-4 py-2">
                                    <a href="index-4.html#" class="d-block">
                                        <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                            <i class="icon flaticon-pin-1 mr-2 font-size-15"></i> Istanbul, Turkey
                                        </div>
                                    </a>
                                    <a href="index-4.html#"
                                        class="card-title text-dark font-size-17 font-weight-bold">Windsor Castle,
                                        Stonehenge, and Oxford Day Trip from London</a>
                                    <div class="my-2">
                                        <div class="d-inline-flex align-items-center font-size-17 text-lh-1 text-primary">
                                            <div class="green-lighter mr-2">
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                            </div>
                                            <span class="text-secondary font-size-14 mt-1">48 Reviews</span>
                                        </div>
                                    </div>
                                    <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                        <i class="icon flaticon-clock-circular-outline mr-2 font-size-14"></i> 3 hours
                                        45 minutes
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 col-xl-3 mb-3 mb-md-4 pb-1">
                            <div class="card mb-1 transition-3d-hover shadow-hover-2 tab-card h-100">
                                <div class="position-relative mb-2">
                                    <a href="index-4.html" class="d-block gradient-overlay-half-bg-gradient-v5">
                                        <img class="card-img-top"
                                            src="{{ asset('/') }}Frontend/assets/images/img/f6.jpg" alt="img">
                                    </a>
                                    <div class="position-absolute top-0 left-0 pt-5 pl-3">

                                    </div>
                                    <div class="position-absolute top-0 right-0 pt-5 pr-3">

                                    </div>
                                    <div class="position-absolute bottom-0 left-0 right-0">
                                        <div class="px-3 pb-2">
                                            <span class="text-white font-weight-normal font-size-14">Multi-day
                                                Tours</span>
                                            <h2 class="h5 text-white mb-0 font-weight-bold"><small
                                                    class="mr-2">From</small>£899.00</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-4 py-2">
                                    <a href="index-4.html#" class="d-block">
                                        <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                            <i class="icon flaticon-pin-1 mr-2 font-size-15"></i> Istanbul, Turkey
                                        </div>
                                    </a>
                                    <a href="index-4.html#"
                                        class="card-title text-dark font-size-17 font-weight-bold">Snaefellsnes
                                        Peninsula Classic Day Tour from Reykjavik</a>
                                    <div class="my-2">
                                        <div class="d-inline-flex align-items-center font-size-17 text-lh-1 text-primary">
                                            <div class="green-lighter mr-2">
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                            </div>
                                            <span class="text-secondary font-size-14 mt-1">48 Reviews</span>
                                        </div>
                                    </div>
                                    <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                        <i class="icon flaticon-clock-circular-outline mr-2 font-size-14"></i> 3 hours
                                        45 minutes
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 col-xl-3 mb-3 mb-md-4 pb-1">
                            <div class="card mb-1 transition-3d-hover shadow-hover-2 tab-card h-100">
                                <div class="position-relative mb-2">
                                    <a href="index-4.html" class="d-block gradient-overlay-half-bg-gradient-v5">
                                        <img class="card-img-top"
                                            src="{{ asset('/') }}Frontend/assets/images/img/f7.jpg" alt="img">
                                    </a>
                                    <div class="position-absolute top-0 right-0 pt-5 pr-3">

                                    </div>
                                    <div class="position-absolute bottom-0 left-0 right-0">
                                        <div class="px-3 pb-2">
                                            <span class="text-white font-weight-normal font-size-14">Attraction
                                                Tickets</span>
                                            <h2 class="h5 text-white mb-0 font-weight-bold"><small
                                                    class="mr-2">From</small>£899.00</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-4 py-2">
                                    <a href="index-4.html#" class="d-block">
                                        <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                            <i class="icon flaticon-pin-1 mr-2 font-size-15"></i> Istanbul, Turkey
                                        </div>
                                    </a>
                                    <a href="index-4.html#"
                                        class="card-title text-dark font-size-17 font-weight-bold">Snaefellsnes
                                        Peninsula Classic Day Tour from Reykjavik</a>
                                    <div class="my-2">
                                        <div class="d-inline-flex align-items-center font-size-17 text-lh-1 text-primary">
                                            <div class="green-lighter mr-2">
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                            </div>
                                            <span class="text-secondary font-size-14 mt-1">48 Reviews</span>
                                        </div>
                                    </div>
                                    <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                        <i class="icon flaticon-clock-circular-outline mr-2 font-size-14"></i> 3 hours
                                        45 minutes
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 col-xl-3 mb-3 mb-md-4 pb-1">
                            <div class="card mb-1 transition-3d-hover shadow-hover-2 tab-card h-100">
                                <div class="position-relative mb-2">
                                    <a href="index-4.html" class="d-block gradient-overlay-half-bg-gradient-v5">
                                        <img class="card-img-top"
                                            src="{{ asset('/') }}Frontend/assets/images/img/f8.jpg" alt="img">
                                    </a>
                                    <div class="position-absolute top-0 right-0 pt-5 pr-3">

                                    </div>
                                    <div class="position-absolute bottom-0 left-0 right-0">
                                        <div class="px-3 pb-2">
                                            <span class="text-white font-weight-normal font-size-14">Culturals
                                                Tours</span>
                                            <h2 class="h5 text-white mb-0 font-weight-bold"><small
                                                    class="mr-2">From</small>£550.00</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-4 py-2">
                                    <a href="index-4.html#" class="d-block">
                                        <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                            <i class="icon flaticon-pin-1 mr-2 font-size-15"></i> Istanbul, Turkey
                                        </div>
                                    </a>
                                    <a href="index-4.html#"
                                        class="card-title text-dark font-size-17 font-weight-bold">Windsor Castle,
                                        Stonehenge, and Oxford Day Trip from London</a>
                                    <div class="my-2">
                                        <div class="d-inline-flex align-items-center font-size-17 text-lh-1 text-primary">
                                            <div class="green-lighter mr-2">
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                                <small class="fas fa-star"></small>
                                            </div>
                                            <span class="text-secondary font-size-14 mt-1">48 Reviews</span>
                                        </div>
                                    </div>
                                    <div class="mb-1 d-flex align-items-center font-size-14 text-gray-1">
                                        <i class="icon flaticon-clock-circular-outline mr-2 font-size-14"></i> 3 hours
                                        45 minutes
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Tabs v1 -->


    <!-- service-section -->
    <section class="service-one ws-section-spacing bg-grays">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="center-title3">
                        <h2 class="title3">Why Choose Us</h2>
                        <h4 class="sub-title3">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua minim veniam.</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="servicebox-one service-type-two">
                        <div class="service-box-icon"><i class="fas fa-route"></i></div>
                        <h3 class="service-box-title">Best Travel Agent</h3>
                        <p class="service-box-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                            eiusmod tempor incididunt ut labore et dolore .</p>
                        <a class="btn" href="index-4.html#">See more</a>
                    </div>
                </div>
                <!-- item -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="servicebox-one service-type-two">
                        <div class="service-box-icon"><i class="fab fa-avianex"></i></div>
                        <h3 class="service-box-title">Best Price </h3>
                        <p class="service-box-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                            eiusmod tempor incididunt ut labore et dolore .</p>
                        <a class="btn" href="index-4.html#">See more</a>
                    </div>
                </div>
                <!-- item -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="servicebox-one service-type-two">
                        <div class="service-box-icon"><i class="fas fa-bullhorn"></i></div>
                        <h3 class="service-box-title">Trust & Safety</h3>
                        <p class="service-box-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                            eiusmod tempor incididunt ut labore et dolore .</p>
                        <a class="btn" href="index-4.html#">See more</a>
                    </div>
                </div>
                <!-- item -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="servicebox-one service-type-two">
                        <div class="service-box-icon"><i class="fa fa-home"></i></div>
                        <h3 class="service-box-title">Amazing Tour</h3>
                        <p class="service-box-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                            eiusmod tempor incididunt ut labore et dolore .</p>
                        <a class="btn" href="index-4.html#">See more</a>
                    </div>
                </div>
                <!-- item -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="servicebox-one service-type-two">
                        <div class="service-box-icon"><i class="fas fa-ticket-alt"></i></div>
                        <h3 class="service-box-title">Ticket Booking</h3>
                        <p class="service-box-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                            eiusmod tempor incididunt ut labore et dolore .</p>
                        <a class="btn" href="index-4.html#">See more</a>
                    </div>
                </div>
                <!-- item -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="servicebox-one service-type-two">
                        <div class="service-box-icon"><i class="fa fa-bed"></i></div>
                        <h3 class="service-box-title">Hotel Booking</h3>
                        <p class="service-box-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                            eiusmod tempor incididunt ut labore et dolore .</p>
                        <a class="btn" href="index-4.html#">See more</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End-service-section -->

    <!-- START TESTIMONIAL -->
    <section class="testimonial"
        style="background-image: url({{ asset('/') }}Frontend/assets/images/img/client.jpg); background-size: cover; background-attachment: fixed; position: relative;">
        <div class="overlay section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-12" data-aos="fade-up">
                        <div class="section-title text-center white-title">
                            <span>Testimonials</span>
                            <h2>What Travellers Say Tour Reviews</h2>
                        </div>
                    </div><!-- END COL -->
                </div><!-- END ROW -->

                <div class="row">
                    <div class="col-md-8 d-block mx-auto text-center">
                        <div id="testimonial-slider" class="owl-carousel">

                            <div class="single-testimonial">
                                <div class="testimonial-content">
                                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Praesent bibendum dolor eros
                                    imperdiet amet hendrerit Lorem ipsum dolor sit amet consectetur adipiscing elit.
                                </div>

                                <div class="testimonial-bottom">
                                    <img src="{{ asset('/') }}Frontend/assets/images/img/testi-1.jpg" width="50"
                                        alt="review image">
                                    <h3 class="title">Williamson</h3>
                                    <div class="test-rating">
                                        <ul class="list-inline">
                                            <li class="list-inline-item">
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!-- END single Testimonials -->

                            <div class="single-testimonial">
                                <div class="testimonial-content">
                                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Praesent bibendum dolor eros
                                    imperdiet amet hendrerit Lorem ipsum dolor sit amet consectetur adipiscing elit.
                                </div>

                                <div class="testimonial-bottom">
                                    <img src="{{ asset('/') }}Frontend/assets/images/img/testi-2.jpg" width="50"
                                        alt="review image">
                                    <h3 class="title">Williamson</h3>
                                    <div class="test-rating">
                                        <ul class="list-inline">
                                            <li class="list-inline-item">
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!-- END single Testimonials -->

                            <div class="single-testimonial">
                                <div class="testimonial-content">
                                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Praesent bibendum dolor eros
                                    imperdiet amet hendrerit Lorem ipsum dolor sit amet consectetur adipiscing elit.
                                </div>

                                <div class="testimonial-bottom">
                                    <img src="{{ asset('/') }}Frontend/assets/images/img/testi-3.jpg" width="50"
                                        alt="review image">
                                    <h3 class="title">Williamson</h3>
                                    <div class="test-rating">
                                        <ul class="list-inline">
                                            <li class="list-inline-item">
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!-- END single Testimonials -->

                            <div class="single-testimonial">
                                <div class="testimonial-content">
                                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Praesent bibendum dolor eros
                                    imperdiet amet hendrerit Lorem ipsum dolor sit amet consectetur adipiscing elit.
                                </div>

                                <div class="testimonial-bottom">
                                    <img src="{{ asset('/') }}Frontend/assets/images/img/testi-4.jpg" width="50"
                                        alt="review image">
                                    <h3 class="title">Williamson</h3>
                                    <div class="test-rating">
                                        <ul class="list-inline">
                                            <li class="list-inline-item">
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                                <i class="icofont-star"></i>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- END single Testimonials -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END TESTIMONIAL -->
    <!--top place start-->
    <section class="top_place section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="section_tittle text-center">
                        <h2>Top Places to visit</h2>
                        <p>Waters make fish every without firmament saw had. Morning air subdue. Our. Air very one.
                            Whales grass is fish whales winged.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="single_place">
                        <img src="{{ asset('/') }}Frontend/assets/images/img/g1.jpg" alt="">
                        <div class="hover_Text d-flex align-items-end justify-content-between">
                            <div class="hover_text_iner">
                                <a href="index-4.html#" class="place_btn">Places to visit</a>
                                <h3>South Island, New Zealand.</h3>
                                <p>Discover Depth of Beach</p>
                                <div class="place_review">
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <span>(210 review)</span>
                                </div>
                            </div>
                            <div class="details_icon text-right">
                                <i class="icofont-share-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_place">
                        <img src="{{ asset('/') }}Frontend/assets/images/img/g2.jpg" alt="">
                        <div class="hover_Text d-flex align-items-end justify-content-between">
                            <div class="hover_text_iner">
                                <a href="index-4.html#" class="place_btn">Places to visit</a>
                                <h3>Moscow Red City </h3>
                                <p>Moscow Red City Land</p>
                                <div class="place_review">
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <span>(210 review)</span>
                                </div>
                            </div>
                            <div class="details_icon text-right">
                                <i class="icofont-share-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_place">
                        <img src="{{ asset('/') }}Frontend/assets/images/img/g3.jpg" alt="">
                        <div class="hover_Text d-flex align-items-end justify-content-between">
                            <div class="hover_text_iner">
                                <a href="index-4.html#" class="place_btn">Places to visit</a>
                                <h3>Saintmartine Italy Tours</h3>
                                <p>Magic of Italy Tours</p>
                                <div class="place_review">
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <span>(210 review)</span>
                                </div>
                            </div>
                            <div class="details_icon text-right">
                                <i class="icofont-share-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="single_place">
                        <img src="{{ asset('/') }}Frontend/assets/images/img/g4.jpg" alt="">
                        <div class="hover_Text d-flex align-items-end justify-content-between">
                            <div class="hover_text_iner">
                                <a href="index-4.html#" class="place_btn">Places to visit</a>
                                <h3>Glacier National Park</h3>
                                <p>The Dark Forest Adventure</p>
                                <div class="place_review">
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <a href="index-4.html#"><i class="fas fa-star"></i></a>
                                    <span>(210 review)</span>
                                </div>
                            </div>
                            <div class="details_icon text-right">
                                <i class="icofont-share-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--top place end-->
    <!-- START BLOG -->
    <section id="blog" class="blog_section">
        <div class="container">
            <div class="row">
                <div class="col-md-12" data-aos="fade-up">
                    <div class="section-title text-center">
                        <span>Latest Blog Posts</span>
                        <h2>Our Latest Article <br> For Travellers</h2>
                    </div>
                </div><!-- END COL -->
            </div><!-- END ROW -->

            <div class="row" data-aos="fade-up">
                <div class="col-lg-4 col-md-6">
                    <div class="single_blog">
                        <div class="blog_image">
                            <img class="blog-photo" alt="Blog Photo"
                                src="{{ asset('/') }}Frontend/assets/images/img/blog1.jpg">
                        </div>

                        <div class="blog-text">
                            <div class="post-meta">
                                <span class="float-left">
                                    <i class="icofont-clock-time"></i> 15 May 2020
                                </span>

                                <span class="float-right">
                                    <i class="icofont-comment"></i> <a href="index-4.html#" class="comments-link">0
                                        Comments</a>
                                </span>
                            </div>

                            <h4><a href="index-4.html#">Gray and Black Camera </a></h4>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur et quam sollicitudin
                                mi tincidunt faucibus
                            </p>
                            <a href="index-4.html#" class="post-btn">View Details <i
                                    class="icofont-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div><!--- END COL -->

                <div class="col-lg-4 col-md-6">
                    <div class="single_blog">
                        <div class="blog_image">
                            <img class="blog-photo" alt="Blog Photo"
                                src="{{ asset('/') }}Frontend/assets/images/img/blog2.jpg">
                        </div>

                        <div class="blog-text">
                            <div class="post-meta">
                                <span class="float-left">
                                    <i class="icofont-clock-time"></i> 15 May 2020
                                </span>

                                <span class="float-right">
                                    <i class="icofont-comment"></i> <a href="index-4.html#" class="comments-link">0
                                        Comments</a>
                                </span>
                            </div>

                            <h4><a href="index-4.html#">Golden Gate Bridge</a></h4>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur et quam sollicitudin
                                mi tincidunt faucibus
                            </p>
                            <a href="index-4.html#" class="post-btn">View Details <i
                                    class="icofont-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div><!--- END COL -->

                <div class="col-lg-4 col-md-6">
                    <div class="single_blog">
                        <div class="blog_image">
                            <img class="blog-photo" alt="Blog Photo"
                                src="{{ asset('/') }}Frontend/assets/images/img/blog3.jpg">
                        </div>

                        <div class="blog-text">
                            <div class="post-meta">
                                <span class="float-left">
                                    <i class="icofont-clock-time"></i> 15 May 2020
                                </span>

                                <span class="float-right">
                                    <i class="icofont-comment"></i> <a href="index-4.html#" class="comments-link">0
                                        Comments</a>
                                </span>
                            </div>

                            <h4><a href="index-4.html#">Brown Pendant Lamp</a></h4>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur et quam sollicitudin
                                mi tincidunt faucibus
                            </p>
                            <a href="index-4.html#" class="post-btn">View Details <i
                                    class="icofont-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div><!--- END COL -->

            </div><!--- END ROW -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END BLOG -->

    <!-- Start-Contact-Section -->
    <section class="contact1 contact-two-page">
        <div class="container">
            <div class="row mt-5">
                <div class="col-lg-7 col-md-12">
                    <div class="img-wapper">
                        <img src="{{ asset('/') }}Frontend/assets/images/img/contact.jpg" alt="about">
                    </div>
                </div>
                <div class="col-lg-5 col-md-12">
                    <h3 class="title-left">General Enquiry</h3>
                    <form class="contact-form">
                        <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="uname" placeholder="Name"
                                        name="Name" required="">
                                </div>

                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="password" class="form-control" id="pwd" placeholder="Email"
                                        name="Email" required="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="uname" placeholder="Subject"
                                        name="Name" required="">
                                </div>

                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="password" class="form-control" id="pwd" placeholder="Phone"
                                        name="Email" required="">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <textarea class="form-control" rows="5" id="comment" placeholder="Your Comment"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn-1">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- End-Contact-Section -->
    <!-- Partner-section -->
    <section class="same-section-spacing bg-gray3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="center-title ">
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
                                <img src="{{ asset('/') }}Frontend/assets/images/img/client1.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/img/client2.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/img/client3.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/img/client4.png" alt="">
                            </div>
                        </div>
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/img/client1.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/img/client2.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/img/client3.png" alt="">
                            </div>
                        </div>
                        <!-- item -->
                        <div class="item">
                            <div class="img-wapper">
                                <img src="{{ asset('/') }}Frontend/assets/images/img/client4.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End-Partner-section -->
@endsection
