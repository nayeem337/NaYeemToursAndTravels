@extends('frontend.main')
@section('title')
    FAQ - Frequently Asked Questions
@endsection
@section('content')
    <!-- Bootstrap 5 and Font Awesome -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> --}}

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

        .faq-section {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 2rem;
        }

        .faq-item {
            border-bottom: 1px solid #e2e8f0;
            padding: 1.5rem 0;
        }

        .faq-question {
            font-weight: 600;
            color: #2d3748;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-answer {
            color: #4b5563;
            line-height: 1.8;
            margin-top: 1rem;
            display: none;
        }

        .faq-answer.show {
            display: block;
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

            .faq-question {
                font-size: 1.1rem;
            }
        }
    </style>

    <!-- Banner Section -->
    <section class="banner-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-box" style="padding: 20px;">
                        <h2 style="color: white;">Frequently Asked Questions</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: white;">Home</a>
                                </li>
                                <li class="breadcrumb-item active" style="color: white;">FAQ</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>






    <!-- FAQ Section -->
    <section class="faq-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-5">
                        <h2 class="text-center mb-5 fw-bold text-dark display-6">Frequently Asked Questions</h2>


                        <!-- FAQ Item 1 -->


                        {{-- <div class="faq-item">
                            <div class="faq-question" onclick="toggleFaq(this)">
                                <span>1. What are the Terms of Service?</span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Our Terms of Service outline the rules and guidelines for using our platform. By
                                    accessing or using our services, you agree to comply with these terms. They cover user
                                    obligations, intellectual property, liability, and more.</p>
                            </div>
                        </div> --}}



                        @foreach ($faqs as $index => $faq)
                            <div class="faq-item">
                                <div class="faq-question" onclick="toggleFaq(this)">
                                    <span>{{ $index + 1 }}. {{ $faq->question }}</span>
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                                <div class="faq-answer">
                                    <p>{!! $faq->answer !!}</p>
                                </div>
                            </div>
                        @endforeach



                    </div>
                </div>
            </div>
        </div>
    </section>








    <!-- CTA Section -->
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









    <!-- Bootstrap JS -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}




    <script>
        function toggleFaq(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('i');

            if (answer.classList.contains('show')) {
                answer.classList.remove('show');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            } else {
                answer.classList.add('show');
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        }
    </script>
@endsection
