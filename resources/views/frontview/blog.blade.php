@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->metaTitle ?? 'Blogs') )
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
            <section class="page-title"
                style="background-image: url(Front/assets/images/background/page-title-7.jpg);">
                <div class="auto-container">
                    <div class="content-box clearfix">
                        <div class="title centred">
                            <h6>News & Updates</h6>
                            <h1>Find Out The Latest Insights</h1>
                        </div>
                        <ul class="bread-crumb clearfix">
                            <li><a href="index.html">Home</a></li>
                            <li><a href="blog.html">Blog</a></li>
                            
                        </ul>
                    </div>
                </div>
            </section>
            <!-- End Page Title -->

            <!-- news-section -->
        <section class="news-section style-two blog-two-column">
            <div class="auto-container">
                <div class="row clearfix">
                    @foreach($blogs as $blog)
                        <div class="col-lg-6 col-md-12 col-sm-12 news-block">
                            <div class="news-block-one">
                                <div class="inner-box">
                                    <div class="image-box">
                                        {{-- Format date => "14 Oct" --}}
                                        <h2>{{ \Carbon\Carbon::parse($blog->created_at)->format('d') }}
                                            <span>{{ \Carbon\Carbon::parse($blog->created_at)->format('F') }}</span>
                                        </h2>

                                        {{-- Blog Image --}}
                                        <figure class="image">
                                            <a href="{{ route('front.blog.details', $blog->strSlug) }}">
                                                 <img src="{{ $blog->strBlogImage && file_exists(base_path('../public_html/egate_overseas/uploads/blog/' . $blog->strBlogImage)) 
                                                ? asset('uploads/blog/' . $blog->strBlogImage) 
                                                : asset('assets/images/noimage.png') }}" 
                                         alt="{{ $blog->strBlogTitle }}">

                                            </a>
                                        </figure>
                                    </div>

                                    <div class="lower-content">
                                        <p>Article: CIC NEWS</p>
                                        {{-- Title --}}
                                        <h4>
                                            <a href="{{ route('front.blog.details', $blog->strSlug) }}"
                                               style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
                                                      overflow: hidden; text-overflow: ellipsis; line-height: 1.4em; max-height: 2.8em;">
                                                {{ $blog->strBlogTitle }}
                                            </a>

                                        </h4>

                                        {{-- Short Description (limit 100 chars) --}}
                                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->strBlogDescription), 100) }}</p>

                                        <div class="lower-box clearfix">
                                            <div class="link pull-left">
                                                <a href="{{ route('front.blog.details', $blog->strSlug) }}"><span>Read More</span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach 
                    
                    {{-- Static Blog Entries (Commented Out) --}}                               

   
                    <!-- <div class="col-lg-6 col-md-12 col-sm-12 news-block">
                        <div class="news-block-one">
                            <div class="inner-box">
                                <div class="image-box">
                                    <h2>05<span>Oct</span></h2>
                                    <figure class="image"><a href="blog-details.html"><img src="{{ asset('Front/assets/images/news/news-8.jpg') }}" alt=""></a></figure>
                                </div>
                                <div class="lower-content">
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('Front/assets/images/news/author-2.jpg') }}" alt=""></figure>
                                        <h6><a href="blog-details.html">Resident Visa</a></h6>
                                        <span>Post By: Layla Madison</span>
                                    </div>
                                    <h4><a href="blog-details.html">Benefits of Being a Permnent Resident in Canada</a></h4>
                                    <p>Foresee the pain and trouble that bound ensue equal blame belongs...</p>
                                    <div class="lower-box clearfix">
                                        <div class="link pull-left"><a href="blog-details.html"><span>REad More</span></a></div>
                                        <ul class="info clearfix pull-right">
                                            <li><i class="far fa-heart"></i><a href="blog-details.html">03</a></li>
                                            <li><i class="far fa-comment"></i><a href="blog-details.html">12</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 news-block">
                        <div class="news-block-one">
                            <div class="inner-box">
                                <div class="image-box">
                                    <h2>26<span>Sep</span></h2>
                                    <figure class="image"><a href="blog-details.html"><img src="{{ asset('Front/assets/images/news/news-15.jpg') }}" alt=""></a></figure>
                                </div>
                                <div class="lower-content">
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('Front/assets/images/news/author-3.jpg') }}" alt=""></figure>
                                        <h6><a href="blog-details.html">News & Tips</a></h6>
                                        <span>Post By: Boone Gerardo</span>
                                    </div>
                                    <h4><a href="blog-details.html">Three Common Mistakes in Visa Applications</a></h4>
                                    <p>Untrammelled when nothing prevents all able to do what we like best...</p>
                                    <div class="lower-box clearfix">
                                        <div class="link pull-left"><a href="blog-details.html"><span>REad More</span></a></div>
                                        <ul class="info clearfix pull-right">
                                            <li><i class="far fa-heart"></i><a href="blog-details.html">06</a></li>
                                            <li><i class="far fa-comment"></i><a href="blog-details.html">15</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 news-block">
                        <div class="news-block-one">
                            <div class="inner-box">
                                <div class="image-box">
                                    <h2>10<span>Sep</span></h2>
                                    <figure class="image"><a href="blog-details.html"><img src="{{ asset('Front/assets/images/news/news-16.jpg') }}" alt=""></a></figure>
                                </div>
                                <div class="lower-content">
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('Front/assets/images/news/author-1.jpg') }}" alt=""></figure>
                                        <h6><a href="blog-details.html">Study</a></h6>
                                        <span>Post By: Layla Madison</span>
                                    </div>
                                    <h4><a href="blog-details.html">USA Study Visa Requirements for Indian Students (2021)</a></h4>
                                    <p>Ever undertakes labor physical exercise obtain some advantage...</p>
                                    <div class="lower-box clearfix">
                                        <div class="link pull-left"><a href="blog-details.html"><span>REad More</span></a></div>
                                        <ul class="info clearfix pull-right">
                                            <li><i class="far fa-heart"></i><a href="blog-details.html">36</a></li>
                                            <li><i class="far fa-comment"></i><a href="blog-details.html">08</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 news-block">
                        <div class="news-block-one">
                            <div class="inner-box">
                                <div class="image-box">
                                    <h2>29<span>Aug</span></h2>
                                    <figure class="image"><a href="blog-details.html"><img src="{{ asset('Front/assets/images/news/news-17.jpg') }}" alt=""></a></figure>
                                </div>
                                <div class="lower-content">
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('Front/assets/images/news/author-2.jpg') }}" alt=""></figure>
                                        <h6><a href="blog-details.html">Resident Visa</a></h6>
                                        <span>Post By: Layla Madison</span>
                                    </div>
                                    <h4><a href="blog-details.html">Benefits of Being a Permnent Resident in Canada</a></h4>
                                    <p>Foresee the pain and trouble that bound ensue equal blame belongs...</p>
                                    <div class="lower-box clearfix">
                                        <div class="link pull-left"><a href="blog-details.html"><span>REad More</span></a></div>
                                        <ul class="info clearfix pull-right">
                                            <li><i class="far fa-heart"></i><a href="blog-details.html">12</a></li>
                                            <li><i class="far fa-comment"></i><a href="blog-details.html">03</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 news-block">
                        <div class="news-block-one">
                            <div class="inner-box">
                                <div class="image-box">
                                    <h2>15<span>Aug</span></h2>
                                    <figure class="image"><a href="blog-details.html"><img src="{{ asset('Front/assets/images/news/news-18.jpg') }}" alt=""></a></figure>
                                </div>
                                <div class="lower-content">
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('Front/assets/images/news/author-3.jpg') }}" alt=""></figure>
                                        <h6><a href="blog-details.html">Immigration</a></h6>
                                        <span>Post By: Colmin O'Neill</span>
                                    </div>
                                    <h4><a href="blog-details.html">Citizenship Concept on How to Become a UK Citizen</a></h4>
                                    <p>Laborio physical exercise excepts obtain some advantage from...</p>
                                    <div class="lower-box clearfix">
                                        <div class="link pull-left"><a href="blog-details.html"><span>REad More</span></a></div>
                                        <ul class="info clearfix pull-right">
                                            <li><i class="far fa-heart"></i><a href="blog-details.html">36</a></li>
                                            <li><i class="far fa-comment"></i><a href="blog-details.html">08</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 news-block">
                        <div class="news-block-one">
                            <div class="inner-box">
                                <div class="image-box">
                                    <h2>04<span>Aug</span></h2>
                                    <figure class="image"><a href="blog-details.html"><img src="{{ asset('Front/assets/images/news/news-19.jpg') }}" alt=""></a></figure>
                                </div>
                                <div class="lower-content">
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('Front/assets/images/news/author-1.jpg') }}" alt=""></figure>
                                        <h6><a href="blog-details.html">Study</a></h6>
                                        <span>Post By: Layla Madison</span>
                                    </div>
                                    <h4><a href="blog-details.html">USA Study Visa Requirements for Indian Students (2021)</a></h4>
                                    <p>Ever undertakes labor physical exercise obtain some advantage...</p>
                                    <div class="lower-box clearfix">
                                        <div class="link pull-left"><a href="blog-details.html"><span>REad More</span></a></div>
                                        <ul class="info clearfix pull-right">
                                            <li><i class="far fa-heart"></i><a href="blog-details.html">36</a></li>
                                            <li><i class="far fa-comment"></i><a href="blog-details.html">08</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 news-block">
                        <div class="news-block-one">
                            <div class="inner-box">
                                <div class="image-box">
                                    <h2>21<span>Jul</span></h2>
                                    <figure class="image"><a href="blog-details.html"><img src="{{ asset('Front/assets/images/news/news-20.jpg') }}" alt=""></a></figure>
                                </div>
                                <div class="lower-content">
                                    <div class="author-box">
                                        <figure class="author-thumb"><img src="{{ asset('Front/assets/images/news/author-2.jpg') }}" alt=""></figure>
                                        <h6><a href="blog-details.html">News & Tips</a></h6>
                                        <span>Post By: Boone Gerardo</span>
                                    </div>
                                    <h4><a href="blog-details.html">Three Common Mistakes in Visa Applications</a></h4>
                                    <p>Untrammelled when nothing prevents all able to do what we like best...</p>
                                    <div class="lower-box clearfix">
                                        <div class="link pull-left"><a href="blog-details.html"><span>REad More</span></a></div>
                                        <ul class="info clearfix pull-right">
                                            <li><i class="far fa-heart"></i><a href="blog-details.html">06</a></li>
                                            <li><i class="far fa-comment"></i><a href="blog-details.html">15</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
                @if ($blogs->hasPages())
                    <div class="pagination-wrapper centred">
                        <ul class="pagination clearfix">
                            
                            {{-- Previous Page --}}
                            @if ($blogs->onFirstPage())
                                <li class="disabled"><span><i class="far fa-angle-left"></i></span></li>
                            @else
                                <li><a href="{{ $blogs->previousPageUrl() }}"><i class="far fa-angle-left"></i></a></li>
                            @endif

                            {{-- Page Numbers --}}
                            @foreach ($blogs->links()->elements[0] ?? [] as $page => $url)
                                @if ($page == $blogs->currentPage())
                                    <li><a class="current">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a></li>
                                @else
                                    <li><a href="{{ $url }}">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a></li>
                                @endif
                            @endforeach

                            {{-- Next Page --}}
                            @if ($blogs->hasMorePages())
                                <li><a href="{{ $blogs->nextPageUrl() }}"><i class="far fa-angle-right"></i></a></li>
                            @else
                                <li class="disabled"><span><i class="far fa-angle-right"></i></span></li>
                            @endif

                        </ul>
                    </div>
                @endif      
                {{-- Static Pagination (Commented Out) --}}                             

                <!-- <div class="pagination-wrapper centred">
                    <ul class="pagination clearfix">
                        <li><a href="blog.html"><i class="far fa-angle-left"></i></a></li>
                        <li><a href="blog.html" class="current">01</a></li>
                        <li><a href="blog.html">02</a></li>
                        <li><a href="blog.html"><i class="far fa-angle-right"></i></a></li>
                    </ul>
                </div> -->
            </div>
        </section>
        <!-- news-section end -->

@endsection