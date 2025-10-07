@extends('layouts.front')

@section('opTag')
@section('title',   env('APP_NAME')    ." | ".  ( $meta->strMetaTitle ?? 'Blogs') )
<meta name="description" content="{{ $meta->strMetaDescription ?? '' }}">
<meta name="keywords" content="{{ $meta->strMetaKeyword ?? '' }}">
<meta name="title" content="{{ $meta->strMetaTitle ?? '' }}">
@endsection

 @section('head')
{!! $meta->strHead ?? '' !!}
@endsection

@section('body')
    @if(!empty($meta->strFooter))
        <script type="text/javascript">
            {!! $meta->strFooter !!}
        </script>
    @endif
@endsection

@section('content')
<!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><i class="fas fa-times"></i></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><a href="index-2.html"><img src="{{ asset('Front/assets/images/logo-2.png') }}" alt="" title=""></a></div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
                <div class="contact-info">
                    <h4>Contact Info</h4>
                    <ul>
                        <li>B221-222 Dev Atelier, 100ft. Road,
                    Nr. Deer Circle, Satellite,
                    Ahmedabad, Gujarat, 380015</li>
                        <li><a href="tel:+9197279-55902">+91 97279-55902</a></li>
                        <li><a href="mailto:info@egateoverseas.com">info@egateoverseas.com</a></li>
                    </ul>
                </div>
                <div class="social-links">
                    <ul class="clearfix">
                        <li><a href="index-2.html"><span class="fab fa-twitter"></span></a></li>
                        <li><a href="index-2.html"><span class="fab fa-facebook-square"></span></a></li>
                        <li><a href="index-2.html"><span class="fab fa-pinterest-p"></span></a></li>
                        <li><a href="index-2.html"><span class="fab fa-instagram"></span></a></li>
                        <li><a href="index-2.html"><span class="fab fa-youtube"></span></a></li>
                    </ul>
                </div>
            </nav>
        </div>
        <!-- End Mobile Menu -->

        <!-- Page Title -->
        <section class="page-title" style="background-image: url(Front/assets/images/background/page-title-7.jpg);">
            <div class="auto-container">
                <div class="content-box clearfix">
                    <div class="title centred">
                        <h6>News & Updates</h6>
                        <h1>Find Out The Latest Insights</h1>
                    </div>
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{ route('frontindex') }}">Home</a></li>
                        <li><a href="{{ route('frontblog') }}">Blog</a></li>
                        <li>{{ $blog->strBlogTitle }}</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->

        <!-- sidebar-page-container -->
        <section class="sidebar-page-container">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 content-side">
                        <div class="blog-details-content">
                            <div class="inner-box">
                                <div class="content-one">
                                    <h2>{{ $blog->strBlogTitle }}</h2>

                                    {{-- Blog Image --}}
                                    <figure class="image-box">
                                        <img src="{{ $blog->strBlogImage && file_exists(base_path('../public_html/egate_overseas/uploads/blog/' . $blog->strBlogImage)) 
                                                ? asset('uploads/blog/' . $blog->strBlogImage) 
                                                : asset('assets/images/noimage.png') }}" 
                                         alt="{{ $blog->strBlogTitle }}">


                                    </figure>

                                    {{-- Blog Description --}}
                                    <div class="text">
                                        {!! $blog->strBlogDescription !!} {{-- allow HTML --}}
                                    </div>
                                </div>    
                            </div>

                            <!-- <div class="post-share-option clearfix">
                                <div class="post-tags pull-left">
                                    <h6>Tags</h6>
                                    <ul class="tags-list clearfix">
                                        <li><a href="blog-details.html"># Agents</a></li>
                                        <li><a href="blog-details.html"># Business</a></li>
                                        <li><a href="blog-details.html"># Career</a></li>
                                    </ul>
                                </div>
                                <div class="post-social pull-right">
                                    <h6>Share</h6>
                                    <ul class="social-list clearfix">
                                        <li><a href="blog-details.html"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="blog-details.html"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="blog-details.html"><i class="fab fa-vimeo-v"></i></a></li>
                                        <li><a href="blog-details.html"><i class="fab fa-youtube"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="nav-btn">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 btn-column">
                                        <div class="single-btn prev-btn">
                                            <figure class="image-box"><img src="assets/images/news/nav-1.jpg" alt=""></figure>
                                            <h6><a href="blog-details.html"><i class="far fa-angle-left"></i>Prev</a></h6>
                                            <h5>Three Common Mistakes in Visa Applications</h5>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 btn-column">
                                        <div class="single-btn next-btn text-right">
                                            <figure class="image-box"><img src="assets/images/news/nav-2.jpg" alt=""></figure>
                                            <h6><a href="blog-details.html">Next<i class="far fa-angle-right"></i></a></h6>
                                            <h5>7 Benefits of Being a Permanent Resident in...</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="author-box">
                                <h2>About Author</h2>
                                <div class="content-box">
                                    <figure class="author-thumb"><img src="assets/images/news/author-4.jpg" alt=""></figure>
                                    <h4>Paul Anderson</h4>
                                    <p>Undertakes laborious physical exercise, except to obtain some advantage from it but who has any right to find fault with man who chooses to enjoy a pleasure that has no annoying consequences.</p>
                                    <ul class="social-links clearfix">
                                        <li><a href="blog-details.html"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="blog-details.html"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="blog-details.html"><i class="fab fa-google-plus-g"></i></a></li>
                                        <li><a href="blog-details.html"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="comment-box">
                                <h2>Comments</h2>
                                <div class="comment">
                                    <figure class="thumb-box">
                                        <img src="assets/images/news/comment-1.jpg" alt="">
                                    </figure>
                                    <div class="comment-inner">
                                        <div class="comment-info clearfix">
                                            <h4>Isaac Herman</h4>
                                            <span class="post-date">June 14, 2021 [11.00am]</span>
                                        </div>
                                        <p>How all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system.</p>
                                        <a href="blog-details.html" class="reply-btn">Reply<i class="far fa-angle-right"></i></a>
                                    </div>
                                </div>
                                <div class="comment replay-comment">
                                    <figure class="thumb-box">
                                        <img src="assets/images/news/comment-2.jpg" alt="">
                                    </figure>
                                    <div class="comment-inner">
                                        <div class="comment-info clearfix">
                                            <h4>William Cobus</h4>
                                            <span class="post-date">June 14, 2021 [11.20am]</span>
                                        </div>
                                        <p>Undertakes laborious physical exercise, except to obtain some advantage from it but who has any right to find fault desires to obtain pain.</p>
                                        <a href="blog-details.html" class="reply-btn">Reply<i class="far fa-angle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="comments-form-area">
                                <div class="text">
                                    <h2>Send Your Comment</h2>
                                    <p>Your email address will not be published. Required fields are marked *</p>
                                </div>
                                <div class="form-inner">
                                    <form method="post" action="https://st.ourhtmldemo.com/new/Immigo/sendemail.php" id="contact-form" class="default-form">
                                        <div class="row clearfix">
                                            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                                <input type="text" name="username" placeholder="Your Name *" required="">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                                <input type="email" name="email" placeholder="Email Address *" required="">
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                                <textarea name="message" placeholder="Comment ..."></textarea>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn">
                                                <button class="theme-btn btn-two" type="submit" name="submit-form">Post Comment<i class="flaticon-next"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div> -->
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>
        <!-- sidebar-page-container end -->
        
        
         <!-- news-section -->
        <section class="news-section">
            <div class="auto-container">
                <div class="sec-title centred">
                    <h6>News & Updates</h6>
                    <h2>Read Our Latest Insights</h2>
                </div>
                <div class="row clearfix">
                    @foreach($latestBlogs as $latest)
            <div class="col-lg-4 col-md-6 col-sm-12 news-block">
            <div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                <div class="inner-box">
                    <div class="image-box">
                        <h2>{{ $latest->created_at->format('d') }}
                            <span>{{ $latest->created_at->format('M') }}</span>
                        </h2>
                        <figure class="image">
                            <a href="{{ route('front.blog.details', $latest->strSlug) }}">
                                <img src="{{ $latest->strBlogImage && file_exists(base_path('../public_html/egate_overseas/uploads/blog/' . $latest->strBlogImage)) 
        ? asset('uploads/blog/' . $latest->strBlogImage) 
        : asset('assets/images/noimage.png') }}" 
     alt="{{ $latest->strBlogTitle }}">

                            </a>
                        </figure>
                    </div>
                    <div class="lower-content">
                        <h4>
                            <a href="{{ route('front.blog.details', $latest->strSlug) }}">
                                {{ $latest->strBlogTitle }}
                            </a>
                        </h4>
                        <p>{{ Str::limit(strip_tags($latest->strBlogDescription), 100) }}</p>
                        <div class="lower-box clearfix">
                            <div class="link pull-left">
                                <a href="{{ route('front.blog.details', $latest->strSlug) }}">
                                    <span>Read More</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
                    
                </div>
            </div>
        </section>
        <!-- news-section end -->


@endsection