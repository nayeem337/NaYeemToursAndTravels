@extends('frontend.main')

@section('title')
    Terms And Conditions
@endsection

@section('content')
    <!-- Ensure Bootstrap and Font Awesome are included -->

    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> --}}


    <style>
        body {
            font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f4f7fa;
        }

        .banner-section {
            position: relative;
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('{{ asset('Frontend/assets/images/banner.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .banner-box {
            animation: slideIn 1.2s ease-out;
            transform: translateZ(0);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .terms-section {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .terms-content h3 {
            color: #2d3748;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-top: 1rem;
        }

        .terms-content p {
            color: #4b5563;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .terms-content ul {
            color: #4b5563;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            padding-left: 1.5rem;
        }

        .btn-primary {
            background-color: #28a745;
            border-color: #28a745;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #218838;
            border-color: #218838;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .cta-section {
            background-image: url('{{ asset('Frontend/assets/images/back-1.jpg') }}');
            background-size: cover;
            background-position: center;
            position: relative;
        }

        @media (max-width: 576px) {
            .banner-section {
                min-height: 300px;
            }

            .display-5 {
                font-size: 1.6rem;
            }

            .terms-content h3 {
                font-size: 1.25rem;
            }
        }
    </style>

    <!-- Banner-area -->
    <section class="banner-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-box" style="padding: 20px;">
                        <h2 style="color: white;">Terms And Conditions</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: white;"
                                        aria-label="Home">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page" style="color: white;">Terms And
                                    Conditions</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End-banner-area -->

    <!-- Terms and Conditions Content -->
    <section class="terms-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-5 terms-content">
                        <h2 class="text-center mb-5 fw-bold text-dark display-6">{{ $terms->title ?? 'Terms & Conditions' }}
                        </h2>




                        <!-- Section 1: Introduction -->

                        {{-- <div id="introduction">
                            <h3>1. Introduction</h3>
                            <p>Welcome to our platform. These Terms and Conditions ("Terms") govern your access to and use
                                of our website, services, and any related content or features (collectively, the
                                "Services"). By accessing or using our Services, you agree to be legally bound by these
                                Terms. If you do not agree with any part of these Terms, you must not use our Services.</p>
                            <p>These Terms apply to all users, including visitors, registered users, and any other
                                individuals or entities accessing our Services. We reserve the right to modify these Terms
                                at any time, and such modifications will be effective upon posting on our website.</p>
                        </div> --}}




                        <div id="introduction">
                            @if ($terms && $terms->description)
                                <div class="terms-content">
                                    {!! $terms->description !!}
                                </div>
                            @else
                                <p>No Terms & Conditions available at the moment.</p>
                            @endif
                        </div>






                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Terms and Conditions Content -->







    <!-- Contact CTA Section -->
    {{-- <section class="cta-section same-section-spacing">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="add-area"
                        style="background: rgba(0, 0, 0, 0.6); padding: 30px; border-radius: 15px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4); backdrop-filter: blur(5px); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                        <h3 style="color: white; font-weight: 700; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);">Need
                            Assistance?</h3>
                        <h2 style="color: white; font-weight: 800; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);">Contact Our
                            <span style="color: #28a745; font-weight: 900;">Support Team</span>
                        </h2>
                        <p
                            style="color: white; font-size: 1.1rem; line-height: 1.6; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);">
                            Our dedicated support team is ready to clarify any questions about our Terms and Conditions or
                            assist with any concerns. Get in touch today for prompt assistance!
                        </p>
                        <a href="mailto:support@example.com" class="site-button white" aria-label="Contact Support"
                            style="display: inline-block; padding: 12px 30px; background: white; color: #333; font-weight: 600; border-radius: 25px; text-decoration: none; transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);"
                            onmouseover="this.style.background='#28a745'; this.style.color='white'; this.style.transform='translateY(-3px)';"
                            onmouseout="this.style.background='white'; this.style.color='#333'; this.style.transform='translateY(0)';">
                            Contact Support <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6"></div>
            </div>
        </div>
    </section> --}}
    <!-- End Contact CTA Section -->







    <!-- Bootstrap JS -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}
@endsection
