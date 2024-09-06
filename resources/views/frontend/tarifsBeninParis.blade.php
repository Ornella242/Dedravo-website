@extends("front")

@section('title', 'Tarifs Cotonou Paris DEDRAVO EXPRESS')

@section('meta_description', 'Découvrez nos tarifs compétitifs pour les envois entre Cotonou et Paris. Trouvez des informations détaillées sur les coûts et services proposés.')

@section('canonical_url', 'https://dedravoexpress.com/tarifscotonouparis')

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
            left: -6%;
            bottom: -250px;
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
        @media (max-width: 767px) {
            /* Pour les écrans jusqu'à 767px de large (mobiles) */
            .text-dark {
                color: rgb(255, 255, 255) !important;
                font-weight: bold;
            }
        }

        .badge {
            display: inline-block;
            width: 50px; /* Largeur du badge */
            height: 50px; /* Hauteur du badge */
            line-height: 40px; /* Pour centrer le contenu */
            text-align: center;
            border-radius: 50%; /* Cercle */
            background-color: #f9dd00; /* Couleur de fond du badge */
            color: #000000; /* Couleur du texte du badge */
            margin-right: 10px; /* Marge à droite pour séparer du titre */
            font-weight: bold; /* Gras pour le numéro */
            font-size: 24px; /* Taille de police du numéro */
        }
        .overlay-full-dark{
            position:absolute;
            left:0;
            top:0;
            width:100%;
            height:100%;
            background:rgba(0, 0, 0, 0.4);
            backdrop-filter:blur(1px);
            -webkit-backdrop-filter:blur(3px);
            z-index: 1;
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
            {{--  .wave-image{
                display: none;
            }  --}}

            .mobile-section{
                margin-top: -90px;
            }
        }

    </style>
    <header class="page-header " style="background-color:#f9dd00;">
        <div class="overlay-full-dark tablet-xl-full"></div>
        <div class="v-top pb-30 ">
            <div class="relative col-md-9 col-lg-7 z-index-1 mobile-text">
                <h1 class="page-title mb-15 text-white mobile-size" data-aos="fade-down" style="padding-left: 15%; margin-top:-60px; z-index:-999;">COTONOU - PARIS</h1>
                <h6 class="page-title text-white mobile-size" data-aos="fade-down" style="padding-left: 15%;">
                    Retrouvez notre grille tarifaire d'envoi de colis de Cotonou vers Paris.
                </h6>
            </div>
            <div class="col-md-3 col-lg-5 z-index-0">
                <div class="picture-img pic-mobile">
                    <img src="{{ asset('front/images/amazone.webp') }}" alt="" class="mb-25 p-5" data-aos="fade-up" id="first-image">
                </div>
            </div>
        </div>
        <div class="wave-image">
            <img src="{{ asset('front/images/wave1.webp') }}" class="wave-mobile" alt="">
        </div>
        <div class="wave-image" style="z-index: 2">
            <img src="{{ asset('front/images/wave1.webp') }}" class="wave-mobile" alt="">
        </div>
    </header>

