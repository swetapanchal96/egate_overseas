@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->metaTitle ?? 'About-Us') )
<meta name="description" content="{{ $meta->metaDescription ?? '' }}">
<meta name="keywords" content="{{ $meta->metaKeyword ?? '' }}">
<meta name="title" content="{{ $meta->metaTitle ?? '' }}">
@endsection

 @section('head')
{!! $meta->head ?? '' !!}
@endsection

@section('body')
    @if(!empty($meta->body))
        <script type="text/javascript">
            {!! $meta->body !!}
        </script>
    @endif
@endsection

@section('content')
  



        <!-- Page Title -->
        <section class="page-title" style="background-image: url(Front/assets/images/background/page-title.jpg);">
            <div class="auto-container">
                <div class="content-box clearfix">
                    <div class="title centred">
                        <h6>About Egate</h6>
                        <h1>Trusted Immigration Consultant </h1>
                    </div>
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{ route('frontindex') }}">Home</a></li>
                        
                        <li>About Egate</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->


        <!-- about-section -->
        <section class="about-section">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <div class="image-box">
                            <div class="row clearfix">
                                <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                                    <figure class="image"><img src="{{ asset('Front/assets/images/resource/about-1.jpg') }}" alt=""></figure>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                                    <div class="text-inner">
                                        <div class="shape" style="background-image: url(Front/assets/images/shape/shape-5.png);"></div>
                                        <div class="text">
                                            <h2>9+</h2>
                                            <h6>Years of <br />Experienced</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                                    <figure class="image"><img src="{{ asset('Front/assets/images/resource/about-2.jpg') }}" alt=""></figure>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                                    <figure class="image"><img src="{{ asset('Front/assets/images/resource/about-3.jpg') }}" alt=""></figure>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="sec-title">
                                <h6>About Egate Overseas</h6>
                                <h2>Ahmedabad's premier IELTS coaching center.</h2>
                            </div>
                            <div class="inner">
                                <div class="icon"><img src="{{ asset('Front/assets/images/icons/icon-4.png') }}" alt=""></div>
                                <h6>Get started on your study abroad adventure with</h6>
                                <h3> Rishi Mehta's IELTS classes.</h3>
                            </div>
                            <div class="text">
                                <p>Mr. Rishi Mehta is an Engineer by education but a teacher and counsellor by heart.
                                He is also a Permanent Resident of Canada. From past nine years he has been actively
                                involved in teaching and counselling students to pursue their dream careers abroad.
                                After working with top names in the field of coaching and counselling industry, Rishi Mehta,
                                has paved a way for himself in this segment and gained praise from his students and their parents.
                                Analysing student’s strengths and weaknesses is a key skill that Mr Mehta possesses and according
                                to those he carves a niche path for students to follow. This personalized approach toward students
                                is the reason for him to be popular among them. Since 2016, he has taught and counselled students.</p>
                                
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="lower-text">
                    <p>Not only students but parents also prefer to consult Mr. Rishi Mehta to get the best for their children.
                    Having ground presence in various countries enables him to get the current understanding about situation and
                    guide students accordingly.
                    </p>
                    <p>We provide study abroad and visa consultancy services along with coaching services (IELTS, PTE and Spoken English).</p>
