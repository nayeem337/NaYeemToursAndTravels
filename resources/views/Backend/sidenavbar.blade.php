<div class="main-container ace-save-state" id="main-container">
    <script type="text/javascript">
        try {
            ace.settings.loadState('main-container')
        } catch (e) {}
    </script>

    <div id="sidebar" class="sidebar responsive ace-save-state">
        <script type="text/javascript">
            try {
                ace.settings.loadState('sidebar')
            } catch (e) {}
        </script>

        <ul class="nav nav-list">
            <li class="active">
                <a href="{{ route('dashboard') }}">
                    <i class="menu-icon fa fa-tachometer"></i>
                    <span class="menu-text"> Dashboard </span>
                </a>

                <b class="arrow"></b>
            </li>





            <li class="">
                <a href="{{ route('category.add') }}">
                    <i class="menu-icon fa fa-tags"></i>
                    <span class="menu-text">Package Category </span>

                    <b class="arrow"></b>
                </a>
            </li>





            <li class="">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-cube"></i>
                    <span class="menu-text">Package</span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>

                <ul class="submenu">
                    <li>
                        <a href="{{ route('package.index') }}">
                            <i class="menu-icon fa fa-plus"></i>
                            Add Package
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('packages.list') }}">
                            <i class="menu-icon fa fa-list"></i>
                            Package List
                        </a>
                    </li>
                </ul>
            </li>




            <li class="">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-cube"></i>
                    <span class="menu-text">Blogs</span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>

                <ul class="submenu">
                    <li>
                        <a href="{{ route('blogs.index') }}">
                            <i class="menu-icon fa fa-plus"></i>
                            Add Blog
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('blogs.list') }}">
                            <i class="menu-icon fa fa-list"></i>
                            Blogs List
                        </a>
                    </li>
                </ul>
            </li>




            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-info-circle"></i>
                    <span class="menu-text">About Us</span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('about-us.index') }}">
                            <i class="menu-icon fa fa-plus"></i>
                            Add New
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about-us.list') }}">
                            <i class="menu-icon fa fa-list"></i>
                            About List
                        </a>
                    </li>
                </ul>
            </li>





            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-sliders"></i>
                    <span class="menu-text">Slider</span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('slider.index') }}">
                            <i class="menu-icon fa fa-plus"></i>
                            Add New
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('sliders.list') }}">
                            <i class="menu-icon fa fa-list"></i>
                            Slider List
                        </a>
                    </li>
                </ul>
            </li>






            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-file-text"></i>
                    <span class="menu-text">Terms & Conditions</span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('terms-and-conditions.index') }}">
                            <i class="menu-icon fa fa-plus"></i>
                            Add New
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('terms-and-conditions.list') }}">
                            <i class="menu-icon fa fa-list"></i>
                            List
                        </a>
                    </li>
                </ul>
            </li>






            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-lock"></i>
                    <span class="menu-text">Privacy & Policy</span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('privacy-and-policy.index') }}">
                            <i class="menu-icon fa fa-plus"></i>
                            Add New
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('privacy-and-policy.list') }}">
                            <i class="menu-icon fa fa-list"></i>
                            List
                        </a>
                    </li>
                </ul>
            </li>






            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-question-circle"></i>
                    <span class="menu-text">FAQ</span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('faq.index') }}">
                            <i class="menu-icon fa fa-plus"></i>
                            Add New FAQ
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('faq.list') }}">
                            <i class="menu-icon fa fa-list"></i>
                            FAQ List
                        </a>
                    </li>
                </ul>
            </li>






            <li class="">
                <a href="{{ route('booking.info') }}">
                    <i class="menu-icon fa fa-calendar"></i>
                    <span class="menu-text">Booking Info</span>
                    <b class=""></b>
                </a>
            </li>




            <li class="">
                <a href="{{ route('contact.info') }}">
                    <i class="menu-icon fa fa-calendar"></i>
                    <span class="menu-text">Contact Info</span>
                    <b class=""></b>
                </a>
            </li>




            <li class="">
                <a href="{{ route('company.settings') }}">
                    <i class="menu-icon fa fa-cogs"></i>
                    <span class="menu-text">Company Settings</span>
                    <b class=""></b>
                </a>
            </li>






            {{-- <li class="">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-shield"></i>
                    <span class="menu-text">Admins </span>

                    <b class="arrow fa fa-angle-down"></b>
                </a>

                <b class="arrow"></b>

                <ul class="submenu">

                    @if (auth()->user()->email == 'admin@gmail.com')
                        <li class="">
                            <a href="">
                                <i class="menu-icon fa fa-caret-right"></i>
                                Add Admin
                            </a>

                            <b class="arrow"></b>
                        </li>
                    @endif

                    <li class="">
                        <a href="">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Admin List
                        </a>

                        <b class="arrow"></b>
                    </li>
                </ul>
            </li> --}}





        </ul><!-- /.nav-list -->

        <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
            <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state"
                data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
    </div>
