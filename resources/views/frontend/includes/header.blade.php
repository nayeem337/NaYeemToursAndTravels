<header>

    <!-- Topbar-start-area -->


    {{-- <div class="header_top_area">
        <div class="container">
            <div class="row">
                <div class="col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="contact_wrapper_top">
                        <ul class="header_top_contact">
                            <li><i class="fa fa-phone" aria-hidden="true"></i>+123-456-7890</li>
                            <li><i class="fa fa-envelope" aria-hidden="true"></i>info@yourcompany.com</li>
                        </ul>
                        <div class="book-btn">
                            <a href="{{ route('book.now') }}">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}









    @php
        use App\Models\CompanySetting;

        // Get the first company setting
        $companySetting = CompanySetting::first();
    @endphp



    <!-- Topbar-start-area -->
    <div class="header_top_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contact_wrapper_top">
                        <ul class="header_top_contact">
                            <li>
                                <i class="fa fa-phone" aria-hidden="true"></i>
                                {{ $companySetting->phone_number ?? ' 01844047000' }}
                            </li>
                            <li>
                                <i class="fa fa-envelope" aria-hidden="true"></i>
                                {{ $companySetting->email ?? 'hello@smartsoftware.com.bd' }}
                            </li>
                        </ul>
                        <div class="book-btn">
                            <a href="{{ route('book.now') }}">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End-Topbar-area -->





    <!-- End-Topbar-area -->





    <!-- Menu-start-area -->
    <div class="header-fixed header-one">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand" href="{{ route('home') }}">

                    {{-- <img src="{{ asset('/') }}Frontend/assets/images/logo-wht.png" alt="logo"> --}}


                    <img src="{{ $companySetting && $companySetting->logo && file_exists(public_path($companySetting->logo))
                        ? asset($companySetting->logo)
                        : asset('Frontend/assets/images/logo-wht.png') }}"
                        alt="logo" class="img-fluid" {{-- Bootstrap class for responsive images --}}
                        style="max-width: 140px; max-height: 50px; object-fit: contain;">


                </a>
                <div class="collapse navbar-collapse my-lg-0" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item active">
                            <a class="nav-link" href="{{ route('home') }}">Home</a>
                        </li>

                        {{-- id about us --}}

                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('about.us') }}">About Us</a>

                        </li>

                        {{-- id about us --}}



                        {{-- Slug about us --}}
                        {{-- <li class="nav-item ">
                            <a class="nav-link"
                                href="{{ $latestAbout ? route('about.us', $latestAbout->slug) : '#' }}">About Us</a>
                        </li> --}}
                        {{-- Slug about us --}}


                        {{-- <li class="nav-item dropdown">
                            <a class="nav-link" href="{{ route('packages') }}">
                                Packages
                                <i class="fas fa-angle-down"></i>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-right">
                                <li class="nav-item">

                                    <a class="nav-link" href="package-grid.html">Package Grid</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="package-list.html">Package List</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="package-gallery.html">Package Gallery</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="package-details.html">Package Details</a>
                                </li>
                            </ul>
                        </li> --}}





                        <li class="nav-item dropdown">
                            <a class="nav-link" href="">
                                Packages
                                <i class="fas fa-angle-down"></i>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-right">
                                @foreach ($categories as $category)
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('package.category', [$category->slug]) }}">

                                            {{ $category->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>









                        {{-- for ive error --}}


                        {{-- <li class="nav-item dropdown">
                            <a class="nav-link" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Packages
                                <i class="fas fa-angle-down"></i>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                @forelse ($categories ?? [] as $category)
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('package.category', $category->slug) }}">
                                            {{ $category->name }}
                                        </a>
                                    </li>
                                @empty
                                    <li class="nav-item">
                                        <span class="nav-link">No categories</span>
                                    </li>
                                @endforelse
                            </ul>
                        </li> --}}



                        {{-- for ive error --}}























                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('blogs') }}">Blogs</i></a>

                            {{-- <ul class="dropdown">
                                <li class="nav-item">
                                    <a class="nav-link" href="blog-single.html">Standard Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="blog-single.html">Single Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="blog-masnory.html">Blog Masonary</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="blog-grid.html">Blog Grid</a>book.now
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="blog-full.html">Blog Full</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="blog-details.html">Blog Details Left Sidebar</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="blog-details.html">Blog Details Right Sidebar</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="blog-details.html">Blog Details</a>
                                </li>
                            </ul> --}}

                        </li>



                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('terms-and-conditions') }}"> Terms And Conditions </a>
                        </li>




                        {{-- Terms And Conditions slug --}}

                        {{-- @php
                            $latestTerms = \App\Models\TermsAndConditions::latest()->first();
                        @endphp

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('terms-and-conditions', $latestTerms->slug ?? '') }}">
                                Terms And Conditions
                            </a>
                        </li> --}}

                        {{-- Terms And Conditions slug --}}




                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('privacy.and.policy') }}"> Privacy And Policy </a>
                        </li>

                        <li class="nav-item ">
                            <a class="nav-link" href="{{ route('faq') }}"> FAQ </a>
                        </li>



                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('contact.us') }}">Contact Us</a>

                            {{-- <i class="fas fa-angle-down"></i>
                                    fotdropdown icon --}}

                        </li>

                    </ul>




                    {{-- SEARCH --}}

                    {{-- <div class="log-btn">
                        <div id="search-btn">
                            <form>
                                <input id="search" name="search" type="text" placeholder="Search here...">
                                <a href="index-4.html#" class="fa fa-search"></a>
                            </form>
                        </div>
                    </div> --}}

                    {{-- SEARCH --}}




                </div>
            </nav>
            <div class="mobile-menu" data-logo="{{ asset('/') }}Frontend/assets/images/logo-wht.png">
            </div>
        </div>
    </div>
    <!-- End-Menu-area-->


    <style>
        /* Styling the dropdown menu for a compact, elegant look */
        .navbar-nav .dropdown-menu {
            display: none;
            position: absolute;
            background: linear-gradient(135deg, #ffffff 0%, #f9fbfc 100%);
            border-radius: 10px;
            border: none;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
            min-width: 200px;
            padding: 8px 0;
            margin-top: 6px;
            z-index: 1000;
            transition: all 0.25s ease-in-out;
            opacity: 0;
            transform: translateY(10px);
        }

        .navbar-nav .dropdown:hover .dropdown-menu,
        .navbar-nav .dropdown.show .dropdown-menu {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .navbar-nav .dropdown-menu .nav-link {
            color: #1a252f;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.5;
            transition: all 0.2s ease;
            position: relative;
            border-radius: 5px;
            margin: 0 6px;
        }

        .navbar-nav .dropdown-menu .nav-link:hover {
            background: #00c4b4;
            color: #ffffff;
            transform: translateX(4px);
        }

        /* Styling the dropdown toggle */
        .dropdown-toggle {
            display: flex;
            align-items: center;
            color: #ffffff;
            transition: color 0.2s ease;
        }

        .dropdown-toggle:hover {
            color: #00c4b4;
        }

        .dropdown-toggle .fas.fa-chevron-down {
            margin-left: 8px;
            font-size: 9px;
            transition: transform 0.25s ease;
        }

        .dropdown-toggle.show .fas.fa-chevron-down {
            transform: rotate(180deg);
        }

        /* Responsive adjustments for mobile */
        @media (max-width: 991px) {
            .navbar-nav .dropdown-menu {
                position: static;
                width: 100%;
                background: #f9fbfc;
                border-radius: 6px;
                box-shadow: none;
                padding-left: 20px;
                margin-top: 0;
                transition: none;
            }

            .navbar-nav .dropdown-menu .nav-link {
                color: #1a252f;
                padding: 6px 12px;
                font-size: 13px;
            }

            .navbar-nav .dropdown-menu .nav-link:hover {
                background: #e6f7f5;
                color: #00c4b4;
                transform: none;
            }
        }
    </style>

</header>
