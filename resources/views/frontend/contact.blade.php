@extends("front")

@section('title', 'Contact DEDRAVO EXPRESS')

@section('meta_description', 'Contactez-nous facilement pour toute question ou demande. Découvrez nos coordonnées, notre formulaire en ligne, et notre service client dédié pour vous aider.')

@section('canonical_url', 'https://dedravoexpress.com/contact')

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

    .icon-yellow{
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
            <h1 class="page-title mb-15 text-dark mobile-size" data-aos="fade-down" style="padding-left: 15%; margin-top:-60px;">Contact</h1>
            <h6 class="page-title text-dark mobile-size" data-aos="fade-down" style="padding-left: 15%;">
                Nous sommes à votre disposition pour répondre à toutes vos questions et préoccupations. N'hésitez pas à nous contacter via notre formulaire ou directement par whatsapp !
            </h6>
        </div>
        <div class="col-md-3 col-lg-5 z-index-0">
            <div class="picture-img pic-mobile" style="">
                <img src="{{ asset('front/images/manP.webp') }}" alt="" class="mb-25 p-5" data-aos="fade-up" id="first-image" data-aos-delay="100">
            </div>
        </div>
    </div>
    <div class="wave-image">
        <img src="{{ asset('front/images/wave1.webp') }}" alt="">
    </div>
</header>

<div class="main-container p-0">
    <section id="contact" class="lg bg-img jarallax overflow-hidden" data-jarallax data-speed="0.8" style="background-color: #fdfbe6">
        <div class="container relative">
            <div class="row v-center">
                <div class="col-lg-6 tablet-lg-top-45">
                      <div class="mt-1">
                        @include('alerts.alert-message')
                      </div>
                    {{--  <div class="promo-container-big-sm">
                        <div class="promo-big icon-sm promo-icon-bg circle b-0 btn-primary raised-sm mb-25">
                                <a href="https://wa.me/message/BYYDIPQDAFK6L1"><i class="fab fa-whatsapp promo-icon text-white"></i></a>
                                <h6 class="box-title mb-15">Contactez-nous via whatsApp</h6>
                        </div>
                    </div>  --}}
                        <div class="promo-box p-y-10 p-x-0 promo-left bg-transparent mb-15 no-shadow no-blur relative" data-aos="fade-up" data-aos-delay="300">
                            <div class="promo-container-big-sm">
                                <div class="promo-big icon-sm promo-icon-bg circle b-0 btn-primary raised-sm mb-25">
                                    <i class="fab fa-whatsapp promo-icon text-white"></i>
                                </div>
                                <h6 class="box-title mb-15">WhatsApp</h6>
                                <p class="box-description mb-5">
                                    <span>Cliquez-ici</span> <i class="fas fa-hand-point-right icon-yellow" style="font-size:18px"></i> <a href="https://wa.me/message/BYYDIPQDAFK6L1" class="text-link fw-bold">Dedravo Shopping And Express Shipping</a>
                                </p>
                            </div>
                        </div>

                      <h2 style="margin-bottom: 10%; color:black;" data-aos="fade-up">Nos Adresses</h2>
                    <div class="promo-box p-y-10 p-x-0 promo-left bg-transparent mb-15 no-shadow no-blur relative" data-aos="fade-up" data-aos-delay="300">
                        <div class="promo-container-big-sm">
                            <div class="promo-big icon-sm promo-icon-bg circle b-0 btn-primary raised-sm mb-25">
                                <i class="fas fa-map-marker promo-icon text-white"></i>
                            </div>
                            <h6 class="box-title mb-15">Bénin</h6>
                            <p class="box-description mb-5">
                                <span>Téléphone :</span> <a href="#x" class="text-link fw-bold">+229 50 02 57 27</a>
                            </p>
                            <p class="box-description">
                                <span>Adresse :</span> <a href="https://maps.app.goo.gl/t4bPQCMJWDrbS2Mt5" class="text-link fw-bold">CADJEHOUN APRES CARREFOUR BON PASTEUR COTONOU</a>
                            </p>
                        </div>
                    </div>

                    <div class="promo-box p-y-10 p-x-0 promo-left bg-transparent mb-15 no-shadow no-blur relative" data-aos="fade-up" data-aos-delay="300">
                        <div class="promo-container-big-sm">
                            <div class="promo-big icon-sm promo-icon-bg circle b-0 btn-primary raised-sm mb-25">
                                <i class="fas fa-map-marker promo-icon text-white"></i>
                            </div>
                            <h6 class="box-title mb-15">France</h6>
                            <p class="box-description mb-5">

                                <span>Téléphone :</span> <a href="#x" class="text-link fw-bold">+33 7 55 79 87 94</a> / <a href="#x" class="text-link fw-bold">+33 7 52 87 19 12</a>
                            </p>
                            <p class="box-description mb-5">
                                <span>E-mail :</span> <a href="#x" class="text-link fw-bold">info@dedravoexpress.com</a>
                            </p>
                            <p class="box-description">
                                <span>Adresse :</span> <a href="#x" class="text-link fw-bold">4 RUE DE LA POINTE NOISY LE SEC 93130</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="promo-box bg-glass p-40" data-aos="fade-up" data-aos-delay="400">
                        <form class="needs-validation" id="form-validation3" novalidate="novalidate" method="POST" action="{{url('/contact')}}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user icon-yellow"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="contact-name3" name="nom" placeholder="Nom" required="">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group">
                                         <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-envelope icon-yellow"></i></span>
                                        </div>
                                        <input type="email" class="form-control" id="contact-email3" name="email" placeholder="Email" required="">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="input-group">
                                         <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-info-circle icon-yellow"></i></span>
                                        </div><!--/ input-group-prepend -->
                                        <input type="text" class="form-control" id="contact-subject3" name="sujet" placeholder="Sujet">
                                    </div>
                                </div>
                            </div><!-- / row -->
                            <div class="input-group prepend-w-textarea">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-comment-dots icon-yellow"></i></span>
                                </div><!--/ input-group-prepend -->
                                <textarea id="contact-message3" class="form-control" name="message" rows="5" placeholder="Message" required=""></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-submit text-black">Envoyer</button>

                            </div>
                        </form>

                    </div><!-- / promo-box -->
                </div>
            </div><!-- / row -->
        </div><!-- / container -->
    </section>

</div>

@endsection
