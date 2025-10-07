@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->metaTitle ?? 'Spoken-English') )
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
        <section class="page-title" style="background-image: url(Front/assets/images/background/page-title-4.jpg);">
            <div class="auto-container">
                <div class="content-box clearfix">
                    <div class="title centred">
                        <h6>Spoken English Coaching</h6>
                        <h1>Our Training & Certification</h1>
                    </div>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.html">Home</a></li>
                        <li><a href="#">Coaching</a></li>
                        <li>Spoken English Coaching</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->

        <!-- coaching-details -->
        <section class="coaching-details pb-2">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <div class="coaching-sidebar default-sidebar">
                            <div class="sidebar-widget category-widget">
                                <ul class="category-list clearfix">
                                    <li><a href="{{ route('front.ilts') }}"><span>ielts</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                    <li><a href="{{ route('front.duolingo') }}"><span>duolingo</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                    <li><a href="{{ route('front.pte') }}" ><span>pte</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                    <li><a href="{{ route('front.spoken.english') }}" class="current"><span>spoken english</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                </ul>
                            </div>

                            <div class="sidebar-widget sidebar-banner">
                                <div class="inner-box"
                                    style="background-image: url(Front/assets/images/resource/sidebar-1.jpg);">
                                    <div class="bg-layer"></div>
                                    <figure class="image-layer"><img src="{{ asset('Front/assets/images/resource/sidebar-1.png') }}" alt="">
                                    </figure>
                                    <div class="upper-box">
                                        <h6>Planning to</h6>
                                        <h2>Study <br />in Abroad</h2>
                                        <ul class="list clearfix">
                                            <li>World Class Institution</li>
                                            <li>Quality Education</li>
                                            <li>Affordable Fees</li>
                                        </ul>
                                    </div>
                                    <div class="lower-box">
                                        <p>* Terms & Conditions</p>
                                        <a href="#register" class="theme-btn btn-one">Make an Appointment<i
                                                class="flaticon-next"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                        <div class="coaching-details-content">
                            <div class="content-one">
                                <div class="upper-text">
                                    <h2><span></span> Basic/Spoken English</h2>
                                    <p>Basic/Spoken English is learnt to get a simplified basic version of the English
                                        language that is used for everyday verbal communication. It works on widely used
                                        vocabulary, simple phrases, and basic grammatical principles to help beginners
                                        express themselves and understand others more simply. This course of English
                                        helps remove complex vocabulary and difficult grammar, making it simpler for
                                        students to gain confidence in speaking. Basic English is important in everyday
                                        settings such as greetings, asking questions, providing directions, and making
                                        requests. It serves as the foundation for increasing fluency and progressively
                                        moving on to more complicated levels of the language.</p>
                                </div>


                            </div>
                            <div class="content-two">
                                <div class="upper-text">
                                    <h2>Spoken English should be learnt by: </h2>
                                    <h4>Beginners in English:-</h4>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>Those who are just starting to learn the
                                            language.</li>
                                        <li><i class="fas fa-check"></i>School and college students should learn spoken
                                            English to build a strong foundation for academic and career success. </li>
                                        <li><i class="fas fa-check"></i>Job seekers, especially those in fields where
                                            basic communication skills are required, should learn spoken English. </li>
                                        <li><i class="fas fa-check"></i>Travelers should learn spoken English to
                                            communicate easily in English-speaking countries or with international
                                            visitors. </li>
                                    </ul>
                                </div>
                                <div class="upper-text">
                                    <h4>Housewives or homemakers:-</h4>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>Who want to become more confident in social or
                                            public settings.</li>
                                        <li><i class="fas fa-check"></i>Shopkeepers and small business owners should
                                            learn spoken English to deal with customers and improve their business.
                                        </li>
                                    </ul>
                                </div>
                                <div class="upper-text">
                                    <h4>Immigrants or new residents:-</h4>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>Who need to adapt to an English-speaking
                                            environment.</li>
                                        <li><i class="fas fa-check"></i>Professionals with limited English exposure
                                            should learn spoken English to improve workplace communication. </li>
                                        <li><i class="fas fa-check"></i>For anyone who wants to improve their confidence
                                            by speaking and interacting with others in English.</li>
                                    </ul>
                                </div>

                            </div>
                            <!-- <div class="content-three">
                                <div class="upper-text">
                                    <h2>Why growing demand?</h2>
                                    <p>Nowadays the acceptance of English language has become widespread. Even in India, one of the official languages is English. Hence, it is no more a luxury or hobby to learn English but it is slowly becoming a necessity.</p>
                                    <p>In order to be updated and stay relevant in modern times, knowledge of English language is a must.</p>
                                    <p>At workplaces, right from using computers to meetings with clients, every time English plays a handy role. </p>
                                    <p>Service industry has now crossed borders and become international. In fields like IT, BPO, KPO, Travelling etc there is a common connection of English for communication. </p>
                                </div>
                                
                            </div>     -->
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- coaching-details end -->

        <!-- listening -->
        <section class="mb-5">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-md-12 content-side">
                        <div class="coaching-details-content">
                            <div class="content-three">
                                <div class="upper-text">
                                    <h2>Why growing demand?</h2>
                                    <p class="mb-3">Nowadays the acceptance of English language has become widespread. Even in India,
                                        one of the official languages is English. Hence, it is no more a luxury or hobby
                                        to learn English but it is slowly becoming a necessity.</p>
                                    <p class="mb-3">In order to be updated and stay relevant in modern times, knowledge of English
                                        language is a must.</p>
                                    <p class="mb-3">At workplaces, right from using computers to meetings with clients, every time
                                        English plays a handy role. </p>
                                    <p class="mb-3">Service industry has now crossed borders and become international. In fields like
                                        IT, BPO, KPO, Travelling etc there is a common connection of English for
                                        communication. </p>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-md-12 image-column">
                        <figure class="image"><img src="{{ asset('Front/assets/images/spoken.png') }}" alt=""></figure>
                    </div>
                    

                </div>
            </div>
        </section>

        <!-- registration form -->
        <section id="register">
            <div class="container container-custom">
                <div class="row">
                    <!-- Left Heading Section -->
                    <div class="col-lg-4">
                        <div>
                            <div class="form-title">COACHING Registration</div>
                            <!-- <div class="form-subtitle">Registration</div> -->
                            <div class="form-description">
                                Fill these inquiry form to know more about<br>
                                Fee & Batch Timing Structure
                            </div>
                            <div class="dots">
                                <span class="dot1"></span>
                                <span class="dot2"></span>
                                <span class="dot3"></span>
                            </div>
                        </div>
                    </div>
                    <!-- Right Form Section -->
                    <div class="col-lg-8">
                        <form action="{{ route('frontcontact.submit') }}" method="POST" id="registrationForm">
                            @csrf
                            <input type="hidden" name="course" value="SPOKEN-ENGLISH">

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Name <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="name" id="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone <span class="required">*</span></label>
                                    <input type="tel" class="form-control" name="mobile" id="phone" 
                                        required pattern="[0-9]{10}" maxlength="10"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10)"
                                        title="Enter exactly 10 digits">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-12">
                                    <label for="email" class="form-label">Email <span class="required">*</span></label>
                                    <input type="email" class="form-control" name="email" id="email" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message<span class="required">*</span></label>
                                <textarea class="form-control" name="message" id="message" rows="3"></textarea>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6 @error('captcha') has-error @enderror">
                                    <div class="d-flex align-items-center ">
                                        <div class="captcha">{!! captcha_img() !!}</div>
                                        <button type="button" class="btn btn-sm btn-danger reload" id="reload">&#x21bb;</button>
                                    </div>
                                    <input id="captcha" class="form-control" type="text" name="captcha" placeholder="Enter Captcha" required>
                                    @error('captcha') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-start">
                                <button type="submit" class="btn btn-custom">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>



@endsection

@section('scripts')
   <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('reload').addEventListener('click', function () {
            fetch('{{ route('refresh.captcha') }}')
                .then(response => response.json())
                .then(data => {
                    document.querySelector('.captcha').innerHTML = data.captcha;
                });
        });
    });
</script>
@endsection