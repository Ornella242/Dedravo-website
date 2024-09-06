@extends("front")

@section('title', 'Blog DEDRAVO EXPRESS')

@section('meta_description', 'Explorez notre blog pour des conseils pratiques, des actualités sur l\'achat en ligne, et des astuces utiles pour envoyer vos colis efficacement.')

@section('canonical_url', 'https://dedravoexpress.com/blog')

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
            left: -10%;
            bottom: -300px;
            transform: translateX(-50%); /* Centre l'image en tenant compte de sa largeur */
            width: 90%;
            height: auto;
            max-width: none;
        }
        .card-yellow{
            background-color:#f9dd00;
        }

        .text-yellow{
            color:#f9dd00;
        }
        @media (max-width: 767px) {
            /* Pour les écrans jusqu'à 767px de large (mobiles) */
            .text-dark {
                color: rgb(255, 255, 255) !important;
                font-weight: bold;
            }
        }
        @media (max-width: 768px) {
            .mobile-size {
                margin-left: -8%;
            }
            .mobile-text{
                padding-top: 5%;
            }
            .pic-mobile img{
                position: absolute;
                /* top: -100px; */
                left: -6%;
                transform: translateX(-50%); /* Centre l'image en tenant compte de sa largeur */
                width: 100%;
                height: auto;
                max-width: none;
                bottom: -190px;
            }
            .mobile-section{
                margin-top: -90px;
            }
        }

    </style>

    <header class="page-header dark bg-img" style="background-color: #f9dd00;">
        <div class="v-top pb-30">
            <div class="col-md-9 col-lg-7 z-index-2 mobile-text">
                <h1 class="page-title mb-15 text-dark mobile-size" data-aos="fade-down" style="padding-left: 15%; margin-top:-60px;">BLOG</h1>
                <h6 class="page-title text-dark mobile-size" data-aos="fade-down" style="padding-left: 15%;">
                        Explorez nos articles pour tout savoir sur Dedravo Express : de l'envoi de colis entre la France et le Bénin à l'achat assisté de produits en ligne.
                </h6>
            </div>
            <div class="col-md-3 col-lg-5 z-index-0">
                <div class="picture-img pic-mobile" style="" data-aos="fade-up" data-aos-delay="100">
                    <img src="{{ asset('front/images/megaphone.webp') }}" alt="" class="mb-25 p-5" data-aos="fade-up" data-aos-delay="800" id="fourth-image">
                </div>
            </div>
        </div>
        <div class="wave-image">
            <img src="{{ asset('front/images/wave1.webp') }}" alt="">
        </div>
        <div class="wave-image" style="z-index: 2">
            <img src="{{ asset('front/images/wave1.webp') }}" alt="">
        </div>
    </header>

    <div class="main-container p-0">
        <section class="lg" style="background-color: #fdfbe6">
            <div class="container">
                <h3 class="section-title hidden text-center mb-60" data-aos="fade-down">Blog</h3>
                @foreach ($blogs as $index => $blog)
                <div class="blog-post mb-70">
                    <div class="row v-center">
                        @if ($index % 2 == 0)
                            <!-- Image à droite, texte à gauche pour le premier blog -->
                            <div class="col-md-5 tablet-top-30">
                                <a href="{{ route('details-post', ['id' => $blog->id, 'slug' => $blog->slug]) }}">
                                    <img src="{{ asset('img/article/' . $blog->image) }}" alt="{{ $blog->titre }}" class="rounded-10 raised-sm" data-aos="fade-up">
                                </a>
                            </div><!-- / column -->
                            <div class="col-md-7">
                                <div class="post-content p-x-15" data-aos="fade-down">
                                    <a href="{{ route('details-post', ['id' => $blog->id, 'slug' => $blog->slug]) }}" class="title-color primary-hover fs-30 fw-bold d-block mb-10">
                                        {{ $blog->titre }}
                                    </a>
                                    <p class="mt-15 mb-0">
                                        <span class="badge btn-primary">
                                            <a href="{{ route('details-post', ['id' => $blog->id, 'slug' => $blog->slug]) }}" style="text-decoration: none; color:black; font-size:15px;">
                                                Lire
                                            </a>
                                            <i class="fas fa-plus" style="color:black;"></i>
                                        </span>
                                    </p>
                                    <p class="m-y-30">
                                        {!! $firstTwoSentences[$blog->id] !!}
                                    </p>

                                    <p class="mb-0 fs-14">Par {{$blog->user->prenom .' '. $blog->user->nom}}
                                         <i class="bi bi-clock fs-24 va-middle ml-10 mr-5 text-secondary"></i>
                                         <span class="va-middle text-secondary-dark">{{$blog->created_at->locale('fr')->diffForHumans() }}</span>
                                    </p>
                                </div><!-- / post-content -->
                            </div><!-- / column -->
                        @else
                            <!-- Image à gauche, texte à droite pour le deuxième blog -->
                            <div class="col-md-7 tablet-top-30">
                                <div class="post-content p-x-15">
                                    <a href="{{ route('details-post', ['id' => $blog->id, 'slug' => $blog->slug]) }}" class="title-color primary-hover fs-30 fw-bold d-block mb-10">{{ $blog->titre }}</a>
                                    <p class="mt-15 mb-0">
                                        <span class="badge btn-primary">
                                            <a href="{{ route('details-post', ['id' => $blog->id, 'slug' => $blog->slug]) }}" style="text-decoration: none; color:black; font-size:15px;">
                                                Lire
                                            </a>
                                            <i class="fas fa-plus" style="color:black;"></i>
                                        </span>
                                    </p>
                                    <p class="m-y-30">
                                        {!! $firstTwoSentences[$blog->id] !!}
                                    </p>
                                    <p class="mb-0 fs-14">Par {{$blog->user->prenom .' '. $blog->user->nom}}
                                         <i class="bi bi-clock fs-24 va-middle ml-10 mr-5 text-secondary"></i>
                                          <span class="va-middle text-secondary-dark">{{$blog->created_at->locale('fr')->diffForHumans() }}</span></p>
                                </div><!-- / post-content -->
                            </div><!-- / column -->
                            <div class="col-md-5">
                                <a href="{{ route('details-post', ['id' => $blog->id, 'slug' => $blog->slug]) }}"><img src="{{ asset('img/article/' . $blog->image) }}" alt="{{ $blog->titre }}" class="rounded-10 raised-sm" data-aos="fade-up"></a>
                            </div><!-- / column -->
                        @endif
                    </div><!-- / row -->
                </div><!-- / blog-post -->
            @endforeach
            </div><!-- / container -->
        </section>
    </div>
@endsection
