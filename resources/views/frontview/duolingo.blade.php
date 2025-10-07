@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->metaTitle ?? 'Duolingo') )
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
                        <h6>Duolingo Coaching</h6>
                        <h1>Our Training & Certification</h1>
                    </div>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.html">Home</a></li>
                        <li><a href="#">Coaching</a></li>
                        <li>Duolingo Coaching</li>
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
                                    <li><a href="{{ route('front.duolingo') }}" class="current"><span>duolingo</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                    <li><a href="{{ route('front.pte') }}" ><span>pte</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                    <li><a href="{{ route('front.spoken.english') }}"><span>spoken english</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                </ul>
                            </div>
                            
                            <div class="sidebar-widget sidebar-banner">
                                <div class="inner-box" style="background-image: url(FRont/assets/images/resource/sidebar-1.jpg);">
                                    <div class="bg-layer"></div>
                                    <figure class="image-layer"><img src="{{ asset('Front/assets/images/resource/sidebar-1.png') }}" alt=""></figure>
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
                                        <a href="#register" class="theme-btn btn-one">Make an Appointment<i class="flaticon-next"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                        <div class="coaching-details-content">
                            <div class="content-one">
                                <div class="upper-text">
                                    <h2><span></span>What is Duolingo? </h2>
                                    <p>The purpose of the online Duolingo English Test is to evaluate non-native speakers' language abilities. It was created by Duolingo, a business well-known for its well-liked language-learning application. The exam serves a number of operations, such as jobs and academic admissions. </p>
                                </div>
                            </div>
                            <div class="content-two">
                                <div class="upper-text">
                                    <h4>Who can give Duolingo?</h4>
                                    <p>Students: Submitting applications to schools and universities that accept the exam.</p>
                                </div>
                                
                            </div>
                            <div class="content-three">
                                <div class="upper-text">
                                    <h2>Exam Pattern:</h2>
                                    <p>Progressive Examination: </p>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>The exam is computer-adaptive, which means that it changes the level of difficulty of the questions according to the test-taker's answers.</li>
                                        <li><i class="fas fa-check"></i>There are several different kinds of questions on the test, including:</li>
                                        <li><i class="fas fa-check"></i>Listening: Recognising spoken English.</li>
                                        <li><i class="fas fa-check"></i>Reading: The ability to understand and evaluate written material.</li>
                                        <li><i class="fas fa-check"></i>Writing: Creating written answers to exercises.</li>
                                        <li><i class="fas fa-check"></i>Speaking: Answering questions aloud and with proper pronunciation. </li>
                                    </ul>
                                    <p>Test Length: Usually, the test lasts one hour. </p>
                                </div>
                                
                            </div>
                            <div class="content-four">
                                <div class="upper-text">
                                    <h2>Pattern of Testing: </h2>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>10 to 160 is the range of scores on the Duolingo English Test. </li>
                                        <li><i class="fas fa-check"></i>The test's combined reading, writing, speaking, and listening components serve as its foundation. </li>
                                        <li><i class="fas fa-check"></i>There are test variants that offer sub scores for various ability. </li>
                                    </ul>
                                </div>
                                <div class="upper-text">
                                    <h2>Results: </h2>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>Typically, test results are accessible 48 hours after the exam is finished.</li>
                                        <li><i class="fas fa-check"></i>The Duolingo English Test account allows users to view their results online. When test results are available, test-takers are notified by email. </li>
                                        
                                    </ul>
                                </div>
                                <!-- <h2 class="">"Generally speaking, Duolingo English Test results are valid for two years after the test date."</h2> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- coaching-details end -->
        <section>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-8 mx-auto col-md-12 col-md-12 content-side">
                        <div class="coaching-details-content">
                            <div class="content-three text-center">
                                <h2 class="">"Generally speaking, Duolingo English Test results are valid for two years after the test date."</h2>
                            </div>
                        </div>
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
                            <input type="hidden" name="course" value="DUOLINGO">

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



