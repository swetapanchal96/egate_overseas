@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->metaTitle ?? 'Contact-Us') )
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
        <section class="page-title" style="background-image: url(Front/assets/images/background/page-title-8.jpg);">
            <div class="auto-container">
                <div class="content-box clearfix">
                    <div class="title centred">
                        <h6>Get in Touch</h6>
                        <h1>You've Come to The Right Place</h1>
                    </div>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index-2.html">Home</a></li>
                        <li>Contact</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->

        <!-- contact-style-two -->
        <section class="contact-style-two bg-color-1">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content_block_five">
                            <div class="content-box">
                                <div class="sec-title">
                                    <h6>Quick Contact</h6>
                                    <h2>Have Questions? <br />Don't Hesitate to Contact Us</h2>
                                    <!--<p>Please feel free to get in touch with us using the contact form below. We'd love to hear for you welcomed and every pain avoided.</p>-->
                                </div>
                                <div class="inner-box">
                                    <div class="row clearfix">
                                        <div class="col-lg-12 col-md-12 col-sm-12 single-column">
                                            <div class="single-item">
                                                <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-56.png') }}" alt=""></div>
                                                <h4>Location</h4>
                                                <p>B 221-222, Dev Atelier Near Deer Circle, Beside Annakut Restaurant 100 ft, Prahlad Nagar Rd, Satellite, Ahmedabad, Gujarat 380015.</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                                            <div class="single-item">
                                                <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-57.png') }}" alt=""></div>
                                                <h4>Quick Contact</h4>
                                                <ul class="info clearfix">
                                                    <li>
                                                        <h6>Phone:</h6>
                                                        <p><a href="tel:+91 97279-55902">+91 97279-55902</a></p>
                                                    </li>
                                                    <li>
                                                        <h6>Email:</h6>
                                                        <p><a href="egateoverseas@gmail.com">
                                                            egateoverseas@gmail.com</a></p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                                            <div class="single-item">
                                                <div class="icon-box"><img src="{{ asset('Front/assets/images/icons/icon-58.png') }}" alt=""></div>
                                                <h4>Opening Hrs</h4>
                                                <ul class="info clearfix">
                                                    <li>
                                                        <h6>Mon - Sat:</h6>
                                                        <p>10.00 am to 07.00 pm</p>
                                                    </li>
                                                    <!--<li>-->
                                                    <!--    <h6>Satday:</h6>-->
                                                    <!--    <p>10.00 am to 05.00 pm</p>-->
                                                    <!--</li>-->
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div  class="col-lg-6 col-md-12 col-sm-12 form-column">
                        <div class="content_block_six">
                            <div class="content-box">
                                <div class="sec-title">
                                    <h6 class="text-white">Let’s Connect</h6>
                                    <h2 class="text-white">Send Your Message</h2>
                                    <p class="text-white">Please feel free to get in touch with us using the contact form below. </p>
                                </div>
                                <div class="form-inner">
                                    <form method="POST" action="{{ route('frontcontact.submit') }}" id="contact-form" class="default-form">
                                        @csrf
                                        <div class="row clearfix">
                                            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                                <input type="text" name="name" placeholder="Your Name" value="{{ old('name') }}" required>
                                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                                <input type="text" name="mobile" value="{{ old('mobile') }}" required 
                                                    placeholder="Phone Number" maxlength="10"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-lg-12 col-md-6 col-sm-12 form-group">
                                                <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required>
                                                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            
                                            <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                                <textarea name="message" placeholder="Your Message...">{{ old('message') }}</textarea>
                                                @error('message') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <!-- Captcha -->
                                            <div class="col-lg-12 col-md-12 col-sm-12 form-group @error('captcha') has-error @enderror">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="captcha">
                                                        {!! captcha_img() !!}
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-danger reload" id="reload">&#x21bb;</button>
                                                </div>
                                                <input id="captcha" type="text" name="captcha" placeholder="Enter Captcha" required>
                                                @error('captcha') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn">
                                                <button class="cust-btn" type="submit">Submit Now <i class="flaticon-next align-items-center"></i></button>
                                            </div>
                                        </div>
                                    </form> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact-style-two end -->

        <section class="contactinfo-section centred">
            <div class="auto-container">
                <div class="map-inner">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3672.296652750545!2d72.51158247442055!3d23.012877579180554!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e9b2bd5454f97%3A0x3fd23a20b85b1c7f!2sDEV%20Atelier!5e0!3m2!1sen!2sin!4v1756534122944!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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