<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Connectez-vous à Dedravo Express pour accéder à votre espace personnel, suivre l'évolution de vos colis, et gérer vos commandes en toute simplicité.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="icon" href="{{asset('front/images/favicon.webp')}}">
    <!-- Site Title -->
    <title>Connexion DEDRAVO EXPRESS</title>
    <!-- Bootstrap 5 Core CSS -->
    <link href="{{asset('front/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{asset('front/css/animate.min.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/aos.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/style.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/fontawesome.min.css">

    <!-- Fonts -->
    <link rel="stylesheet" href="{{asset('front/css/fontawesome-all.min.css')}}" type="text/css">
    <link rel="canonical" href="https://dedravoexpress.com/connexion">

    <style>
        <style>
            .input-with-icon {
              position: relative;
            }
            .input-with-icon input {
              padding-right: 30px; /* Ajuster la largeur pour accommoder l'icône */
            }
            .input-with-icon .toggle-password {
              position: absolute;
              top: 50%;
              right: 10px;
              transform: translateY(-50%);
              cursor: pointer;
            }
            .hidden {
                visibility: hidden;
            }
            .icon-yellow{
                color: #F9DD00;
            }
    </style>
</head>

<body>

    <div id="loader-wrapper">
        <div id="loader"></div>
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
    </div>

    <a href="{{('/')}}" class="top-logo"><img src="{{asset('front/images/logo.webp')}}" alt=""></a>
    <h1 class="hidden">Connexion</h1>
    <div class="pnf-container relative p-y-60 v-center bg-img" style="background-image: url(../front/images/blur-light.webp)">
        <div class="container p-y-70">
            <div class="m-x-auto" style="max-width: 500px;">
                <div class="card mb-15" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-body p-x-25">
                        <ul class="nav nav-tabs nav-pills form-tabs text-center p-x-50" role="tablist">
                            <li class="nav-item m-x-auto">
                                <a class="nav-link rounded-sm active p-x-40" data-bs-toggle="tab" role="tab" style="background-color: #F9DD00; color:black;"><i class="fas fa-user mr-5 va-middle"></i> <span class="va-middle">Connexion</span></a>
                            </li>
                        </ul><!-- / nav tabs -->
                        <div class="tab-content">
                            <div class="tab-pane fade show active mt-20 p-15" id="tab-sign-in" role="tabpanel">

                                <form action="{{route('auth.dologin')}}" method="POST" class="needs-validation" id="login-form3" novalidate>
                                    @csrf
                                     <div class="mt-1">
                                        @include('alerts.alert-message')
                                     </div>
                                     <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-envelope icon-yellow"></i></span>
                                        </div>
                                        <input type="email" class="form-control" name="email" placeholder="Email" required>
                                        @error("email")
                                            <small class="text-danger ml-2">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-10 input-with-icon">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-lock icon-yellow"></i></span>
                                            </div>
                                            <input type="password" id="passwordConfirmation" class="form-control" name="password" placeholder="Mot de passe" required>
                                            <div class="input-group-append">
                                                <span class="toggle-password fas fa-eye-slash" onclick="togglePassword('passwordConfirmation')" style="cursor: pointer;"></span>
                                            </div>
                                        </div>
                                        @error("password")
                                            <small class="text-danger ml-2">{{ $message }}</small>
                                        @enderror
                                    </div>


                                    <div class="mb-35">
                                        <a href="{{ route('app_forgotpassword') }}">Mot de passe oublié ?</a>
                                    </div>

                                    <div class="row v-center mt-20">
                                        {{--  <div class="col-12 mb-25">
                                            <div class="checkbox checkbox-primary ml-10">
                                                <label class="hidden"><input type="checkbox"></label>
                                                <input id="checkbox-login2" type="checkbox">
                                                <label for="checkbox-login2"><span>Se rappeler de moi</span></label>
                                            </div>
                                        </div>  --}}
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary text-black btn-block w-100"><i class="fas fa-sign-in-alt mr-5"></i> Se connecter</button>
                                        </div>
                                    </div>
                                </form>
                                <div class="mt-50 p-20 bg-white-glass rounded-sm raised-sm">
                                    <center><p class="mb-0">Pas de compte ? <a href="{{url('/inscription')}}">Inscrivez-vous</a></p></center>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- / full-height -->

    <!-- Core JavaScript -->
    <script src="{{asset('front/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('front/js/theme.js')}}"></script>
    <!-- / Core JavaScript -->

    <!-- aos -->
    <script src="{{asset('front/js/aos.js')}}"></script>
    <script>
        AOS.init({
          duration: 1200,
        })
    </script>
    <!-- / aos -->

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling.querySelector('.toggle-password');

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>
</body>
</html>
