@extends('frontend.main')


@section('title')
    Blogs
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
                                <li class="breadcrumb-item active" aria-current="page" style="color: white;">Blog</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End-banner-area -->




    <!-- Start-Package-Section -->
    <section class="same-section-spacing single-blog">


        <div class="container">
            <div class="row masonry-item">

                {{-- <div class="col-lg-4 col-md-6 col-sm-12 masonry mb-4">
                    <div class="package-one blog-box">
                        <div class="img-wapper">
                            <img src="{{ asset('/') }}Frontend/assets/images/gallery-4.jpg" alt="package-img">
                        </div>
                        <div class="package-content">
                            <h3><a href="blog-full.html#">Dolor sit erat amet ipsum ea eirmod invidunt.</a></h3>
                            <ul class="meta-tag">
                                <li><a href="blog-full.html#"><i class="fa fa-user"></i> Jhon Doe</a></li>
                                <li><a href="blog-full.html#"><i class="far fa-calendar-alt"></i> 12 June, 2019</a></li>
                                <li><a href="blog-full.html#"><i class="fa fa-comments"></i> 10</a></li>
                            </ul>
                            <p>Labore et dolor ipsum elitr sed dolores et kasd. Vero duo sadipscing duo lorem,
                                et lorem stet stet duo labore elitr labore stet amet sit et dolor dolore. Dolor sadipscing
                                est stet sea Consetetur aliquyam et et.</p>
                            <a href="blog-full.html#" class="read-btn">Read More <i
                                    class="fas fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div> --}}



                @forelse($blogs as $blog)
                    <div class="col-lg-4 col-md-6 col-sm-12 masonry mb-4">
                        <div class="package-one blog-box min-h">
                            <div class="img-wapper">
                                {{-- @if ($blog->image)
                                    <img src="{{ asset('upload/blogs/' . $blog->image) }}" alt="{{ $blog->title }}">
                                @else
                                    <img src="{{ asset('Frontend/assets/images/gallery-4.jpg') }}"
                                        alt="{{ $blog->title }}">
                                @endif --}}


                                @if ($blog->image)
                                    <img src="{{ asset('upload/blogs/' . $blog->image) }}" alt="{{ $blog->title }}">
                                    {{-- style="width: 400px; height: 300px; object-fit: cover;" --}}
                                @else
                                    <img src="{{ asset('Frontend/assets/images/gallery-4.jpg') }}"
                                        alt="{{ $blog->title }}">
                                    {{-- style="width: 400px; height: 200px; object-fit: cover;" --}}
                                @endif



                            </div>
                            <div class="package-content">
                                <h3>
                                    <a href="{{ route('blog.detail', $blog->slug) }}">
                                        {{ $blog->title }}
                                    </a>
                                </h3>
                                <ul class="meta-tag">
                                    <li><a href="#"><i class="fa fa-user"></i> {{ $blog->author ?? '' }}</a></li>
                                    <li><a href="#"><i class="far fa-calendar-alt"></i>
                                            {{ \Carbon\Carbon::parse($blog->publication_date)->format('d M, Y') }}</a></li>
                                    {{-- Uncomment if you want comments --}}
                                    {{-- <li><a href="#"><i class="fa fa-comments"></i> 10</a></li> --}}
                                </ul>
                                <p>{!! Str::limit(strip_tags($blog->content), 150, '...') !!}</p>

                                {{-- id based Read More --}}

                                {{-- <a href="{{ route('blog.detail', $blog->id) }}" class="read-btn">
                                    Read More <i class="fas fa-angle-double-right"></i>
                                </a> --}}


                                {{-- Slug based Read More --}}

                                <a href="{{ route('blog.detail', $blog->slug) }}" class="read-btn">
                                    Read More <i class="fas fa-angle-double-right"></i>
                                </a>


                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">No blogs available.</p>
                @endforelse






            </div>



            <!-- Pagination -->
            {{-- <nav class="pagination-outer mt-3" aria-label="Page navigation">
                <ul class="pagination">
                    <li class="page-item">
                        <a href="blog-full.html#" class="page-link" aria-label="Previous">
                            <span aria-hidden="true">«</span>
                        </a>
                    </li>
                    <li class="page-item"><a class="page-link" href="blog-full.html#">1</a></li>
                    <li class="page-item active"><a class="page-link" href="blog-full.html#">2</a></li>
                    <li class="page-item"><a class="page-link" href="blog-full.html#">3</a></li>
                    <li class="page-item"><a class="page-link" href="blog-full.html#">4</a></li>
                    <li class="page-item">
                        <a href="blog-full.html#" class="page-link" aria-label="Next">
                            <span aria-hidden="true">»</span>
                        </a>
                    </li>
                </ul>
            </nav> --}}



            {{-- pagination --}}

            <div class="pagination-outer mt-3">
                <nav aria-label="Blog pagination">
                    <ul class="pagination justify-content-center">
                        {{-- Previous Page Link --}}
                        @if ($blogs->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">«</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $blogs->previousPageUrl() }}" rel="prev"
                                    aria-label="Previous">«</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                            @if ($page == $blogs->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($blogs->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $blogs->nextPageUrl() }}" rel="next"
                                    aria-label="Next">»</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">»</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>

            {{-- pagination --}}


        </div>
    </section>
    <!-- End-Package-Section -->




    <!-- Custom CSS for Simplified and Responsive Design with Gaps -->
    <style>
        /* General Blog Box Styling */
        .package-one.blog-box {
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            height: 400px;
            /* Fixed height */
        }

        .package-one.blog-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        /* Image Wrapper */
        .img-wapper {
            height: 200px;
            /* Fixed image height */
            overflow: hidden;
            position: relative;
        }

        .img-wapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        .package-one.blog-box:hover .img-wapper img {
            filter: brightness(0.9);
            transform: scale(1.05);
        }

        /* Content */
        .package-content {
            padding: 15px;
            flex-grow: 1;
            /* Fill remaining space */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .package-content h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
        }

        .package-content h3 a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }

        .package-content h3 a:hover {
            color: #198754;
        }

        .meta-tag {
            list-style: none;
            padding: 0;
            margin: 0 0 10px 0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.85rem;
            color: #6c757d;
        }

        .meta-tag li a {
            color: #6c757d;
            text-decoration: none;
        }

        .meta-tag li a:hover {
            color: #198754;
        }

        .meta-tag i {
            margin-right: 4px;
        }

        .package-content p {
            font-size: 0.9rem;
            color: #555;
            line-height: 1.5;
            margin-bottom: 12px;
            flex-grow: 1;
        }

        .read-btn {
            color: #198754;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-top: auto;
            transition: color 0.3s ease;
        }

        .read-btn i {
            margin-left: 5px;
            transition: transform 0.3s ease;
        }

        .read-btn:hover {
            color: #145c32;
        }

        .read-btn:hover i {
            transform: translateX(4px);
        }

        /* Pagination Styling (Square Buttons) */
        .pagination-outer {
            margin-top: 1.5rem;
            /* Reduced from mt-3 for tighter spacing */
        }

        .pagination-outer .pagination {
            justify-content: center;
            gap: 0.5rem;
            /* Consistent gap between pagination buttons */
        }

        .pagination .page-item .page-link {
            border: 1px solid #dee2e6;
            color: #198754;
            background-color: #ffffff;
            border-radius: 0;
            /* Square buttons */
            padding: 8px 12px;
            font-size: 0.9rem;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
        }

        .pagination .page-item.active .page-link {
            background-color: #198754;
            color: #ffffff;
            border-color: #198754;
            border-radius: 0;
            /* Square */
            padding: 10px 16px;
            /* Larger padding for active page */
            font-size: 1.1rem;
            /* Larger font for active page */
            transform: scale(1.1);
            /* Slightly larger scale for emphasis */
        }

        .pagination .page-item .page-link:hover {
            background-color: #f1f1f1;
            color: #145c32;
            border-color: #145c32;
            transform: scale(1.05);
            /* Subtle scale on hover for non-active pages */
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #ffffff;
            border-color: #dee2e6;
            cursor: not-allowed;
            transform: none;
            /* No scaling for disabled */
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .package-content {
                padding: 12px;
            }

            .package-content h3 {
                font-size: 1.1rem;
            }

            .package-content p {
                font-size: 0.85rem;
            }

            .meta-tag {
                font-size: 0.8rem;
                gap: 8px;
            }

            .read-btn {
                font-size: 0.9rem;
            }

            .pagination .page-item .page-link {
                padding: 6px 10px;
                font-size: 0.85rem;
            }

            .pagination .page-item.active .page-link {
                padding: 8px 12px;
                /* Slightly smaller for tablets */
                font-size: 1rem;
                /* Adjusted for tablets */
                transform: scale(1.08);
                /* Slightly smaller scale */
            }

            .masonry {
                margin-bottom: 1.5rem;
                /* Slightly reduced gap for tablets */
            }

            .pagination-outer {
                margin-top: 1rem;
                /* Tighter spacing for pagination */
            }
        }

        @media (max-width: 576px) {
            .masonry {
                margin-bottom: 1.25rem;
                /* Smaller gap for mobile */
            }

            .package-content h3 {
                font-size: 1rem;
            }

            .package-content p {
                font-size: 0.8rem;
            }

            .meta-tag {
                font-size: 0.75rem;
                gap: 6px;
            }

            .read-btn {
                font-size: 0.85rem;
            }

            .pagination .page-item .page-link {
                padding: 5px 8px;
                font-size: 0.8rem;
            }

            .pagination .page-item.active .page-link {
                padding: 6px 10px;
                /* Smaller for mobile */
                font-size: 0.95rem;
                /* Adjusted for mobile */
                transform: scale(1.06);
                /* Smaller scale for mobile */
            }
        }
    </style>
@endsection