<div class="main-container p-0">
    <section class="lg bg-img jarallax overflow-hidden" data-jarallax data-speed="0.8" style="background-color: #fdfbe6">
    <div class="main-container pb-0">
        <div class="container mb-50">
            <div class="row mobile-section">

                <div class="col-lg-7 tablet-lg-top-30">
                    <center><h3 data-aos="fade-up">Grille Tarifaire</h3></center>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card w-raised-icon lg-icon" data-aos="fade-up" data-aos-delay="100" style="padding:12px; border-top: 5px solid #993961; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mt-5">32500 FCFA/kg</h5>
                                    <p class="card-text">Produits traditionnels</p>
                                </div><!-- / card-body -->
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card w-raised-icon lg-icon" data-aos="fade-up" data-aos-delay="100" style="padding:12px; border-top: 5px solid #449939; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mt-5">32500 FCFA/kg</h5>
                                    <p class="card-text">Savons et produits modernes</p>
                                </div><!-- / card-body -->
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card w-raised-icon lg-icon" data-aos="fade-up" data-aos-delay="200" style="padding:12px; border-top: 5px solid #3b19b4; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mt-10">20000 FCFA </h5>
                                    <p class="card-text">Documents</p>
                                </div><!-- / card-body -->
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card w-raised-icon lg-icon" data-aos="fade-up" data-aos-delay="200" style="padding:12px; border-top: 5px solid #996439; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mt-10">10000 FCFA</h5>
                                    <p class="card-text">Produits simples</p>
                                </div><!-- / card-body -->
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card w-raised-icon lg-icon" data-aos="fade-up" data-aos-delay="300" style="padding:12px; border-top: 5px solid #c9b929; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mt-10">Sur devis</h5>
                                    <p class="card-text">Colis spéciaux, volumineux ou encombrant</p>
                                </div><!-- / card-body -->
                            </div>
                        </div>

                    </div>

                </div><!-- / column -->
                <div class="col-lg-5">
                    <div class="promo-box project-info sticky-top top-30">
                        <h4><span class="badge">1</span>Comment déposer un colis?</h4>
                        <p>
                            Quisque tristique leo vel erat efficitur rutrum.
                             Phasellus consectetur et justo et blandit.
                             Morbi vel eleifend lacus. Morbi mollis finibus nunc in tempus mauris semper.
                        </p>

                        <div class="spacer spacer-line-fw border-faded">&nbsp;</div>

                        <h4><span class="badge">2</span>Comment retirer un colis?</h4>
                        <p>
                            Quisque tristique leo vel erat efficitur rutrum.
                             Phasellus consectetur et justo et blandit.
                             Morbi vel eleifend lacus. Morbi mollis finibus nunc in tempus mauris semper.
                        </p>

                        <div class="spacer spacer-line-fw border-faded">&nbsp;</div>

                        <a href="{{url('/tarifspariscotonou')}}" class="btn btn-primary ml-0 m-5"><i class="fas fa-link mr-5"></i> <span>Paris-Cotonou</span></a>
                        <a href="#related-projects" class="btn btn-primary-light ml-0 m-5"><i class="fas fa-chevron-down mr-5"></i><span>Vidéo</span> </a>
                    </div><!-- / promo-box -->
                </div><!-- / column -->
            </div><!-- / row -->
        </div><!-- / container -->

           <section id="related-projects" class="xl bg-img dark jarallax mb-40" data-jarallax data-speed="0.8" style="background-image: url(public/front/images/woman.webp);">
            <div class="overlay-half-dark tablet-xl-full"></div>
            <div class="container">
                <div class="relative z-index-1">
                    <h2 class="section-title mb-15" data-aos="fade-down">Vidéo</h2>
                    <p class="mb-80" data-aos="fade-right" data-aos-delay="100">Pressez le bouton ci-dessous pour jouer la vidéo</p>
                </div><!-- / relative -->

                <a href="https://kingstudio.ro/uploads/video-embed/typing.mp4" class="glightbox-video2">
                    <div class="lightbox-video-wrap" data-aos="fade-up" data-aos-delay="300">
                        <div class="img-holder bg-black rounded-sm">
                            <div class="middle-icon left-0 right-auto">
                                <span class="btn btn-lg btn-primary btn-icon btn-circle zoom"><i class="fas fa-play text-white fs-24"></i></span> <span class="fs-16 ml-15">Vidéo de fonctionnement</span>
                            </div><!-- / middle -->
                        </div><!-- / img-holder -->
                    </div><!-- / lightbox-video-wrap -->
                </a><!-- / glightbox-video3 -->
            </div><!-- / container -->
        </section>
    </div><!-- / main-container -->


        <div class="container">
            <div class="row">
                <div class="promo-box" data-aos="fade-up">
                    <div class="row">
                        <div class="col-xl-6 tablet-xl-top-45">
                            <div class="promo-left pr-45">
                                <div class="promo-container-big">
                                    <div class="promo-big promo-icon-bg circle bg-primary-frosted raised-sm b-0 mb-25">
                                        <i class="fas fa-lightbulb promo-icon text-black"></i>
                                    </div>
                                    <h6 class="box-title mb-15">Votre produit ne se trouve pas dans la tarification?</h6>
                                    <p class="box-description">Contactez-nous pour obtenir un devis si votre produit ne figure pas dans la tarification.</p>
                                    <p class="box-description mt-2">Nous sommes là pour vous offrir une expérience de shopping exceptionnelle!</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <a href="https://wa.me/message/BYYDIPQDAFK6L1" target="_blank" class="btn btn-primary2 mt-4"><i class="fab fa-whatsapp"></i> <span>Via WhatsApp</span></a>
                        </div>
                        <div class="col-xl-3">
                            <a href="/contact#contact" class="btn btn-primary2 mt-4"><i class="fas fa-envelope mr-5"></i> <span>Via formulaire</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

</div>

@endsection
