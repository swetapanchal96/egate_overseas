@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->strMetaTitle ?? 'Country-detail') )
<meta name="description" content="{{ $meta->strMetaDescription ?? '' }}">
<meta name="keywords" content="{{ $meta->strMetaKeyword ?? '' }}">
<meta name="title" content="{{ $meta->strMetaTitle ?? '' }}">
@endsection

<!-- @section('head')-->
<!--{!! $meta->strHead ?? '' !!}-->
<!--@endsection-->

<!--@section('body')-->
<!--    @if(!empty($meta->strFooter))-->
<!--        <script type="text/javascript">-->
<!--            {!! $meta->strFooter !!}-->
<!--        </script>-->
<!--    @endif-->
<!--@endsection -->

@section('content')

            <!-- Page Title -->
            <section class="page-title"
                style="background-image: url(Front/assets/images/background/page-title-6.jpg);">
                <div class="auto-container">
                    <div class="content-box clearfix">
                        <div class="title centred">
                            <!--<h6>{{ $country->strCountryName }}</h6>-->
                            <h1>Immigrate to {{ $country->strCountryName }}</h1>
                        </div>
                        <ul class="bread-crumb clearfix">
                            <li><a href="index-2.html">Home</a></li>
                            <li>Countries</li>
                            <li>{{ $country->strCountryName }}</li>
                        </ul>
                    </div>
                </div>
            </section>
            <!-- End Page Title -->
            
        <!--    <section class="about-style-six">-->
        <!--    <div class="auto-container">-->
        <!--        <div class="row clearfix">-->
                   
        <!--            <div class="col-lg-12 col-md-12 col-sm-12 content-column">-->
        <!--                <div class="content_block_four">-->
        <!--                    <div class="content-box">-->
        <!--                        <div class="sec-title">-->
        <!--                            <h1>{{ $country->strCountryName }}</h1>-->
        <!--                            <h2>Why {{ $country->strCountryName }}?</h2>-->
        <!--                        </div>-->
                               
        <!--                        <div class="inner-box">-->
        <!--                            <div class="row clearfix">-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">-->
                                               
        <!--                                        <h4>High-Quality Education</h4>-->
        <!--                                        <p>Canada is home to globally ranked universities and colleges known for research excellence and practical learning.</p>-->
        <!--                                        <p>Degrees and diplomas are internationally recognized.</p>-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">-->
        <!--                                        <h4>Affordable Education and Living Costs</h4>-->
        <!--                                        <p>Tuition fees are generally lower compared to countries like the USA, UK, and Australia.</p>-->
        <!--                                        <p>Various scholarships and work opportunities help offset expenses.</p>-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">-->
        <!--                                        <h4>Work Opportunities While Studying</h4>-->
        <!--                                        <p>Students can work up to 20 hours per week during academic sessions and full-time during breaks.</p>-->
        <!--                                        <p>Co-op programs offer paid, hands-on work experience related to the student’s field of study.</p>-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">-->
        <!--                                        <h4>Post-Graduation Work Permit (PGWP)</h4>-->
        <!--                                        <p>After completing studies, eligible graduates can work in Canada for up to three years, gaining valuable experience.</p>-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">-->
        <!--                                        <h4>Pathway to Permanent Residency</h4>-->
        <!--                                        <p>Many programs and provincial nominee pathways allow international graduates to apply for PR.</p>-->
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">-->
        <!--                                        <h4>Multicultural and Inclusive Society</h4>-->
        <!--                                        <p>Canada is welcoming, safe, and highly diverse, helping students adapt quickly.</p>-->
                                                
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">-->
        <!--                                        <h4>Safe and Peaceful Environment</h4>-->
        <!--                                        <p>Ranked among the safest countries in the world with low crime rates.</p>-->
                                                
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">-->
        <!--                                        <h4>Quality of Life</h4>-->
        <!--                                        <p>Excellent healthcare, public services, and living standards.</p>-->
                                                
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">-->
        <!--                                        <h4>Research and Innovation Opportunities</h4>-->
        <!--                                        <p>Strong focus on cutting-edge research in areas like AI, biotechnology, environmental science, and engineering.</p>-->
                                                
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                                <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">-->
        <!--                                    <div class="single-item wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">-->
        <!--                                        <h4>Language Advantages</h4>-->
        <!--                                        <p>Canada is bilingual (English and French), giving students the opportunity to improve language skills in both.</p>-->
                                                
        <!--                                    </div>-->
        <!--                                </div>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        <section class="about-style-six">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                        <div class="content_block_four">
                            <div class="content-box">
                                <div class="sec-title">
                                    <!--<h1>{{ $country->strCountryName }}</h1>-->
                                    <h2>Why {{ $country->strCountryName }}?</h2>
                                </div>
        
                                <div class="inner-box">
                                    <div class="row clearfix">
                                        @foreach($queAns as $key => $item)
                                            <div class="col-lg-6 col-md-6 col-sm-12 single-column mb-3">
                                                <div class="single-item wow fadeInUp animated" 
                                                     data-wow-delay="{{ $key * 300 }}ms" 
                                                     data-wow-duration="1500ms">
                                                    <h4>{{ $item->question }}</h4>
                                                    <p>{!! $item->answer !!}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
        
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


            <!-- about-style-six -->
        <section class="about-style-six">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                <div class="content_block_four">
                    <div class="content-box">
                        <div class="sec-title">
                            <!--<h1>{{ $country->strCountryName }}</h1>-->
                            <h2>{{ $country->strH1Tag}}</h2>
                        </div>

                        <div class="inner-box">
                            <div class="row clearfix">
                                {{-- Country Description (with HTML from DB) --}}
                                <div class="col-lg-12">
                                    {!! $country->strDescription !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Intakes --}}
