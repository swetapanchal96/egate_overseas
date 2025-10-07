@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->metaTitle ?? 'Visa-Detail') )
<meta name="description" content="{{ $meta->metaDescription ?? '' }}">
<meta name="keywords" content="{{ $meta->metaKeyword ?? '' }}">
<meta name="title" content="{{ $meta->metaTitle ?? '' }}">
@endsection

<!-- @section('head')
{!! $meta->head ?? '' !!}
@endsection

@section('body')
    @if(!empty($meta->body))
        <script type="text/javascript">
            {!! $meta->body !!}
        </script>
    @endif
@endsection -->

@section('content')

            <!-- Page Title -->
            <section class="page-title"
                style="background-image: url(Front/assets/images/background/page-title-6.jpg);">
                <div class="auto-container">
                    <div class="content-box clearfix">
                        <div class="title centred">
                            <h6>visa</h6>
                            <h1>{{ $visa->strVisaName }}</h1>
                        </div>
                        <ul class="bread-crumb clearfix">
                            <li><a href="{{ route('frontindex') }}">Home</a></li>
                            <li>Visa</li>
                            <li>{{ $visa->strVisaName }}</li>
                        </ul>
                    </div>
                </div>
            </section>
            <!-- End Page Title -->

            <!-- about-style-six -->
        <section class="about-style-six">
            <div class="auto-container">
                <div class="row clearfix">
                    
                   <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content_block_four">
                            <div class="content-box">
                                <div class="sec-title">
                                    <h2>{{ $visa->strH1Tag ?? $visa->strVisaName }}</h2>
                                </div>
                                <div class="text">
                                    <p>{!! nl2br(e($visa->strDescription)) !!}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <div class="image-box">
                            @if($visa->strPhoto)
                                <figure class="image">
                                    <img src="{{ $visa->strPhoto && file_exists(base_path('../public_html/egate_overseas/uploads/visa/' . $visa->strPhoto)) 
            ? asset('uploads/visa/' . $visa->strPhoto) 
            : asset('assets/images/noimage.png') }}" 
     alt="{{ $visa->strVisaName }}" >
                                </figure>
                            @endif
                        </div>
                    </div>  

                    {{-- Visa Services Section --}}
                    @if($visaServices->count())
                        @foreach($visaServices as $service)
                            <div class="row mb-5">
                                @if($loop->iteration % 2 != 0)
                                    {{-- Odd (1st, 3rd, 5th...) => Photo Left, Description Right --}}
                                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                                        <div class="image-box">
                                            @if($service->strPhoto)
                                                <figure class="image">
                                                    <img src="{{ $service->strPhoto && file_exists(base_path('../public_html/egate_overseas/uploads/visa_services/' . $service->strPhoto)) 
            ? asset('uploads/visa_services/' . $service->strPhoto) 
            : asset('assets/images/noimage.png') }}" 
     alt="{{ $service->strTitle }}" >
                                                </figure>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                                        <div class="content_block_four">
                                            <div class="content-box">
                                                <div class="sec-title">
                                                    <h2>{{ $service->strTitle }}</h2>
                                                </div>
                                                <div class="text">
                                                    <p>{!! nl2br(e($service->strDescription)) !!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    {{-- Even (2nd, 4th, 6th...) => Photo Right, Description Left --}}
                                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                                        <div class="content_block_four">
                                            <div class="content-box">
                                                <div class="sec-title">
                                                    <h2>{{ $service->strTitle }}</h2>
                                                </div>
                                                <div class="text">
                                                    <p>{!! nl2br(e($service->strDescription)) !!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                                        <div class="image-box">
                                            @if($service->strPhoto)
                                                <figure class="image">
                                                    <img src="{{ asset('uploads/visa_services/'.$service->strPhoto) }}" 
                                                        alt="{{ $service->strTitle }}">
                                                </figure>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif


                  <div class="col-lg-12 col-md-12 col-sm-12 content-column mt-2 pt-2 mt-lg-5 pt-lg-5">
                    <div class="content_block_four">
                        <div class="content-box">
                            <div class="sec-title text-center mb-4">
                                <h2>Countries We Offer Visa Services For:</h2>
                            </div>
 <div class="row g-4 justify-content-center">
    @foreach($countries as $key => $country)
        <div class="col-lg-2 col-md-3 col-sm-4 mb-2  col-6">
            <div class="country-card country-click {{ $key == 0 ? 'active' : '' }}" 
                 data-slug="{{ $country->strSlug }}">
                <figure class="image">
                    <img src="{{ $country->strPhoto && file_exists(base_path('../public_html/egate_overseas/country/' . $country->strPhoto)) 
                                ? asset('country/' . $country->strPhoto) 
                                : asset('assets/images/noimage.png') }}" 
                         alt="{{ $country->strCountryName }}">
                </figure>

                <h5>{{ $country->strCountryName }}</h5>
            </div>
        </div>
    @endforeach
</div>

<div id="country-detail-container" class="mt-0 mt-md-5"></div>


                           
                        </div>
                    </div>
                  </div>  
                </div>
            </div>
        </section>
       

@endsection

@section('scripts')
<script>
    $(document).on('click', '.country-click', function(e, isAuto) {
    var slug = $(this).data('slug');

    // Remove active from all, add to clicked
    $('.country-click').removeClass('active');
    $(this).addClass('active');

    // Load details via AJAX
    $.ajax({
        url: "{{ url('/country-detail') }}/" + slug,
        type: "GET",
        dataType: "html",
        success: function (response) {
            $('#country-detail-container').html(response);

            // ✅ Only scroll if NOT auto-load
            if (!isAuto) {
                $('html, body').animate({
                    scrollTop: $("#country-detail-container").offset().top - 100
                }, 500);
            }
        },
        error: function (xhr) {
            console.error("Error:", xhr.responseText);
        }
    });
});

// ✅ Auto-load first country WITHOUT scrolling
$(document).ready(function() {
    var $firstCountry = $(".country-click").first();
    if ($firstCountry.length) {
        $firstCountry.addClass("active").trigger("click", [true]); 
    }
});

    </script>


@endsection
