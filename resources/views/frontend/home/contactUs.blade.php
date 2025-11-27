@extends('frontend.main')


@section('title')
    Contuct Us
@endsection



@section('content')
    <!--Start Banner-area -->
    <section class="same-section-spacing bg-banner"
        style="background-image: url('{{ asset('Frontend/assets/images/banner.jpg') }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-box" style="padding: 20px;">
                        <h2 style="color: white;">Contact</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: white;"
                                        aria-label="Home">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page" style="color: white;">Contact Page
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!--End Banner-area -->


    <section class="same-section-spacing contact-two-page">
        <div class="container">
            <div class="row mt-5">
                <div class="col-lg-5 col-md-12">
                    <div class="contact-info-two">
                        <h3 class="title-left">Contact Info</h3>

                        <ul>
                            <li>
                                <h3 style="color: black;">Address:</h3>
                                <h6 style="color: black;">{{ $companySetting->address }}</h6>
                            </li>


                            <li>
                                <h3 style="color: black;">Website:</h3>
                                <h6 style="color: black;">{{ $companySetting->website_link }}</h6>
                            </li>


                            <li>
                                <h3 style="color: black;">Mobile:</h3>
                                <h6 style="color: black;">{{ $companySetting->phone_number }}</h6>
                            </li>
                            <li>
                                <h3 style="color: black;">Email:</h3>
                                <h6 style="color: black;">{{ $companySetting->email }}</h6>
                            </li>
                        </ul>

                    </div>
                </div>



                <div class="col-lg-7 col-md-12">
                    <h3 class="title-left">Contact Form</h3>


                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif


                    <form class="contact-form" action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="name" placeholder="Name"
                                        name="name" required="">
                                </div>

                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="email" class="form-control" id="pwd" placeholder="Email"
                                        name="email" required="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="subject" placeholder="Subject"
                                        name="subject" required="">
                                </div>

                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <input type="tel" class="form-control" id="phone" placeholder="Phone"
                                        name="phone" required="">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <textarea class="form-control" rows="5" id="comment" name="comment" placeholder="Your Comment"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn-1">Submit</button>

                    </form>

                </div>


            </div>
        </div>
    </section>





    {{-- <div class="map" id="map" title="name">

    </div> --}}

    <!-- Back to top button -->
    {{-- <a id="btn-to-top" class="show"></a> --}}



    <div class="map" id="map" title="Map" style="height:400px; width:100%;">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d423286.27406756604!2d-118.69192012356635!3d34.0207304961361!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2c0b90b0f2b77%3A0x8d5b3bfb1f6da6f6!2sLos%20Angeles%2C%20CA!5e0!3m2!1sen!2sus!4v1631610954321!5m2!1sen!2sus"
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>
@endsection
