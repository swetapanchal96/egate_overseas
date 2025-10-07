     @yield('body')
     
     <!-- preloader -->
     
        <!-- <div class="loader-wrap">
            <div class="preloader">
                <div class="preloader-close">x</div>
                <div id="handle-preloader" class="handle-preloader">
                    <div class="animation-preloader">
                        <div class="spinner"></div>
                        <div class="txt-loading">
                            <span data-text-preloader="E" class="letters-loading">
                                E
                            </span>
                            <span data-text-preloader="G" class="letters-loading">
                                G
                            </span>
                            <span data-text-preloader="A" class="letters-loading">
                                A
                            </span>
                            <span data-text-preloader="T" class="letters-loading">
                                T
                            </span>
                            <span data-text-preloader="E" class="letters-loading">
                               E
                            </span>
                           
                        </div>
                    </div>  
                </div>
            </div>
        </div> -->
        <!-- preloader end -->


        <!-- main header -->
        <header class="main-header header-style-one">
            <!-- header-top -->
            <div class="header-top">
                <div class="outer-container clearfix">
                    <div class="left-column pull-left">
                        <ul class="info clearfix">
                            <li><i class="flaticon-pin"></i>Satellite,Ahmedabad, Gujarat</li>
                            <li><i class="flaticon-email"></i><a href="mailto:egateoverseas@gmail.com">egateoverseas@gmail.com</a></li>
                            <li><i class="flaticon-clock-circular-outline"></i>Mon _ Sat: 10.00 am to 07.00 pm</li>
                        </ul>
                    </div>
                    <div class="right-column clearfix pull-right">
                        <ul class="social-links clearfix pull-left">
                            <li><a href="https://www.facebook.com/egateoverseass" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://www.instagram.com/egate_overseas/" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            <!--<li><a href="index-2.html" target="_blank"><i class="fab fa-google-plus-g"></i></a></li>-->
                            <!--<li><a href="index-2.html" target="_blank"><i class="fab fa-youtube"></i></a></li>-->
                        </ul>
                       
                        <div class="btn-box pull-left">
                            <a href="{{ route('front.contact') }}">Appointment<i class="flaticon-arrow-pointing-to-right"></i></a>
                        </div>
                        <!--<div class="language pull-left">-->
                        <!--    <a href="index-2.html"><img src="{{ asset('Front/assets/images/icons/flag-1.png') }}" alt=""></a>-->
                        <!--</div>-->
                    </div>
                </div>
            </div>
            <!-- header-middle -->
            <div class="header-middle" style="background:#fff">
              
           
                <div class="outer-box d-flex justify-content-between align-items-center">
                    <figure class="logo"><a href="{{ route('frontindex') }}"><img src="{{ asset('Front/assets/images/logo.jpg') }}" alt="" width="150"></a></figure>
                    <div class="menu-area pull-left clearfix">
                        <!--Mobile Navigation Toggler-->
                        <div class="mobile-nav-toggler">
                            <i class="icon-bar"></i>
                            <i class="icon-bar"></i>
                            <i class="icon-bar"></i>
                        </div>
                        <nav class="main-menu navbar-expand-md navbar-light">
                            <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                <ul class="navigation clearfix">
                                    <li class="">
                                        <a href="{{ route('frontindex') }}">Home</a>
                                        <!-- <ul>
                                            <li><a href="index-2.html">Home Page 01</a></li>
                                            <li><a href="index-3.html">Home Page 02</a></li>
                                            <li><a href="index-4.html">Home Page 03</a></li>
                                            <li><a href="index-onepage.html">OnePage Home</a></li>
                                            <li><a href="index-rtl.html">RTL Home</a></li>
                                        </ul> -->
                                    </li>
                                    <li class="">
                                        <a href="{{ route('frontabout') }}">About</a>
                                    </li> 
                                    <li class="dropdown {{ request()->routeIs('') ? 'current' : '' }}">
                                        <a href="">Coaching</a>
                                        <ul class="big-menu clearfix">
                                            <!-- <li><a href="coaching.html">Coaching Overview</a></li> -->
                                            <li><a href="{{ route('front.ilts') }}">IELTS</a></li>
                                            <li><a href="{{ route('front.duolingo') }}">Duolingo</a></li>
                                            <li><a href="{{ route('front.pte') }}">PTE</a></li>
                                            <li><a href="{{ route('front.spoken.english') }}">Spoken English</a></li>
                                        </ul>
                                    </li>  
                                    <!--<li class="dropdown {{ request()->routeIs('front.visa.detail') ? 'current' : '' }}">-->
                                    <!--    <a href="javascript:void(0)">Visa</a>-->
                                    <!--    <ul class="big-menu clearfix">-->
                                    <!--        @foreach($visasMenu as $visa)-->
                                    <!--            <li>-->
                                    <!--                <a href="{{ route('front.visa.detail', $visa->strSlug) }}">-->
                                    <!--                    {{ $visa->strVisaName }}-->
                                    <!--                </a>-->
                                    <!--            </li>-->
                                    <!--        @endforeach-->
                                    <!--    </ul>-->
                                    <!--</li>-->

                                    <li class="dropdown">
                                        <a href="">Countries</a>
                                        <ul class="big-menu clearfix">
                                            @foreach($countriesMenu as $country)
                                                <li>
                                                    <a href="{{ route('front.country.details', $country->strSlug) }}">
                                                        {{ $country->strCountryName }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>




                                    <!-- <li class="dropdown"><a href="index-2.html">Countries</a>
                                        <ul class="big-menu clearfix">
                                            <li><a href="countries.html">Countries Overview</a></li>
                                            <li><a href="countries-details-5.html">United kingdom</a></li>
                                            <li><a href="countries-details.html">United States</a></li>
                                            <li><a href="countries-details-6.html">South Africa</a></li>
                                            <li><a href="countries-details-2.html">Australia</a></li>
                                            <li><a href="countries-details-7.html">India</a></li>
                                            <li><a href="countries-details-3.html">Canada</a></li>
                                            <li><a href="countries-details-8.html">The Bahams</a></li>
                                            <li><a href="countries-details-4.html">United Arab Emirates</a></li>
                                        </ul>
                                    </li>  -->
                                    <li class=" {{ request()->routeIs('frontblog') ? 'current' : '' }}">
                                        <a href="{{ route('frontblog') }}">Blog</a>
                                        <!-- <ul>
                                            <li><a href="blog.html">1 Column Sidebar</a></li>
                                            <li><a href="blog-2.html">2 Columns</a></li>
                                            <li><a href="blog-3.html">3 Columns</a></li>
                                            <li><a href="blog-details.html">Single Post</a></li>
                                        </ul> -->
                                    </li>  
                                    <li class=" {{ request()->routeIs('front.contact') ? 'current' : '' }}">
                                        <a href="{{ route('front.contact') }}">Contact</a>
                                    </li>   
                                </ul>
                            </div>
                        </nav>
                    </div>
                    <div class="menu-right-content pull-right d-none d-lg-block ">
                       
                        <div class="support-box">
                            <!--<div class="image"><img src="{{ asset('Front/assets/images/resource/support-1.jpg') }}" alt=""></div>-->
                            <h6>Enquiries</h6>
                            <h5><a href="tel:+9197279-55902">+91 97279-55902</a></h5>
                        </div>
                    </div>
                </div>
            </div>

            <!--sticky Header-->
            <div class="sticky-header">
                <div class="auto-container">
                    <div class="outer-box clearfix">
                        <div class="menu-area pull-left clearfix">
                            <nav class="main-menu clearfix">
                                <!--Keep This Empty / Menu will come through Javascript-->
                            </nav>
                        </div>
                        <div class="menu-right-content pull-right ">
                            
                            <div class="support-box">
                                <!--<div class="image"><img src="{{ asset('Front/assets/images/resource/support-1.jpg') }}" alt=""></div>-->
                                <h6>Enquiries</h6>
                                <h5><a href="tel:+9197279-55902">+91 97279-55902</a></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- main-header end -->

         <!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><i class="fas fa-times"></i></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><a href="{{ route('front.contact') }}"><img src="{{ asset('Front/assets/images/logo.jpg') }}" alt="" title=""></a></div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
                <div class="contact-info">
                    <h4>Contact Info</h4>
                    <ul>
                        <li class="text-start">B 221-222, Dev Atelier Near Deer Circle, Beside Annakut Restaurant 100 ft, Prahlad Nagar Rd, Satellite, Ahmedabad, Gujarat 380015</li>
                        <li><a href="tel:+9197279-55902">+91 97279-55902</a></li>
                        <li><a href="egateoverseas@gmail.com">egateoverseas@gmail.com</a></li>
                    </ul>
                </div>
                <div class="social-links">
                    <ul class="clearfix">
                        <li><a href="https://www.facebook.com/egateoverseass"><span class="fab fa-facebook-square"></span></a></li>
                        <li><a href="https://www.instagram.com/egate_overseas/"><span class="fab fa-instagram"></span></a></li>
                        <!--<li><a href="index-2.html"><span class="fab fa-twitter"></span></a></li>-->
                        <!--<li><a href="index-2.html"><span class="fab fa-pinterest-p"></span></a></li>-->
                        <!--<li><a href="index-2.html"><span class="fab fa-youtube"></span></a></li>-->
                    </ul>
                </div>
            </nav>
        </div>
        <!-- End Mobile Menu -->
