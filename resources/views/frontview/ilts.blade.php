@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->metaTitle ?? 'ILTS') )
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
                        <h6>IELTS Coaching</h6>
                        <h1>Our Training & Certification</h1>
                    </div>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.html">Home</a></li>
                        <li><a href="#">Coaching</a></li>
                        <li>IELTS Coaching</li>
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
                                    <li><a href="{{ route('front.ilts') }}" class="current"><span>ielts</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                    <li><a href="{{ route('front.duolingo') }}"><span>duolingo</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                    <li><a href="{{ route('front.pte') }}" ><span>pte</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                    <li><a href="{{ route('front.spoken.english') }}"><span>spoken english</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                </ul>
                            </div>
                            
                            <div class="sidebar-widget sidebar-banner">
                                <div class="inner-box" style="background-image: url(Front/assets/images/resource/sidebar-1.jpg);">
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
                                    <h2><span></span> IELTS</h2>
                                    <p class="mb-2">International English Language Testing System popularly known as IELTS is an English Language Test. It is a test conducted by two bodies IDP Australia and British Council. Students are free to select from any one of the two. In India, at present, only IDP Australia conducts the tests.</p>
                                    <p class="mb-2">IELTS is accepted worldwide for almost all the study, work and PR programs.</p>
                                    <p class="mb-2">Minimum age to appear for IELTS is 16 years while there is no upper age limit to appear. </p>
                                    <p class="mb-2">The score is valid for 2 years from the date of Test. </p>
                                </div>    
                            </div>
                            <div class="content-two">
                                <div class="upper-text">
                                    <h2>It is available in two variants:</h2>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>IELTS General Training : For aspirants wishing to work or settle abroad.</li>
                                        <li><i class="fas fa-check"></i>IELTS Academic : Taken by students who wish to study abroad</li>
                                    </ul>
                                    <p class="mt-3 mb-2">Both the variants have four modules Listening, Reading, Writing and Speaking. However, Reading and Writing modules have difference in Academic and General Training. </p>
                                    <p>Each module is assigned a band score from 1 to 9. Also there is an overall band score assigned to the test taker which is an average of individual four module bands. </p>
                                    <p class="mt-2">There are two ways in which this exam can be appeared for:</p>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>Pen Paper based</li>
                                        <li><i class="fas fa-check"></i>Computer Delivered </li>
                                    </ul>
                                    <p class="mt-2 mb-2">The exam can be booked from its website. It is conducted in major cities across India.</p>
                                    <p class="mb-2">The result for Pen Paper based test is available in 7 to 13 days while for Computer Delivered within 2 to 3 days. </p>
                                    <p>A mark sheet of IELTS is also known as test Report Form (TRF).</p>
                                    <p class="mt-2">IELTS for UKVI (UK Visas and Immigration) is a particular form of IELTS specifically for applicants who want to study, work or settle in the UK.</p>
                                </div>
                                
                            </div>
                            <!-- <div class="content-three">
                                <div class="upper-text">
                                    <h2>IELTS UKVI has three types of tests:</h2>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>IELTS for UKVI Academic: For those applying for degree-level studies, professional registration, or Tier 4 (General) student visas.</li>
                                        <li><i class="fas fa-check"></i>IELTS for UKVI General Training: For those applying to work, train, or study below degree level. </li>
                                        <li><i class="fas fa-check"></i>IELTS for UKVI Life Skills: For those applying for family visas, settlement, or citizenship.  </li>
                                    </ul>
                                    <p class="mt-2">It is not compulsory for students willing to study in the UK to appear for IELTS for UKVI Academic version as appearing for normal IELTS is valid in the UK. </p>
                                </div>
                                
                            </div> -->
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- coaching-details end -->

        <!-- reading -->
        <section class="mb-5">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-md-12 content-side">
                        <div class="coaching-details-content">
                            <div class="content-three">
                                <div class="upper-text">
                                    <h2>IELTS UKVI has three types of tests:</h2>
                                    <ul class="points">
                                        <li><i class="fas fa-check"></i>IELTS for UKVI Academic: For those applying for degree-level studies, professional registration, or Tier 4 (General) student visas.</li>
                                        <li><i class="fas fa-check"></i>IELTS for UKVI General Training: For those applying to work, train, or study below degree level. </li>
                                        <li><i class="fas fa-check"></i>IELTS for UKVI Life Skills: For those applying for family visas, settlement, or citizenship.  </li>
                                    </ul>
                                    <p class="mt-2">It is not compulsory for students willing to study in the UK to appear for IELTS for UKVI Academic version as appearing for normal IELTS is valid in the UK. </p>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-md-12 image-column">
                            <figure class="image"><img src="{{ asset('Front/assets/images/ielts.jpg') }}"
                                alt=""></figure>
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
                            <input type="hidden" name="course" value="IELTS">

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