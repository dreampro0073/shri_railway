<?php 
    $version = "1.1.0";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Meta -->
    <title>Aadhyasri Web Solutions | Web Development & Digital Services</title>
    <meta name="description" content="Aadhyasri Web Solutions provides professional web development, website design, SEO and digital solutions for businesses.">
    <meta name="keywords" content="Aadhyasri Web Solutions, web development, website design, SEO services, digital marketing">
    <meta name="author" content="Aadhyasri Web Solutions">

    <!-- Open Graph (Social Media) -->
    <meta property="og:title" content="Aadhyasri Web Solutions">
    <meta property="og:description" content="Professional web development & digital solutions for your business.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ url('front-end/images/AashyaFinal1V1.png') }}">

    <!-- Favicon -->
    <link rel="icon" sizes="32x32" type="image/x-icon" href="{{ url('assets/img/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="{{ url('front-end/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('front-end/plugins/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('front-end/plugins/owlcarousel/assets/owl.carousel.min.css') }}">
    <link href="{{ url('front-end/css/custom.css?v='.$version) }}" rel="stylesheet">

    @yield('header_scripts')

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WEC6NN0XE0"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-WEC6NN0XE0');
    </script>

</head>

<body>  
    @include('front_end.header')

    @yield('main')

    @include('front_end.footer')

   

    <!-- Bootstrap core JavaScript-->
    <script src="{{url('front-end/js/jquery.min.js')}}"></script>
    <script type="text/javascript">
        var mobile_site = false;
        if($(window).width() <= 768) {
            mobile_site = true;
        }
    </script>
    <script src="{{url('front-end/plugins/owlcarousel/owl.carousel.min.js')}}"></script>
    <script src="{{url('front-end/js/custom.js?v='.$version) }}"></script>

    @yield('footer_scripts')

</body>
</html>
