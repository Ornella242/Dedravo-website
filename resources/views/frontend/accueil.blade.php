@extends("front")

@section('title', 'Accueil DEDRAVO EXPRESS')

@section('meta_description', 'Depuis 2018, Dedravo simplifie vos achats en ligne et l\'envoi de colis. Découvrez nos services rapides et fiables pour une expérience optimale et sans souci.')

@section('canonical_url', 'https://dedravoexpress.com/')

@section("content")

<style>
    .picture-img {
        position: relative;
        width: 100%;
        height: 300px;
    }

    .picture-img img {
        position: absolute;
        /* top: -100px; */
        left: 2%;
        bottom: -200px;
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
    .yellow-star {
        color: #F9DD00; /* Couleur jaune */
        font-size: 15px;
    }
    .icon-yellow{
        color:#f9dd00;
    }

    .icon-black{
        color: black;
    }

    @media screen and (min-width: 0px) and (max-width: 720px) {
        #mobile-hide { display: none; }
        .desktop-hide{ display: none; }
      }
    @media screen and (min-width: 720px) {
         #desktop-hide { display: none; }
        .mobile-hide{ display: none; }
      }

      /* Style pour la vidéo de fond */
    .background-video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 1;
    }

    /* Style pour l'overlay sombre avec flou */
    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.25); /* Ajustez la couleur et l'opacité selon vos besoins */
        backdrop-filter: blur(2px); /* Applique l'effet de flou */
        z-index: 2;
    }

    /* Assurez-vous que le contenu est au-dessus de l'overlay */
    .header-content {
        position: relative;
        z-index: 3;
    }
    .text-white{
        color: white;
    }

    .svg-container {
    pointer-events: none;
    user-select: none;
    }

</style>

<header class="pt-0 sm bg-img jarallax overflow-hidden" data-jarallax data-speed="0.8">
    <!-- Vidéo de fond -->
    <video autoplay muted loop playsinline class="background-video">
        <source src="{{ asset('front/videos/home.mp4') }}" type="video/mp4">
        Votre navigateur ne supporte pas la vidéo.
    </video>

    <!-- Overlay sombre avec flou -->
    <div class="overlay"></div>

    <div class="container">
        <div class="header-content sm tablet-text-center" style="margin-top: 50px">
            <div class="row v-top pb-30" style="height: auto;">
                <div class="col-md-9 col-lg-8 z-index-2">
                    <h1 class="title mb-15" data-aos="fade-down"><span class="text-white">COMMANDEZ EN FRANCE, RECEVEZ AU BÉNIN</span></h1>
                    <p class="lead text-white mb-30 w-80" data-aos="fade-in" data-aos-delay="100">
                        Votre solution pour l'achat en ligne et l'envoi de colis depuis 2018.
                        Nous sommes une entreprise fiable et transparente offrant des services rapides avec un suivi de qualité et une satisfaction totale.
                        Nous sommes engagés à fournir les meilleurs services à nos clients, qu'ils soient des particuliers ou des entreprises. Rejoignez-nous pour une expérience d'achat et d'envoi de colis sans souci.
                    </p>
                    <div class="btn-aos-wrapper d-inline-block">
                        <a href="#fonctionnement" class="btn btn-gradient-black m-10 ml-0 animate zoom"><i class="fas fa-config fs-14 mr-5"></i> <span>Fonctionnement</span></a>
                    </div>
                    <div class="btn-aos-wrapper d-inline-block">
                        <a href="#suivi-colis" class="btn btn-gradient-black animate zoom"><i class="fas fa-map-marker fs-14 mr-5"></i> <span>Suivi de colis</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="wave-image" style="z-index: 2">
        <img src="{{ asset('front/images/wave1.webp') }}" alt="">
    </div>
</header>


