@extends("front")

@section('title', $truncatedTitle)

@section('meta_description', $description)

@section('canonical_url', $canonicalUrl)

@section("content")
<style>
.picture-img {
        position: relative;
        width: 100%;
        height: 30px;
    }

    .picture-img img {
        position: absolute;
        /* top: -100px; */
        left: -15%;
        bottom: -360px;
        transform: translateX(-50%); /* Centre l'image en tenant compte de sa largeur */
        width: 100%;
        height: auto;
        max-width: none;
    }
    .card-yellow{
        background-color:#f9dd00;
    }

    .text-yellow{
        color:#f9dd00;
    }
    .promo-big {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 50px; /* Ajustez la hauteur selon vos besoins */
}

.circle {
    width: 50px; /* Diamètre du cercle */
    height: 50px; /* Diamètre du cercle */
    border-radius: 50%; /* Pour créer le cercle */
    background-color: #f9dd00; /* Couleur de fond jaune */
    display: flex;
    justify-content: center;
    align-items: center;
}

.circle i {
    color: white; /* Couleur de l'icône en blanc */
    font-size: 2rem; /* Taille de l'icône */
}

</style>
<header class="page-header dark bg-img" style="background-color: #f9dd00;">
    <div class="v-top pb-30">
        <div class="col-md-12 col-lg-12 z-index-2">
                <h1 class="page-title mb-15 text-dark" data-aos="fade-down" style="margin-top:-60px; margin-left: 8%">{{$truncatedTitle }}</h1>
                <nav class="breadcrumb p-y-0 p-x-0 text-center" data-aos="fade-right" style="margin-left:8%">
                    <a class="breadcrumb-item text-dark" href="{{'/'}}" style="font-size: 20px;">Accueil</a>
                    <a class="breadcrumb-item text-dark" href="{{'/blog'}}"style="font-size: 20px;">Blog</a>
                    <span class="breadcrumb-item active" style="font-size: 20px;">{{$blog->titre }}
                    </span>
                </nav>

        </div>

    </div>
    <div class="wave-image">
        <img src="{{ asset('front/images/wave1.webp') }}" alt="">
    </div>
</header>

<div class="main-container p-0">
    {{--  <section id="blog" class="lg bg-img jarallax overflow-hidden" data-jarallax data-speed="0.8" style="background-color: #fdfbe6">
        <div class="container relative">
            <div class="row v-center">
                <div class="col-lg-6 tablet-lg-top-45">
                      <div class="mt-1">
                        @include('alerts.alert-message')
                      </div>

                </div>

            </div><!-- / row -->
        </div><!-- / container -->
    </section>  --}}

    <section class="lg" style="background-color: #fdfbe6">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 tablet-lg-top-30 page-content">
                    <div class="blog-post mb-50">
                        <div class="page-content" data-aos="fade-up" data-aos-delay="300">
                            <img src="{{ asset('img/article/' . $blog->image) }}" alt="" class="raised-sm rounded-10">
                            <p class="fs-12 bt-1 bb-1 border-secondary p-15 m-y-30"><i class="far fa-calendar-alt mr-5"></i> {{$blog->created_at->locale('fr')->diffForHumans() }}<span class="mr-5 ml-5 text-muted">/</span> <i class="far fa-user mr-5"></i> {{$blog->user->prenom .' '. $blog->user->nom}}</p>
                            <p class="mb-0" style="font-size: 30px">
                                {!!$blog->description!!}
                            </p>
                        </div><!-- / post-content -->
                    </div><!-- / blog-post -->

                </div><!-- / column -->

                <div class="col-lg-4 sidebar">
                    <div class="widget mt-0" data-aos="fade-up" data-aos-delay="400">
                        <div class="promo-box p-x-0 p-y-0 mb-0 promo-left bg-transparent no-shadow">
                            <div class="promo-container-big">
                                <div class="promo-big">
                                    <div class="circle">
                                        <i class="fas fa-user"></i>
                                    </div>
                                </div><!-- / promo-big -->
                                <h6 class="box-title">{{$blog->user->prenom .' '. $blog->user->nom}}</h6>
                                <p class="fs-15 mb-5">{{$blog->user->role->name}}</p>
                            </div><!-- / promo-container -->
                        </div>
                    </div><!-- / widget -->
                </div><!-- / column -->
            </div><!-- / row -->
        </div><!-- / container -->
    </section>
</div>


@endsection
