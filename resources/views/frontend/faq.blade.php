@extends("front")

@section('title', 'FAQ DEDRAVO EXPRESS')

@section('meta_description', 'Trouvez des réponses à vos questions courantes sur nos services. Consultez notre FAQ pour des informations utiles et des solutions rapides à vos préoccupations.')

@section('canonical_url', 'https://dedravoexpress.com/faq')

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
            bottom: -355px;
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
                <h1 class="page-title mb-15 text-white mobile-size" data-aos="fade-down" style="padding-left: 15%; margin-top:-60px; z-index:-999;">FAQ</h1>
                <h6 class="page-title text-white mobile-size" data-aos="fade-down" style="padding-left: 15%;">
                    Bienvenue dans notre section FAQs où vous trouverez des réponses aux questions les plus fréquemment posées.
                    Explorez ci-dessous pour en savoir plus.
                </h6>
            </div>
            <div class="col-md-3 col-lg-5 z-index-0">
                <div class="picture-img pic-mobile" style="" data-aos="fade-down" data-aos-delay="100">
                    <img src="{{ asset('front/images/inquiet.webp') }}" alt="" class="mb-25 p-5" data-aos="fade-up" id="first-image" data-aos-delay="800">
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
    <section class="lg-faq bg-img jarallax" data-jarallax data-speed="0.8" style="background-color: #fdfbe6">
        <div class="container relative">
            <div class="row v-center">
                <div class="col-lg-12 tablet-lg-top-45">
                    <div class="w-80">
                        <h2 class="mb-10">Des questions?</h2>
                        <div class="accordion minimal-accordion" id="minimal-accordionExample" data-aos="fade-up" data-aos-delay="100">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="minimal-headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#minimal-collapseOne" aria-expanded="true" aria-controls="minimal-collapseOne"> Comment puis-je passer une commande avec Dedravo Express? <span><i class="fas fa-chevron-down"></i></span></button>
                                </h2><!-- / accordion-header -->
                                <div id="minimal-collapseOne" class="accordion-collapse collapse show" aria-labelledby="minimal-headingOne" data-bs-parent="#minimal-accordionExample">
                                    <div class="accordion-body">
                                        Vous pouvez passer une commande en envoyer le lien de votre produit sur notre numéro whatsapp  et en suivant les instructions. Une fois votre commande passée, nous nous occupons du reste pour assurer une livraison rapide et sécurisée jusqu'à votre porte.
                                    </div><!-- / accordion-body -->
                                </div><!-- / collapse -->
                            </div><!-- / accordion-item -->

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="minimal-headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#minimal-collapseTwo" aria-expanded="false" aria-controls="minimal-collapseTwo">Quels sont les délais de livraison de Dedravo Express? <span><i class="fas fa-chevron-down"></i></span></button>
                                </h2><!-- / accordion-header -->
                                <div id="minimal-collapseTwo" class="accordion-collapse collapse" aria-labelledby="minimal-headingTwo" data-bs-parent="#minimal-accordionExample">
                                    <div class="accordion-body">
                                        Les délais de livraison varient en fonction de la commande passée. Nous nous efforçons de livrer dans les délais les plus courts possibles tout en garantissant la sécurité de vos colis.
                                    </div><!-- / accordion-body -->
                                </div><!-- / collapse -->
                            </div><!-- / accordion-item -->

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="minimal-headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#minimal-collapseThree" aria-expanded="false" aria-controls="minimal-collapseThree">Comment puis-je suivre ma commande?<span><i class="fas fa-chevron-down"></i></span></button>
                                </h2><!-- / accordion-header -->
                                <div id="minimal-collapseThree" class="accordion-collapse collapse" aria-labelledby="minimal-headingThree" data-bs-parent="#minimal-accordionExample">
                                    <div class="accordion-body">
                                        Une fois votre commande expédiée ou commandée, vous recevrez un numéro de suivi par email ou whatsApp. Vous pouvez utiliser ce numéro pour suivre l'état de votre livraison en temps réel sur notre site web.
                                    </div><!-- / accordion-body -->
                                </div><!-- / collapse -->
                            </div><!-- / accordion-item -->
                        </div><!-- / accordion -->
                    </div><!-- / w-80 -->
                </div><!-- / column -->
            </div><!-- / row -->
        </div><!-- / container -->
    </section>

</div>



@endsection
