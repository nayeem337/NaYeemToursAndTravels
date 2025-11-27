    @php
        use App\Models\CompanySetting;
        use App\Models\AboutUs;

        // Get the first company setting
        $companySetting = CompanySetting::first();

        $aboutUs = AboutUs::latest()->first();
    @endphp



    <!-- Footer-section -->
    <footer class="ws-section-spacing img-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-7 col-sm-12">
                    <div class="footer-widget">
                        <div class="title">
                            <h3>About Us</h3>
                        </div>

                        <p>{!! $aboutUs->description !!}</p>

                        <ul class="footer-icon">

                            <li>
                                <a href="{{ $companySetting->facebook_link ?? '' }}" target="_blank">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            </li>
                            <li><a href="{{ $companySetting->linkedin_link ?? '' }}" target="_blank"><i
                                        class="fab fa-linkedin"></i></a>
                            <li><a href="{{ $companySetting->instagram_link ?? '' }}" target="_blank"><i
                                        class="fab fa-instagram"></i></a>
                            </li>
                            <li><a href="{{ $companySetting->twitter_link ?? '' }}" target="_blank"><i
                                        class="fab fa-twitter"></i></a>
                            </li>
                            </li>





                        </ul>

                    </div>
                </div>


                <div class="col-lg-2 col-md-5 col-sm-12">
                    <div class="footer-widget">
                        <div class="title">
                            <h3>Links</h3>
                        </div>
                        <ul class="link-widget">
                            <li><a href="index-4.html#">Top Tour</a></li>
                            <li><a href="index-4.html#">New Travel</a></li>
                            <li><a href="index-4.html#">How - To</a></li>
                            <li><a href="index-4.html#">Tips and Tricks</a></li>
                            <li><a href="index-4.html#">Best Tour</a></li>
                            <li><a href="index-4.html#">Top Travel</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-5 col-sm-12">
                    <div class="footer-widget">
                        <div class="title">
                            <h3>Support</h3>
                        </div>
                        <ul class="link-widget">
                            <li><a href="index-4.html#">Customer Support</a></li>
                            <li><a href="index-4.html#">Privacy & Policy</a></li>
                            <li><a href="index-4.html#">Terms & Condition</a></li>
                            <li><a href="index-4.html#">Forum</a></li>
                            <li><a href="index-4.html#">Tour Guid</a></li>
                            <li><a href="index-4.html#">Be Our Partner</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-7 col-sm-12">
                    <div class="footer-widget">
                        <div class="title">
                            <h3>Newsletter</h3>
                        </div>
                        <div class="input-group newslatter-wrap">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                            </div>
                            <input type="text" class="form-control" placeholder="Email">
                            <div class="input-group-append">
                                <button class="btn btn-yellow" type="button">Subscribe</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- copyright-area -->
    <div class="footer-bottom text-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="left-text">
                        Copyright © 2025 | All Rights Reserved.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End-footer-section -->
    <!-- Back to top button -->


    {{-- <a id="btn-to-top" class="show"></a> --}}
