<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Réinitialisez votre mot de passe en toute sécurité. Entrez votre e-mail pour recevoir des instructions détaillées sur la création d'un nouveau mot de passe.">
    <link rel="icon" href="favicon.ico">
    <title>Réinitialisation du mot de passe</title>
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="{{asset('css/simplebar.css')}}">
    <!-- Fonts CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{asset('css/feather.css')}}">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="{{asset('css/daterangepicker.css')}}">
    <!-- App CSS -->
    <link rel="stylesheet" href="{{asset('css/app-light.css')}}" id="lightTheme">
    <link rel="stylesheet" href="{{asset('css/app-dark.css')}}" id="darkTheme" disabled>
    <link rel="canonical" href="https://dedravoexpress.com/forgot-password">
   <style>
    .hidden {
        visibility: hidden;
    }
   </style>
  </head>
  <body class="light ">
    <div class="wrapper vh-100">
      <div class="row align-items-center h-100">
        <div class="card col-lg-6 col-md-8 col-10 mx-auto">
            <div class="card-body text-center">
                <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ url('/') }}">
                    <img src="{{ asset('img/logo.svg') }}" width="50%" alt="Logo">
                </a>
                <h2 class="my-3">Email</h2>
                <h1 class="hidden">Mot de passe oublié</h1>

                <form action="{{route('app_forgotpasswordPost')}}" method="POST" class="text-left">
                    @csrf
                    <p class="text-muted">Entrez votre email</p>
                    @include('alerts.alert-message')
                    <div class="form-group">
                        <label for="inputEmail" class="sr-only">Email address</label>
                        <input type="email" name="email" id="inputEmail" class="form-control form-control-lg" placeholder="Email" required autofocus>
                    </div>
                    <button class="btn btn-lg btn-block" style="background-color: #F9DD00; color: black;" type="submit">Réinitialiser</button>
                </form>

                <p class="mt-5 mb-3 text-muted">© Dedravo Express 2024</p>
            </div>
        </div>

      </div>
    </div>
    <script src="{{asset('js/jquery.min.js')}}"></script>
    <script src="{{asset('js/popper.min.js')}}"></script>
    <script src="{{asset('js/moment.min.js')}}"></script>
    <script src="{{asset('js/bootstrap.min.js')}}"></script>
    <script src="{{asset('js/simplebar.min.js')}}"></script>
    <script src="{{asset('js/jquery.stickOnScroll.js')}}"></script>
    <script src="{{asset('js/tinycolor-min.js')}}"></script>
    <script src="{{asset('js/config.js')}}"></script>
    <script src="{{asset('js/apps.js')}}"></script>
  </body>
</html>