</div>
            </div>
        </section>
        <!-- about-section end -->


        <!-- mission-section -->
        <section class="mission-section" style="background-image: url(Front/assets/images/background/mission-bg.jpg);">
            <div class="auto-container">
                <div class="inner-container" style="background-image: url(Front/assets/images/background/mission-bg-2.jpg);">
                    <div class="tabs-box">
                        <div class="row clearfix">
                            <div class="col-lg-6 col-md-12 col-sm-12 left-column">
                                <div class="left-content centred">
                                    <div class="video-inner d-none d-lg-block">
                                        <a href="https://www.youtube.com/watch?v=nfP5N9Yc72A&amp;t=28s" class="lightbox-image video-btn" data-caption=""><i class="flaticon-play-arrow"></i></a>
                                    </div>
                                    <div class="tab-btn-box">
                                        <ul class="tab-btns tab-buttons clearfix">
                                            <li class="tab-btn active-btn" data-tab="#tab-1"><h4><i class="flaticon-target"></i>Mission</h4></li>
                                            <li class="tab-btn" data-tab="#tab-2"><h4><i class="flaticon-vision"></i>Vision</h4></li>
                                            <li class="tab-btn" data-tab="#tab-3"><h4><i class="flaticon-gems"></i>Values</h4></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 col-sm-12 right-column">
                                <div class="tabs-content">
                                    <div class="tab active-tab" id="tab-1">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="flaticon-target"></i></div>
                                            <h6>Mission Statements</h6>
                                            <h3>Personalized guidance for global career success.</h3>
                                            <p>To empower students by guiding them toward their dream careers abroad through personalized counselling, world-class coaching, and ethical consultancy services. We are committed to analyzing each student’s strengths and aspirations, providing them with a clear, structured pathway to success, and supporting families in making informed decisions about education and opportunities overseas.</p>
                                        </div>
                                    </div>
                                    <div class="tab" id="tab-2">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="flaticon-vision"></i></div>
                                            <h6>Vision Statements</h6>
                                            <h3>Empowering students to achieve dreams abroad</h3>
                                            <p>To be a trusted global leader in study abroad and career counselling by transforming lives through education, mentorship, and integrity. We envision a future where every student, regardless of background, has access to the right guidance, resources, and confidence to achieve their goals and thrive internationally.</p>
                                        </div>
                                    </div>
                                    <div class="tab" id="tab-3">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="flaticon-gems"></i></div>
                                            <h6>Values Statements</h6>
                                            <h3>Dream. Learn. Achieve Abroad.</h3>
                                            <p>We believe in integrity, offering honest and transparent guidance to every student and parent. Our approach is rooted in personalization, recognizing each student’s unique strengths and aspirations while creating a path tailored to their goals. With a strong commitment to excellence, we maintain the highest standards in counselling, coaching, and consultancy services.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- mission-section end -->


    <!-- dream-section -->
         <section class="dream-section pt-5">
            <div class="bg-layer"></div>
            <div class="auto-container">
                <div class="inner-container">
                    <div class="pattern-layer" style="background-image: url(Front/assets/images/shape/shape-4.png);"></div>
                    <div class="row align-items-center clearfix">
                        <div class="col-lg-6 col-md-12 col-sm-12 left-column">
                            <div class="left-content">
                                <div class="sec-title light">
                                    <h6>Reach Your Dream</h6>
                                    <h2>Get the Right Help</h2>
                                </div>
                                <div class="text">
                        <p>We guide you at every step of your journey abroad — from choosing the right course to settling in a new country with confidence.</p>
                        <a href="{{ route('front.contact') }}"><span>More Details</span></a>
                    </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 right-column">
                            <div class="right-content">
                                <ul class="list clearfix">
                                    <li><i class="flaticon-star"></i><a href="index-2.html">Entering & Leaving From Country</a></li>
                                    <li><i class="flaticon-star"></i><a href="index-2.html">Visas</a></li>
                                    <li><i class="flaticon-star"></i><a href="index-2.html">Country Citizenship</a></li>
                                    <li><i class="flaticon-star"></i><a href="index-2.html">Settling In Country</a></li>
                                    <li><i class="flaticon-star"></i><a href="index-2.html">Help & Support</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- dream-section end -->


        <!-- chooseus-section -->
       <section class="chooseus-section bg-color-1 centred">
            <div class="auto-container">
            <div class="sec-title centred">
                <h6>Why Choose Us</h6>
                <h2>Because your dreams deserve expert guidance, personalized care, and global opportunities.</h2>
            </div>
            <div class="inner-content">
            <div class="row clearfix">
                <div class="col-lg-3 col-md-6 col-sm-12 chooseus-block">
                    <div class="chooseus-block-one">
                        <div class="inner-box">
                            <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-5.png') }}" alt=""></div>
                            <h4>Direct Interviews</h4>
                            <p>We connect students with universities and institutions through direct interviews for better opportunities.</p>
                            <!--<a href="index-2.html"><span>Read&nbsp;More</span><i class="flaticon-next"></i></a>-->
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 chooseus-block">
                    <div class="chooseus-block-one">
                        <div class="inner-box">
                            <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-6.png') }}" alt=""></div>
                            <h4>Faster Processing</h4>
                            <p>Our streamlined application and counselling process ensures quicker admissions and visa approvals.</p>
                            <!--<a href="index-2.html"><span>Read&nbsp;More</span><i class="flaticon-next"></i></a>-->
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 chooseus-block">
                    <div class="chooseus-block-one">
                        <div class="inner-box">
                            <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-7.png') }}" alt=""></div>
                            <h4>Visa Assistance</h4>
                            <p>We provide complete visa guidance and documentation support to make your journey smooth.</p>
                            <!--<a href="index-2.html"><span>Read&nbsp;More</span><i class="flaticon-next"></i></a>-->
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 chooseus-block">
                    <div class="chooseus-block-one">
                        <div class="inner-box">
                            <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-8.png') }}" alt=""></div>
                            <h4>Cost-Effective</h4>
                            <p>We offer affordable services with maximum value, ensuring quality guidance within your budget.</p>
                            <!--<a href="index-2.html"><span>Read&nbsp;More</span><i class="flaticon-next"></i></a>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
       </section>

        <!-- chooseus-section end -->


        <!-- funfact-section -->
       <section class="funfact-section alternat-2">
             <div class="outer-container clearfix">
            <div class="funfact-block-one">
            <div class="inner-box">
                <div class="inner">
                    <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-41.png') }}" alt=""></div>
                    <div class="count-outer count-box">
                        <span class="count-text" data-speed="1500" data-stop="2">0</span>
                    </div>
                </div>
                <h4>Offices Worldwide</h4>
                <p>Our presence across countries makes student support accessible anywhere.</p>
            </div>
        </div>
        <div class="funfact-block-one">
            <div class="inner-box">
                <div class="inner">
                    <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-42.png') }}" alt=""></div>
                    <div class="count-outer count-box">
                        <span class="count-text" data-speed="1500" data-stop="15">0</span>
                    </div>
                </div>
                <h4>Team Members</h4>
                <p>A strong team of experts dedicated to guiding every student’s journey.</p>
            </div>
        </div>
        <div class="funfact-block-one">
            <div class="inner-box">
                <div class="inner">
                    <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-43.png') }}" alt=""></div>
                    <div class="count-outer count-box">
                        <span class="count-text" data-speed="1500" data-stop="9.7">0</span><span>K</span>
                    </div>
                </div>
                <h4>Visa Processed</h4>
                <p>Thousands of successful visas processed with a high approval rate.</p>
            </div>
        </div>
        <div class="funfact-block-one">
            <div class="inner-box">
                <div class="inner">
                    <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-44.png') }}" alt=""></div>
                    <div class="count-outer count-box">
                        <span>0</span><span class="count-text" data-speed="1500" data-stop="5">0</span>
                    </div>
                </div>
                <h4>Countries Served</h4>
                <p>We guide students to leading universities across multiple countries worldwide.</p>
            </div>
        </div>
        <div class="funfact-block-one">
            <div class="inner-box">
                <div class="inner">
                    <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-45.png') }}" alt=""></div>
                    <div class="count-outer count-box">
                        <span class="count-text" data-speed="1500" data-stop="99">0</span><span>%</span>
                    </div>
                </div>
                <h4>Satisfied Clients</h4>
                <p>Our students and parents trust us for reliable guidance and results.</p>
            </div>
        </div>
    </div>
</section>

        <!-- funfact-section end -->



@endsection