<div class="main-container p-0">
    <section id="features" class="xs bg-img jarallax overflow-hidden" data-jarallax data-speed="0.8" style="background-color: #fdfbe6">
        <center><h2 class="" data-aos="fade-down"><span class="text-black">Pourquoi choisir DEDRAVO ?</span></h2></center>
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-xl-4 col-line col-line-bottom tablet-xl-no-border">
                    <div class="p-y-40 p-x-30" data-aos="fade-up" data-aos-delay="150">
                        <img src="{{ asset('front/step/1.webp') }}" alt="">
                        <p class="box-title promo-center" style="font-size:25px; font-weight:bold; color:black;">Fiabilité et <br> sécurité</p>
                        <p class="box-description mt-3" style="text-align: justify">Vos colis sont entre de bonnes mains avec une livraison garantie en 3 à 5 jours ouvrés après le vol.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 col-line col-line-bottom tablet-xl-no-border">
                    <div class="p-y-40 p-x-30" data-aos="fade-up" data-aos-delay="600">
                        <img src="{{ asset('front/step/4.webp') }}" alt="">
                        <p class="box-title promo-center" style="font-size:25px; font-weight:bold; color:black;">Service de <br>cobagage</p>
                        <p class="box-description mt-3" style="text-align: justify">Vous voyagez sans bagages ? Vendez-nous vos excédents et bénéficiez de notre subvention de billet pouvant aller jusqu'à 500€.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 col-line col-line-bottom br-0 tablet-xl-no-border">
                    <div class="p-y-40 p-x-30" data-aos="fade-up" data-aos-delay="900">
                        <img src="{{ asset('front/step/6.webp') }}" alt="">
                        <p class="box-title promo-center" style="font-size:25px; font-weight:bold; color:black;">Service client<br> dévoué</p>
                        <p class="box-description mt-3" style="text-align: justify">Nous sommes disponibles pour répondre à toutes vos questions via WhatsApp.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 col-line col-line-bottom tablet-xl-no-border">
                    <div class="p-y-40 p-x-30" data-aos="fade-up" data-aos-delay="300">
                        <img src="{{ asset('front/step/2.webp') }}" alt="">
                        <p class="box-title promo-center" style="font-size:25px; font-weight:bold; color:black;">Livraison locale<br> en France</p>
                        <p class="box-description mt-3" style="text-align: justify">Nous rendons vos achats en ligne plus faciles que jamais. Profitez de notre expertise pour acheter sans commission sur Shein et Temu, avec une livraison au Bénin pour seulement 20 € par kg.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 col-line col-line-bottom br-0 tablet-xl-no-border">
                    <div class="p-y-40 p-x-30" data-aos="fade-up" data-aos-delay="450">
                        <img src="{{ asset('front/step/3.webp') }}" alt="">
                        <p class="box-title promo-center" style="font-size:25px; font-weight:bold; color:black;">Simplicité et<br>efficacité</p>
                        <p class="box-description mt-3" style="text-align: justify">Découvrez notre nouvelle offre d'abonnement pour un cumul de 23 kgs sur une période de 3 mois renouvelables. Tout cela pour un prix exceptionnel qui vous permettra d'envoyer des colis de n'importe quel poids, même pour 500g, sans aucune restriction et sans autres frais.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 col-line col-line-bottom tablet-xl-no-border">
                    <div class="p-y-40 p-x-30" data-aos="fade-up" data-aos-delay="750">
                        <img src="{{ asset('front/step/5.webp') }}" alt="">
                        <p class="box-title promo-center" style="font-size:25px; font-weight:bold; color:black;">Offres<br>exclusives</p>
                        <p class="box-description mt-3" style="text-align: justify">Nous reexpédions vos colis en provenance du Bénin, partout en France via La Poste, Chronopost, ou Mondial Relay. Nous nous occupons de tout, gratuitement, une fois que vous générez le bordereau d'envoi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fonctionnement"  class="lg overflow-hidden bg-img jarallax section-large-screen desktop-hide" data-jarallax data-speed="0.8" style="background-color: #fdfbe6">
        <div class="container pb-100 tablet-text-center">
            <div class="row v-top">
                <div class="col-md-3 col-lg-7 relative">
                    <div class="absolute top-0 right-90 transform rotate-3 tablet-lg-hidden">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card" data-aos="fade-up" data-aos-delay="300">
                                       <img src="{{asset('img/fonctionnement/1.webp')}}" alt="">
                                </div><!-- / card -->

                                <div class="promo-box" data-aos="fade-up" data-aos-delay="300">
                                    <div class="row">
                                        <div class="col-12">
                                            <img src="{{asset('img/fonctionnement/2.webp')}}" alt="">
                                        </div><!-- / column -->
                                    </div><!-- / row -->
                                </div><!-- / promo-box -->
                            </div><!-- column -->

                            <div class="col-lg-6">
                                <div class="card" data-aos="fade-up" data-aos-delay="300">
                                    <div class="card-body">
                                        <img src="{{asset('img/fonctionnement/3.webp')}}" alt="">
                                    </div><!-- / card-body -->
                                </div><!-- / card -->
                                <div class="card" data-aos="fade-up" data-aos-delay="300">
                                    <div class="card-body">
                                        <img src="{{asset('img/fonctionnement/4.webp')}}" alt="">
                                    </div><!-- / card-body -->
                                </div><!-- / card -->

                            </div><!-- column -->
                        </div><!-- / row -->
                    </div><!-- transform -->
                </div><!-- / column -->

                <div class="col-md-9 col-lg-5 z-index-2">
                    <h2 class="section-title" data-aos="fade-down"><span class="text-black">Fonctionnement</span></h2>
                    <div class="promo-box p-y-10 p-x-0 promo-left bg-transparent mb-15 no-shadow no-blur relative" data-aos="fade-up" data-aos-delay="300">
                        <div class="promo-container-big-sm pb-4">
                            <div class="promo-big icon-sm promo-icon-bg circle b-0 btn-primary raised-sm mb-25">
                                <i class="fab fa-1 promo-icon text-black"></i>
                            </div>
                            <p class="box-title mb-15" style="font-weight: bold; font-size:20px">Trouvez votre article ou produit sur le site de votre choix.</p>
                        </div>
                        <div class="promo-container-big-sm pb-4">
                            <div class="promo-big icon-sm promo-icon-bg circle b-0 btn-primary raised-sm mb-25">
                                <i class="fab fa-2 promo-icon text-black"></i>
                            </div>
                            <p class="box-title mb-15" style="font-weight: bold; font-size:20px">Copiez et envoyez nous le lien de chaque article sélectionné via notre numéro whatsapp.</p>
                        </div>
                        <div class="promo-container-big-sm pb-4">
                            <div class="promo-big icon-sm promo-icon-bg circle b-0 btn-primary raised-sm mb-25">
                                <i class="fab fa-3 promo-icon text-black"></i>
                            </div>
                            <p class="box-title mb-15" style="font-weight: bold; font-size:20px">Recevez automatiquement un devis détaillé sur le montant à payer.</p>
                        </div>
                        <div class="promo-container-big-sm pb-4">
                            <div class="promo-big icon-sm promo-icon-bg circle b-0 btn-primary raised-sm mb-25">
                                <i class="fab fa-4 promo-icon text-black"></i>
                            </div>
                            <p class="box-title mb-15" style="font-weight: bold; font-size:20px">Validez le devis et procédez au paiement par Mobile Money, Paypal, virement bancaire ou Paylib.</p>
                        </div>
                    </div>
                </div><!-- / column -->
            </div><!-- / row -->
        </div><!-- / container -->
    </section><!-- / components -->

    <section  class="bg-img  section-small-screen mobile-hide" style="background-color: #fdfbe6">
        <div class="container">
            <center>
                <h3 data-aos="fade-down"><span class="text-black">Fonctionnement</span></h3>
            </center>
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-w-raised-img-top" data-aos="fade-up">
                        <div class="card-body">
                            <img class="card-raised-img-top rounded mb-30" src="{{asset('img/fonctionnement/1.webp')}}" alt="">
                            <p class="card-title product-title fs-20">
                                Trouvez votre article ou produit sur le site de votre choix.
                            </p>
                        </div><!-- / card-body -->
                    </div><!-- / card -->
                </div><!-- / column -->

                <div class="col-md-6">
                    <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-body">
                            <img class="card-raised-img-top rounded mb-30" src="{{asset('img/fonctionnement/2.webp')}}" alt="">
                            <p class="card-title product-title fs-20">
                                Copiez et envoyez nous le lien de chaque article sélectionné via notre numéro whatsapp.
                            </p>
                        </div><!-- / card-body -->
                    </div><!-- / card -->
                </div><!-- / column -->

                <div class="col-md-6">
                    <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                        <div class="card-body">
                            <img class="card-raised-img-top rounded mb-30" src="{{asset('img/fonctionnement/3.webp')}}" alt="">
                            <p class="card-title product-title fs-20">Recevez automatiquement un devis détaillé sur le montant à payer.</p>
                        </div><!-- / card-body -->
                    </div><!-- / card -->
                </div><!-- / column -->

                <div class="col-md-6">
                    <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="300">
                        <div class="card-body">
                            <img class="card-raised-img-top rounded mb-30" src="{{asset('img/fonctionnement/4.webp')}}" alt="">
                            <p class="card-title product-title fs-20">Validez le devis et procédez au paiement par Mobile Money, Paypal, virement bancaire ou Paylib.</p>
                        </div><!-- / card-body -->
                    </div><!-- / card -->
                </div><!-- / column -->
            </div><!-- / row -->
        </div><!-- / container -->
    </section>


    <section id="suivi-colis" class="md overflow-hidden bg-img jarallax" data-jarallax data-speed="0.8" style="background-color: #fdfbe6">
        <div class="container tablet-text-center">
            <div class="row v-center">
                <div class="col-md-12">
                    <br>
                    <div class="card card-w-bar">
                        <div class="card-body">
                            <div style="text-align: center" class="nav nav-tabs tab-w-bar">
                                <h2 class="mt-2 text-center"><span class="text-white"><center>Suivi de colis</center></span></h2>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane fade show active mt-20" id="suivi" role="tabpanel">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <form id="suiviColisForm">
                                                <div class="form-group">
                                                    <div class="col-lg-12">
                                                        <p style="color: black; font-weight: blod; font-size: 30px;">N° Colis</p>
                                                    </div>
                                                    <div class="col-lg-12 mt-4">
                                                        <input type="text" class="form-control" id="ncolis" name="numeroColis" placeholder="N° colis ici" required>
                                                    </div>
                                                    <br>
                                                    <button type="button" id="suivreColisBtn" class="btn btn-gradient-black m-y-10 mr-10 col-lg-6">Suivre</button><br>
                                                    <a href="/connexion" class="text-primary" style="cursor: pointer" id="toggleButton"> Suivre mon colis depuis mon compte</a>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="card w-raised-icon lg-icon card-yellow">
                                                <div class="card-body text-center">
                                                    <div class="raised-icon bg-glass-frosted icon-lg pos-center circle raised">
                                                        <i class="fas fa-paper-plane" style="color: black;"></i>
                                                    </div><br>
                                                    <p id="sens" class="mt-40" style="font-size: 20px; font-weight:bold;"></p>
                                                    <p id="statutColisAffiche" class="card-title mt-20" style="font-size: 20px; font-weight:bold;">Statut du colis </p>
                                                </div><!-- / card-body -->
                                            </div><!-- / card -->
                                        </div>
                                    </div>
                                </div><!-- / tab-pane -->
                            </div><!-- / tab-content -->
                        </div><!-- / card-body -->
                    </div><!-- / card -->
                </div><!-- / col-md-12 -->
            </div><!-- / row -->
        </div><!-- / container -->
    </section><!-- / section -->


    <section id="sections" data-jarallax data-speed="0.8" style="background-color: #fdfbe6;">
        <div class="container">
            <div id="testimonialCarousel" class="carousel">
                <div class="carousel-inner">
                    <!-- Carousel items -->
                    <div class="carousel-item active">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/ulrich.png')}}" alt="ulrich">
                                </a>
                                <p class="card-text mb-15">
                                    Excellent !!! Je ne vois pas d’autre mot ! Ils sont au top.
                                    Je recommande vivement. Ils sont professionnels et fiables.
                                    Merci Dedravo Express
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- Ulrich ZINSOU | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/berkeley.png')}}" alt="berkeley">
                                </a>
                                <p class="card-text mb-15">
                                    Top. Je ne vois pas autres adjectifs.
                                    Le service n'a nullement changé depuis des années.
                                    Bien au contraire il se bonifie avec le temps.
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- Berkeley Houngbo | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/avok.png')}}" alt="avok">
                                </a>
                                <p class="card-text mb-15">
                                    Service impeccable avec des délais respectés et souvent anticipés.
                                    J'ai été toujours satisfait et je recommande fortement.
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- Avok Cariel | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/gbenato.png')}}" alt="gbenato">
                                </a>
                                <p class="card-text mb-15">
                                    C'est toujours un plaisir de collaborer avec Dedravo, une entreprise très sérieuse qui s'assure de la satisfaction de ses clients. 10/10
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- AGONSANOU Gbenato | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/yasmine.png')}}" alt="yasmine">
                                </a>
                                <p class="card-text mb-15">
                                    Je vous les recommande vivement pour tous vos envois à destination de l’étranger.
                                    Service de qualité, rigueur dans l’exécution des missions.
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- Yamnickh Chadare | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/geraldo.png')}}" alt="geraldo">
                                </a>
                                <p class="card-text mb-15">
                                    Dedravo fait du bon travail. Ils sont très sérieux dans leurs travail, et je suis très content.
                                    Vraiment, en matière d'Express, c'est du EXPRESS !!
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- Geraldo DOVI | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/william.png')}}" alt="william">
                                </a>
                                <p class="card-text mb-15">
                                    Le service est rapide, efficace et sécurisé.
                                    En plus d'être bien traités, vous recevrez des conseils, des bons plans et des offres intéressantes.
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- Williams Quenum | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/meliza.png')}}" alt="meliza">
                                </a>
                                <p class="card-text mb-15">
                                    C’est un service exceptionnel que je recommande fortement.
                                    Je n’ai jamais eu de souci avec mes colis. Ils sont rapides, compétents et très à l’écoute.
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- Melizah Memena | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/marc.png')}}" alt="marc">
                                </a>
                                <p class="card-text mb-15">
                                    Commande reçue sans problème avec succès.
                                    Le service est rapide, fiable et bien organisé. Je recommande.
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- Marc-Elvis HOUNKPE | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="card card-w-raised-img-top" data-aos="fade-up" data-aos-delay="200">
                            <div class="card-body text-center">
                                <a href="#x" class="btn btn-circle btn-icon mt-3">
                                    <img src="{{asset('front/images/avis/gerard.png')}}" alt="gerard">
                                </a>
                                <p class="card-text mb-15">
                                    Passer des commandes sur Amazon est devenu un jeu d'enfant avec Dedravo Express.
                                    J'ai fait plusieurs commandes et je suis hyper content.
                                </p>
                                <p class="mb-0 fs-12 fw-regular">- Gérard AKPAKOUN | <span class="yellow-star">&#9733;&#9733;&#9733;&#9733;&#9733;</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn-dark carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Précédent</span>
                </button>
                <button class="btn-dark carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Suivant</span>
                </button>
            </div>
        </div>
    </section>

</div>

<script>
    const apiUrl = '{{ route('suivi-colis.submit') }}';
    const apiUrlExp = '{{ route('suivi-colisexp.submit') }}';
</script>
<script src="{{ asset('front/js/main.js') }}" defer></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" async></script>
<script>
        // Fonction pour détecter les appareils mobiles
        function isMobileDevice() {
            return window.matchMedia("(max-width: 768px)").matches;
        }

        // Fonction pour ajouter l'attribut loading="lazy" si sur mobile
        function applyLazyLoading() {
            const images = document.querySelectorAll('img');
            if (isMobileDevice()) {
                images.forEach(img => {
                    img.setAttribute('loading', 'lazy');
                });
            } else {
                images.forEach(img => {
                    img.removeAttribute('loading');
                });
            }
        }

        // Appliquer le chargement paresseux à l'ouverture de la page
        document.addEventListener('DOMContentLoaded', applyLazyLoading);

        // Appliquer le chargement paresseux lors du redimensionnement de la fenêtre
        window.addEventListener('resize', applyLazyLoading);
    </script>
@endsection
