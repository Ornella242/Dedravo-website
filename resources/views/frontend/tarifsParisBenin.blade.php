@extends("front")

@section('title', 'Tarifs Paris Cotonou DEDRAVO EXPRESS')

@section('meta_description', 'Découvrez nos tarifs pour les envois de Paris vers Cotonou. Consultez les détails sur les coûts et services pour expédier vos colis efficacement.')

@section('canonical_url', 'https://dedravoexpress.com/tarifspariscotonou')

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
            .mobile-section{
                margin-top: -90px;
            }
        }
    </style>
<header class="page-header " style="background-color:#f9dd00;">
    <div class="overlay-full-dark tablet-xl-full"></div>
    <div class="v-top pb-30 ">
        <div class="relative col-md-9 col-lg-7 z-index-1 mobile-text">
            <h1 class="page-title mobile-size mb-15 text-white" data-aos="fade-down" style="padding-left: 15%; margin-top:-60px; z-index:-999;">PARIS - COTONOU</h1>
            <h6 class="page-title mobile-size text-white" data-aos="fade-down" style="padding-left: 15%;">
                Retrouvez notre grille tarifaire d'envoi de colis de Paris vers Cotonou.
            </h6>
        </div>
        <div class="col-md-3 col-lg-5 z-index-0">
            <div class="picture-img pic-mobile">
                <img src="{{ asset('front/images/eiffel.webp') }}" alt="" class="mb-25 p-5" data-aos="fade-up" id="first-image" data-aos-delay="100">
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
    <section class="lg-tarif bg-img jarallax overflow-hidden" data-jarallax data-speed="0.8" style="background-color: #fdfbe6">

        <div class="main-container pb-0">
            <div class="container mb-50">
                <div class="row mobile-section">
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

                            <a href="{{url('/tarifscotonouparis')}}" class="btn btn-primary ml-0 m-5"><i class="fas fa-link mr-5"></i> <span>Cotonou-Paris</span></a>
                            <a href="#related-projects" class="btn btn-primary-light ml-0 m-5"><i class="fas fa-chevron-down mr-5"></i><span>Vidéo</span> </a>
                        </div><!-- / promo-box -->
                    </div><!-- / column -->

                    <div class="col-lg-7 tablet-lg-top-30">
                        <center><h3 data-aos="fade-up">Grille Tarifaire</h3></center>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card w-raised-icon lg-icon" data-aos="fade-down">
                                    <div class="card-body text-center" style="border-top: 5px solid #F9DD00; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                        <h5 class="card-title mt-10">20€/kg</h5>
                                        <p class="card-text">Vêtements, chaussures, parfums, sacs, effets personnels</p>
                                    </div><!-- / card-body -->
                                </div><!-- / card -->
                            </div>
                            <div class="col-lg-6">
                                <div class="card w-raised-icon lg-icon" data-aos="fade-down">
                                    <div class="card-body text-center" style="border-top: 5px solid #000000; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                        <h5 class="card-title mt-10">100€</h5>
                                        <p class="card-text">Ordinateurs neufs toutes marques 13/14/15/17 pouces</p>
                                    </div><!-- / card-body -->
                                </div><!-- / card -->
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card w-raised-icon lg-icon" data-aos="fade-down">
                                    <div class="card-body text-center" style="border-top: 5px solid #887d2b; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                        <h5 class="card-title mt-10">80€</h5>
                                        <p class="card-text">Ordinateurs d'occasions toutes marques 13/14/15/17 pouces</p>
                                    </div><!-- / card-body -->
                                </div><!-- / card -->
                            </div>
                            <div class="col-lg-6">
                                <div class="card w-raised-icon lg-icon" data-aos="fade-down">
                                    <div class="card-body text-center" style="border-top: 5px solid #8bff55; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                        <h5 class="card-title mt-10">50€</h5>
                                        <p class="card-text">Téléphones neufs de marque (Apple/Samsung/Xiaomi/Honor/Googlepixel)</p>
                                    </div><!-- / card-body -->
                                </div><!-- / card -->
                            </div>
                        </div>



                    </div><!-- / column -->
                    <div class="row">
                        <div class="col-lg-4">
                                <div class="card w-raised-icon lg-icon" data-aos="fade-down">
                                <div class="card-body text-center" style="border-top: 5px solid #4e61b6; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                    <h5 class="card-title mt-10">30€</h5>
                                    <p class="card-text">Téléphones d'occasions(Apple/Samsung/Xiaomi/Honor/Googlepixel)</p>
                                </div><!-- / card-body -->
                            </div><!-- / card -->
                        </div>

                        <div class="col-lg-4">
                            <div class="card w-raised-icon  lg-icon" data-aos="fade-down" style="padding:12px; border-top: 5px solid #993961; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mt-10">20€</h5>
                                    <p class="card-text">Téléphones autres marques inconnus</p>
                                </div><!-- / card-body -->
                            </div><!-- / card -->
                        </div>

                        <div class="col-lg-4">
                            <div class="card w-raised-icon  lg-icon" data-aos="fade-down" style="padding:3%; border-top: 5px solid #339db8; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mt-10">Sur Devis</h5>
                                    <p class="card-text">Appareils photos/Drones/PS5 et autres produits électroniques </p>
                                </div><!-- / card-body -->
                            </div><!-- / card -->
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card w-raised-icon lg-icon" data-aos="fade-down">
                                <div class="card-body text-center" style="border-top: 5px solid #0e803d; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                    <h5 class="card-title mt-10">Sur Devis</h5>
                                    <p class="card-text">Achats de médicaments + autres courses personnelles</p>
                                </div><!-- / card-body -->
                            </div><!-- / card -->
                        </div>

                        <div class="col-lg-4">
                            <div class="card w-raised-icon  lg-icon" data-aos="fade-down" style="padding:12px; border-top: 5px solid #993961; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mt-10">50€</h5>
                                    <p class="card-text">Envoi express 24h</p>
                                </div><!-- / card-body -->
                            </div><!-- / card -->
                        </div>

                        <div class="col-lg-4">
                            <div class="card w-raised-icon  lg-icon" data-aos="fade-down"  style="border-top: 5px solid rgb(24, 16, 134); border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                <div class="card-body text-center">
                                    <h5 class="card-title mt-10">Sur Devis</h5>
                                    <p class="card-text">Colis spéciaux, volumineux et urgents</p>
                                </div><!-- / card-body -->
                            </div><!-- / card -->
                        </div>
                    </div>
                </div><!-- / row -->
            </div><!-- / container -->
            <section id="related-projects" class="xl bg-img dark jarallax mb-40" data-jarallax data-speed="0.8" style="background-image: url(public/front/images/manV.webp);">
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
                                    <span class="btn btn-lg btn-primary btn-icon btn-circle animate zoom"><i class="fas fa-play text-white fs-24"></i></span> <span class="fs-16 ml-15">Vidéo de fonctionnement</span>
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
