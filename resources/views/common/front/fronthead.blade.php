<head>
    @yield('opTag')
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<title>@yield('title') </title>

<!-- Fav Icon -->
<link rel="icon" href="{{ asset('Front/assets/images/fav.png') }}" type="image/x-icon">

<!-- Google Fonts -->
<link href="../../../fonts.googleapis.com/css27326.css?family=Manrope:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="../../../fonts.googleapis.com/css288c6.css?family=Heebo:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">

<!-- Stylesheets -->
<link href="{{ asset('Front/assets/css/font-awesome-all.css') }}" rel="stylesheet">
<link href="{{ asset('Front/assets/css/flaticon.css') }}" rel="stylesheet">
<link href="{{ asset('Front/assets/css/owl.css') }}" rel="stylesheet">
<link href="{{ asset('Front/assets/css/bootstrap.css') }}" rel="stylesheet">
<link href="{{ asset('Front/assets/css/jquery.fancybox.min.css') }}" rel="stylesheet">
<link href="{{ asset('Front/assets/css/animate.css') }}" rel="stylesheet">
<link href="{{ asset('Front/assets/css/nice-select.css') }}" rel="stylesheet">
<link href="{{ asset('Front/assets/css/color.css') }}" rel="stylesheet">
<link href="{{ asset('Front/assets/css/style.css') }}" rel="stylesheet">
<link href="{{ asset('Front/assets/css/responsive.css') }}" rel="stylesheet">

@yield('head')
</head>