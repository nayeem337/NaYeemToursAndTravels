@extends('frontend.main')

@section('title')
    Blog Detail
@endsection

@section('content')
    <!-- Banner-area -->
    <section class="same-section-spacing bg-banner"
        style="background-image: url('{{ asset('Frontend/assets/images/banner.jpg') }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-box" style="padding: 20px;">
                        <h2 style="color: white;">Blog</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: white;"
                                        aria-label="Home">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page" style="color: white;">Blog Details
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End-banner-area -->




    <!-- Start Single Blog Section -->
    <section class="same-section-spacing single-blog-details">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="blog-detail-box">
                        @if ($blog->image)
                            <div class="blog-image mb-4">
                                <img src="{{ asset('upload/blogs/' . $blog->image) }}" alt="{{ $blog->title }}">
                            </div>
                        @endif

                        <h2 class="blog-title mb-2">{{ $blog->title }}</h2>

                        <ul class="meta-tag mb-3">
                            <li><a href="#"><i class="fa fa-user"></i> {{ $blog->author ?? '' }}</a></li>
                            <li><a href="#"><i class="far fa-calendar-alt"></i>
                                    {{ \Carbon\Carbon::parse($blog->publication_date)->format('d M, Y') }}</a></li>
                        </ul>

                        <div class="blog-content">
                            {!! $blog->content !!}
                        </div>

                        <a href="{{ route('blogs') }}" class="read-btn mt-4 d-inline-block">
                            ← Back to Blogs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Single Blog Section -->




    <!-- Custom CSS -->
    <style>
        .blog-detail-box {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .blog-detail-box .blog-title {
            font-size: 1.8rem;
            color: #198754;
            margin-bottom: 10px;
        }

        .blog-detail-box .meta-tag {
            list-style: none;
            padding: 0;
            display: flex;
            gap: 15px;
            font-size: 0.9rem;
            color: #6c757d;
        }

        .blog-detail-box .meta-tag li a {
            color: #6c757d;
            text-decoration: none;
        }

        .blog-detail-box .meta-tag li a:hover {
            color: #145c32;
        }

        .blog-detail-box .blog-image img {
            width: 100%;
            border-radius: 8px;
        }

        .blog-detail-box .blog-content {
            font-size: 1rem;
            line-height: 1.8;
            color: #555555;
            margin-top: 20px;
        }

        .blog-detail-box .read-btn {
            font-weight: 500;
            color: #198754;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .blog-detail-box .read-btn:hover {
            color: #145c32;
        }

        @media (max-width: 768px) {
            .blog-detail-box {
                padding: 20px;
            }

            .blog-detail-box .blog-title {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .blog-detail-box {
                padding: 15px;
            }

            .blog-detail-box .blog-title {
                font-size: 1.3rem;
            }

            .blog-detail-box .blog-content {
                font-size: 0.95rem;
            }
        }
    </style>
@endsection
