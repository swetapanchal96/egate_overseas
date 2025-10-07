@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->metaTitle ?? 'PTE') )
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
                        <h6>pte Coaching</h6>
                        <h1>Our Training & Certification</h1>
                    </div>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.html">Home</a></li>
                        <li><a href="#">Coaching</a></li>
                        <li>PTE Coaching</li>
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
                                    <li><a href="{{ route('front.pte') }}" class="current"><span>pte</span> <i
                                                class="flaticon-diagonal-arrow"></i></a></li>
                                    <li><a href="{{ route('front.spoken.english') }}"><span>spoken english</span> <i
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
                                    <h1><span></span>What is PTE?</h1>
                                    <p>The Pearson Test of English (PTE) is a computer-based English language test used
                                        by students and professionals in English-speaking countries like Australia, the
                                        UK, or Canada. It assesses an individual's proficiency in reading, writing,
                                        speaking, and understanding English.</p>
                                </div>
                                <div class="two-column">
                                    <div class="row clearfix">
                                        <div class="col-lg-6 col-md-6 col-sm-12 image-column">
                                            <figure class="image"><img src="{{ asset('Front/assets/images/resource/coaching-13.jpg') }}"
                                                    alt=""></figure>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 text-column">
                                            <div class="text">
                                                <p>The PTE Academic test is divided into three main parts, and the whole
                                                    test takes about 2 hours.</p>
                                                <ul class="list clearfix">
                                                    <li>Speaking & Writing</li>
                                                    <li>Reading</li>
                                                    <li>Listening</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-two">
                                <div class="upper-text">
                                    <h2>Speaking & Writing </h2>
                                    <p>This segment evaluates the examinees' speech and writing skills and lasts around
                                        77 to 93 minutes. It includes eight distinct tasks, some like:</p>
                                </div>

                                <ul class="points">
                                    <li><i class="fas fa-check "></i> Introduction of the Self</li>
                                    <li><i class="fas fa-check mb-3"></i> Read the sentence aloud and repeat it. </li>
                                    <li><i class="fas fa-check "></i> Explain the image</li>
                                    <li><i class="fas fa-check mb-3"></i> Retell the Lecture</li>
                                    <li><i class="fas fa-check mb-3"></i>Respond to a Brief Question, and </li>
                                    <li><i class="fas fa-check "></i>Write an Essay Summarising the Text </li>
                                </ul>
                            </div>
                            
                           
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
                                    <h2>Reading </h2>
                                    <p>This about 32–40 minute segment evaluates the examinees' understanding of
                                        instructions.
                                        It consists of five different tasks, which are as follows: </p>
                                </div>
                                <ul class="points">
                                    <li><i class="fas fa-check "></i>Multiple Choice, Select Just One Option</li>
                                    <li><i class="fas fa-check "></i> Multiple Choice, Select Several Answers</li>
                                    <li><i class="fas fa-check "></i>Rearrange the paragraphs </li>
                                    <li><i class="fas fa-check "></i>Reading: Complete the Missing words </li>
                                    <li><i class="fas fa-check "></i>Writing and Reading: Complete the Blanks</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-md-12 image-column">
                            <figure class="image"><img src="{{ asset('Front/assets/images/reading.png') }}"
                                alt=""></figure>
                    </div>
                </div>
            </div>
        </section>

        <!-- listening -->
        <section class="mb-5">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-md-12 image-column">
                        <figure class="image"><img src="{{ asset('Front/assets/images/listening.png') }}"
                            alt=""></figure>
                </div>
                    <div class="col-lg-6 col-md-12 col-md-12 content-side">
                        <div class="coaching-details-content">
                            <div class="content-four">
                                <div class="upper-text">
                                    <h2>Listening </h2>
                                    <p>The examinees' understanding of spoken English is evaluated in this 45–57 minute
                                        portion. Test-takers must pay close attention to the audio and retain what they
                                        hear. It consists of eight different challenges. </p>
                                </div>
                                <ul class="points">
                                    <li><i class="fas fa-check "></i>Summarise the Spoken Words</li>
                                    <li><i class="fas fa-check "></i>Multiple-choice, multiple-answer </li>
                                    <li><i class="fas fa-check "></i>Fill in the blanks</li>
                                    <li><i class="fas fa-check "></i>Point out the Correct Answer</li>
                                    <li><i class="fas fa-check "></i>Multiple-choice, single-answer</li>
                                    <li><i class="fas fa-check "></i>Pick Absent Word Emphasis Inaccurate Phrases</li>
                                    <li><i class="fas fa-check mb-3"></i>Write with dictation.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>


        <section class="mb-5">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-md-12 content-side">
                        <div class="coaching-details-content">
                            <div class="content-three">
                                <div class="upper-text">
                                    <h2>PTE types include: </h2>
                                    <h4>PTE Academic:-</h4>
                                    <p class="mb-2">PTE's standard version, which is utilised for professional
                                        certifications and university admissions.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-md-12 content-side">
                        <div class="coaching-details-content">
                            <div class="content-four">
                                <div class="upper-text">
                                    <h2>PTE Academic UKVI:</h2>
                                    <p>This is the PTE Academic exam in the UK Visas and Immigration (UKVI) format. It
                                        satisfies particular conditions for UK visa applications, it is necessary for
                                        some visa categories and is given at authorised testing facilities.</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Egate overseas -->
        <section class="mb-5">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-md-12 content-side">
                        <div class="coaching-details-content">
                            <div class="content-four">
                                <div class="upper-text">
                                    <h2>Why Choose Egate Overseas ?</h2>

                                </div>
                                <ul class="points">
                                    <li><i class="fas fa-check "></i>The majority of our pupils receive excellent PTE
                                        scores.</li>
                                    <li><i class="fas fa-check "></i>Superior instructional aids</li>
                                    <li><i class="fas fa-check "></i>Direct imports of study materials from Pearson PTE.
                                    </li>
                                    <li><i class="fas fa-check "></i>A suitable setting for learning. Great facilities;
                                        helpful and kind employees; reasonable prices. </li>
                                    <li><i class="fas fa-check "></i>Continual exercises to address linguistic
                                        difficulties</li>
                                    <li><i class="fas fa-check "></i>Regular mock-ups </li>
                                    <!-- <li><i class="fas fa-check "></i>Write with dictation.</li> -->
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-md-12 image-column">
                            <figure class="image"><img src="{{ asset('Front/assets/images/egate.png') }}"
                                alt=""></figure>
                    </div>
                </div>
            </div>
        </section>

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
                            <input type="hidden" name="course" value="PTE">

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