<!DOCTYPE html>
<html lang="fr">
<!-- Mirrored from Dedravo Express.ro/demos/glass-ui/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 14 Jun 2024 09:50:45 GMT -->
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CX3J9Q2Y79"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-CX3J9Q2Y79');
    </script>

    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="@yield('meta_description')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="canonical" href="@yield('canonical_url', url()->current())">


    <!-- Favicon -->
    <link rel="icon" href="{{ asset('front/images/favicon.webp') }}">
    <!-- Bootstrap 5 Core CSS -->

    <link href="{{ asset('front/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('front/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('front/css/prism.css') }}">
    <link rel="stylesheet" href="{{ asset('front/unpkg.com/swiper%4011.1.4/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/css/style.css') }}">
    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('front/css/fontawesome-all.min.css') }}" type="text/css">

    <!-- Include Bootstrap Icons CSS -->
    <link rel="preload" href="https://dedravoexpress.com/public/front/images/logo.webp" as="image" fetchpriority="high">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Include Google Fonts CSS -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;700&display=swap">
</head>

<body>

    <style>
        header .wave-image {
            position: absolute;
            bottom: 0;
            width: 100%;
            z-index: 1;
        }

        header .wave-image img {
            width: 100%;
            height: auto;
        }
               .footer-text {
        color: #f9dd00; /* Yellow text for the footer */
    }

    .footer-text {
    color: #f9dd00; /* Light yellow for surrounding text */
    font-size: 16px; /* Set font size */
    }

    .icon-img {
        width: 25px;
        height: 25px;
        margin-right: 8px;
         object-fit: cover;
        vertical-align: middle;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        text-decoration: none;
    }
    </style>

    <div id="loader-wrapper">
        <div id="loader"></div>
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
    </div>

    <div class="container relative">
        <nav class="navbar navbar-expand-lg navbar-light main-nav z-index-99999" style="background-color: white;">
            <div class="container-fluid">
                <a class="navbar-brand" href="/"><img fetchpriority="high" src="{{ asset('front/images/logo.webp') }}" alt="Dedravo express"  fetchpriority="high"></a>
                <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-toggle" aria-controls="navbar-toggle" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="icon-bar top-bar"></span>
                    <span class="icon-bar middle-bar"></span>
                    <span class="icon-bar bottom-bar"></span>
                    <span class="sr-only">Menu</span>
                </button><!-- / navbar-toggler -->

                <div class="collapse navbar-collapse" id="navbar-toggle">
                    <ul class="navbar-nav mr-auto ml-15">
                        <li class="nav-item">
                            @if(Request::is('/'))
                                <a class="nav-link active" href="/">
                                    <span style="background-color: #f9dd00; padding: 10px 15px; position: relative;">
                                    <i class="fas fa-home mr-5"></i>
                                    <span>Accueil</span>
                                    <img src="{{ asset('front/images/clic.png') }}" alt="Description" style=" position: absolute; bottom: 0; left: 0; width: 20px;" class="corner-image">
                                    </span>
                                </a>
                            @else
                                <a class="nav-link" href="/"><i class="fas fa-envelope mr-5"></i> <span>Accueil</span></a>
                            @endif
                        </li>

                         <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#x" id="dropdown-sections" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-weight-hanging mr-5 fs-14 va-middle"></i> <span class="va-middle">Tarifs</span></a>
                            <div class="dropdown-menu mega-menu one-column drop-to-center" aria-labelledby="dropdown-sections">
                                <div class="row">
                                    <div class="col-md-4 sub-menu">
                                      <a class="dropdown-item" href="/tarifspariscotonou"><span> <img src="{{asset('img/fr.webp')}}" alt="Paris-Cotonou" class="icon-img"/>PARIS-COTONOU</span></a>
                                      <a class="dropdown-item" href="/tarifscotonouparis"><span><img src="{{asset('img/bj.webp')}}" alt="Cotonou-Paris" class="icon-img" />COTONOU-PARIS</span></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            @if(Request::is('blog'))
                                <a class="nav-link active" href="/blog" >
                                    <span style="background-color: #f9dd00; padding: 10px 15px; position: relative;">
                                    <i class="fas fa-blog mr-5"></i>
                                    <span>Blog</span>
                                    <img src="{{ asset('front/images/clic.png') }}" alt="Description" style=" position: absolute; bottom: 0; left: 0; width: 20px;" class="corner-image">
                                    </span>
                                </a>
                            @else
                                <a class="nav-link" href="/blog"><i class="fas fa-blog mr-5"></i> <span>Blog</span></a>
                            @endif
                        </li>
                         <li class="nav-item">
                            @if(Request::is('faq'))
                                <a class="nav-link active" href="/faq">
                                    <span style="background-color: #f9dd00; padding: 10px 15px; position: relative;">
                                    <i class="fas fa-question mr-5"></i>
                                    <span>FAQ</span>
                                    <img src="{{ asset('front/images/clic.png') }}" alt="Description" style=" position: absolute; bottom: 0; left: 0; width: 20px;" class="corner-image">
                                    </span>
                                </a>
                            @else
                                <a class="nav-link" href="/faq"><i class="fas fa-question mr-5"></i> <span>FAQ</span></a>
                            @endif
                        </li>
                        <li class="nav-item">
                            @if(Request::is('contact'))
                                <a class="nav-link active" href="/contact">
                                    <span style="background-color: #f9dd00; padding: 10px 15px; position: relative;">
                                    <i class="fas fa-phone mr-5"></i>
                                    <span>Contact</span>
                                    <img src="{{ asset('front/images/clic.png') }}" alt="Description" style=" position: absolute; bottom: 0; left: 0; width: 20px;" class="corner-image">
                                    </span>
                                </a>
                            @else
                                <a class="nav-link" href="/contact"><i class="fas fa-phone mr-5"></i> <span>Contact</span></a>
                            @endif
                        </li>
                    </ul>

                    <ul class="navbar-button p-0 m-0 ml-30">
                        <li class="nav-item">

                            <a href="/connexion" class="btn btn-gradient-black"><i class="fas fa-user fs-12 mr-5"></i> <span>Mon compte</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    @yield('content')


                <footer style="background-color: black;">
                    <div class="container">
                        <div class="row v-center mobile-center">
                           <div class="col-md-6 footer-left-area tablet-top" style="background-color: black; padding: 20px;">
                                <p class="footer-text">
                                    © 2024 Dedravo Express
                                    {{--  <a href="https://criosconsulting.com/" target="_blank" class="footer-link">CRIOS CONSULTING</a>  --}}
                                </p>
                            </div><!-- / footer-left-area -->

                        <div class="col-md-6 footer-right-area">
                                <p class="footer-social">
                                    <a href="https://web.facebook.com/dedravoexpress?_rdc=1&_rdr" class="btn btn-xs btn-icon btn-circle btn-primary mr-10">
                                        <i class="fab fa-facebook-f" style="color: black; font-size:15px;"></i>
                                        <span class="sr-only">Visitez notre page facebook </span>
                                    </a>
                                    <a href="https://www.instagram.com/dedravoexpress229/" class="btn btn-xs btn-icon btn-circle btn-primary mr-10">
                                        <i class="fab fa-instagram" style="color: black; font-weight:bold; font-size:15px;"></i>
                                        <span class="sr-only">Visitez notre page instagram </span>
                                    </a>
                                    <a href="https://wa.me/message/BYYDIPQDAFK6L1" class="btn btn-xs btn-icon btn-circle btn-primary mr-10">
                                        <i class="fab fa-whatsapp" style="color: black; font-weight:bold; font-size:15px;"></i>
                                        <span class="sr-only">Visitez notre page whatsapp </span>
                                    </a>
                                    <a href="https://www.tiktok.com/@dedravoexpress229?_t=8oGG5Bbfmkv&_r=1" class="btn btn-xs btn-icon btn-circle btn-primary mr-10">
                                        <i class="fab fa-tiktok" style="color: black; font-size:15px;"></i>
                                        <span class="sr-only">Visitez notre page tiktok </span>
                                    </a>
                                    <a href="https://snapchat.com/t/VCQbJGyq" class="btn btn-xs btn-icon btn-circle btn-primary mr-10">
                                        <i class="fab fa-snapchat" style="color: black; font-weight:bold; font-size:15px;"></i>
                                        <span class="sr-only">Visitez notre page snapchat </span>
                                    </a>
                                </p><!-- / footer-social -->
                            </div><!-- / footer-right-area -->
                        </div><!-- / row -->
                    </div><!-- / container -->
                </footer>

        {{--  <footer>
            <div class="container">
                <div class="row v-center mobile-center">
                    <div class="col-md-4 footer-left-area tablet-top">
                        <p class="text-white">© 2024 - Tous droits réservés</p>
                    </div><!-- / footer-left-area -->
                    <div class="col-md-8 footer-right-area">
                        <p class="footer-social">
                            <a href="#x" class="btn btn-xs btn-icon btn-circle btn-primary2 mr-10"><i class="fab fa-facebook-f"></i></a>
                            <a href="#x" class="btn btn-xs btn-icon btn-circle btn-primary2 mr-10"><i class="fab fa-twitter"></i></a>
                            <a href="#x" class="btn btn-xs btn-icon btn-circle btn-primary2"><i class="fab fa-instagram"></i></a>
                        </p>
                    </div><!-- / footer-right-area -->
                </div><!-- / row -->
            </div><!-- / container -->
        </footer>  --}}

    <script src="{{ asset('front/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('front/js/theme.js') }}"></script>

    <!-- aos -->
    <script src="{{ asset('front/js/aos.js') }}"></script>
    <script>
        AOS.init({
          duration: 1200,
        })
    </script>
    <!-- / aos -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" async></script>

    <!-- Isotope -->
    <script src="{{ asset('front/js/isotope.min.js') }}"></script>
    {{--  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>  --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('front/js/carousel.js') }}"></script>
    <script src="{{ asset('front/js/jarallax.min.js') }}"></script>
    <script src="{{ asset('front/js/prism.js') }}"></script>
    <script src="{{ asset('front/js/clipboard.min.js') }}"></script>
    <script src="{{ asset('front/js/main.js') }}" defer></script>


    <script>
        $(document).ready(function() {
            $("#toggleButton").click(function() {
                $("#ouTrouverMonNumero").toggle();
                if ($("#ouTrouverMonNumero").is(":visible")) {
                } else {
                }
            });
        });
    </script>

</body>

<!-- Mirrored from kingstudio.ro/demos/glass-ui/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 14 Jun 2024 09:51:16 GMT -->
</html>