<!--@if(!empty($country->intakes))-->
<!--<section class="about-style-six">-->
<!--    <div class="auto-container">-->
<!--        <div class="sec-title">-->
<!--            <h2>Intakes Offered:</h2>-->
<!--        </div>-->
<!--        <ul>-->
<!--            @foreach(json_decode($country->intakes) as $intake)-->
<!--                <li>{{ $intake }}</li>-->
<!--            @endforeach-->
<!--        </ul>-->
<!--    </div>-->
<!--</section>-->
<!--@endif-->

{{-- Qualifications --}}
<!--@if(!empty($country->qualifications))-->
<!--<section>-->
<!--    <div class="auto-container mt-2">-->
<!--        <div class="sec-title">-->
<!--            <h2>Qualifications for Entry:</h2>-->
<!--        </div>-->
<!--        <div class="table-responsive">-->
<!--            {!! $country->qualifications !!}-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->
<!--@endif-->

<!--@if(!empty($country->costs))-->
<!--<section>-->
<!--    <div class="auto-container mt-2">-->
<!--        <div class="sec-title">-->
<!--            <h2>The Average Cost of Studying:</h2>-->
<!--        </div>-->
<!--        <div class="table-responsive">-->
<!--            {!! $country->costs !!}-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->
<!--@endif-->

         <!-- The average cost of studying end -->


         <!-- about-style-six -->
        @if($services->count() > 0)
<section class="about-style-six">
    <div class="auto-container">
        <div class="row clearfix">
            @foreach($services as $service)
                @if(!empty($service->strPhoto))
                    {{-- With Photo: Left text, Right image --}}
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content_block_four">
                            <div class="content-box">
                                <div class="sec-title">
                                    <h2>{{ $service->strTitle }}</h2>
                                </div>
                                <div class="text">
                                    <p>{!! $service->strDescription !!}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <div class="image-box">
                            <figure class="image">
                                <img src="{{ asset('countryservices/'.$service->strPhoto) }}" 
                                     alt="{{ $service->strTitle }}">
                            </figure>
                        </div>
                    </div>
                @else
                    {{-- Without Photo: Full width --}}
                    <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                        <div class="content_block_four">
                            <div class="content-box text-center">
                                <div class="sec-title">
                                    <h2>{{ $service->strTitle }}</h2>
                                </div>
                                <div class="text">
                                    <p>{!! $service->strDescription !!}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>  
    </div>
</section>
@endif


                <!-- about-style-six end -->

@endsection