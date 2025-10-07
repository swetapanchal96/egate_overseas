{{-- Country Intro --}}
{{-- Q&A Section --}}
<section class="about-style-six">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                <div class="content_block_four">
                    <div class="content-box">
                        <div class="sec-title">
                            <h1>{{ $country->strCountryName }}</h1>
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

{{-- Description Section --}}
<section class="about-style-six">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                <div class="content_block_four">
                    <div class="content-box">
                        <div class="sec-title">
                            <h2>{{ $country->strH1Tag }}</h2>
                        </div>

                        <div class="inner-box">
                            <div class="row clearfix">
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

<!--<section class="about-style-six">-->
<!--    <div class="auto-container">-->
<!--        <div class="row clearfix">-->
<!--            <div class="col-lg-12 col-md-12 col-sm-12 content-column">-->
<!--                <div class="content_block_four">-->
<!--                    <div class="content-box">-->
<!--                        <div class="sec-title">-->
<!--                            <h6>{{ $country->strCountryName }}</h6>-->
<!--                            <h2>Why {{ $country->strCountryName }}?</h2>-->
<!--                        </div>-->

<!--                        <div class="inner-box">-->
<!--                            <div class="row clearfix">-->
<!--                                <div class="col-12">-->
<!--                                    {{-- Country Description (HTML safe) --}}-->
<!--                                    {!! $country->strDescription !!}-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->


<!--@if(!empty($country->intakes))-->
<!--<section class="about-style-six">-->
<!--    <div class="auto-container">-->
<!--        <div class="sec-title">-->
<!--            <h2>Intakes Offered:</h2>-->
<!--        </div>-->
<!--        <ul class="list-style-two">-->
<!--            @foreach(json_decode($country->intakes) as $intake)-->
<!--                <li>{{ $intake }}</li>-->
<!--            @endforeach-->
<!--        </ul>-->
<!--    </div>-->
<!--</section>-->
<!--@endif-->


<!--@if(!empty($country->qualifications))-->
<!--<section class="about-style-six">-->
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
<!--<section class="about-style-six">-->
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



{{-- Services Section --}}
@if($services->count() > 0)
<section class="about-style-six">
    <div class="auto-container">
        <div class="row clearfix">
            @foreach($services as $service)
                @if(!empty($service->strPhoto))
                    {{-- With Photo: Text Left, Photo Right --}}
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
                    {{-- No Photo: Full Width --}}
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


