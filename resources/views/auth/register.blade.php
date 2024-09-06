<!DOCTYPE html>
<html lang="fr">
<!-- Mirrored from kingstudio.ro/demos/glass-ui/templates/login-register.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 14 Jun 2024 09:53:23 GMT -->
<head>
    <!-- Meta -->
      <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Inscrivez-vous sur Dedravo Express pour profiter de nos services de livraison rapides et sécurisés. Créez votre compte et commencez dès aujourd'hui!">
    <!-- Favicon -->
    <link rel="icon" href="{{asset('front/images/favicon.webp')}}">
    <!-- Site Title -->
    <title>Inscription DEDRAVO EXPRESS</title>
    <!-- Bootstrap 5 Core CSS -->
    <link href="{{asset('front/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{asset('front/css/animate.min.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/aos.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/style.css')}}">
    <!-- Fonts -->
    <link rel="stylesheet" href="{{asset('front/css/fontawesome-all.min.css')}}" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/fontawesome.min.css">

    <!-- intl-tel-input CSS -->
    {{--  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/css/intlTelInput.css">  --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/css/intlTelInput.min.css">
    <!-- intl-tel-input JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.12/js/intlTelInput.min.js"></script>
    <link rel="canonical" href="https://dedravoexpress.com/inscription">

    <style>
    {{--  .input-with-icon {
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
    }  --}}

    .input-group {
    display: flex;
    align-items: center;
    position: relative; /* Assurez-vous que le positionnement est correct */
}

.input-group .input-group-prepend {
    display: flex;
    align-items: center;
}

.input-group .input-group-text {
    display: flex;
    align-items: center;
    background-color: #f7f7f7; /* Couleur de fond optionnelle */
    border: 1px solid #ced4da; /* Bordure optionnelle pour correspondre au design Bootstrap */
}

.input-group .form-control {
    flex: 1; /* Permet au champ de saisir de prendre l'espace restant */
    margin-left: 0; /* Enlève les marges si nécessaires pour aligner avec l'icône */
    border-radius: 0; /* Aligne le bord du champ avec celui de l'icône si besoin */
}

.input-group .toggle-password {
    display: none; /* Supprimez ou cachez cette classe si non utilisée pour le champ de téléphone */
}

    .input-group {
        position: relative;
    }

    .input-group .input-group-prepend,
    .input-group .input-group-text {
        display: flex;
        align-items: center;
    }

    .input-group .form-control {
        padding-right: 2.5rem; /* Espace pour l'icône à droite */
    }

    {{--  .input-group .fa-eye-slash {
        position: absolute;
        right: 0.75rem; /* Ajustez cette valeur selon vos besoins */
        cursor: pointer;
    }  --}}

    .input-group .toggle-password {
        position: absolute;
        right: 0.5rem; /* Ajustez la valeur pour l'espacement souhaité */
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
    }

    .password-rules {
        font-size: 14px;
        margin-top: 5px;
        color: #888;
        display: none;
      }
      .password-valid {
        color: green;
      }
      .iti {
        width: 100%;
     }
    .hidden {
        visibility: hidden;
    }
    .icon-yellow{
        color: #F9DD00;
    }
    .row {
        margin-left: -15px; /* Ajuste le marges négatives si besoin pour une grille parfaite */
        margin-right: -15px; /* Ajuste le marges négatives si besoin pour une grille parfaite */
    }

    .col-md-6 {
        padding-left: 15px; /* Assure que le padding des colonnes est bien appliqué */
        padding-right: 15px; /* Assure que le padding des colonnes est bien appliqué */
    }
    /* Couleur de fond par défaut pour tous les onglets */
    .nav-tabs .nav-link {
        color: #F9DD00;
        border: 1px solid #ddd; /* Bordure légère */
    }

    /* Couleur de fond pour l'onglet actif */
    .nav-tabs .nav-link.active {
        background-color: #F9DD00; /* Couleur pour l'onglet actif */
        color: black; /* Couleur du texte de l'onglet actif */
        border: 1px solid #F9DD00; /* Bordure pour l'onglet actif */
    }

    .checkbox-success{
        border: 1px solid;
        border-color: #F9DD00;
    }
  </style>
</head>

<body>

    <div id="loader-wrapper">
        <div id="loader"></div>
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
    </div>

    <a href="{{url('/')}}" class="top-logo"><img src="{{asset('front/images/logo.webp')}}" alt=""></a>
    <h1 class="hidden">Inscription</h1>
    <div class="pnf-container relative p-y-60 v-center bg-img" style="background-image: url(../front/images/blur-light.webp)">
        <div class="container p-y-70">
            <div class="m-x-auto" style="max-width: 550px;">
                <div class="card mb-15" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-body p-x-25">
                        <ul class="nav nav-tabs form-tabs text-center p-x-50" role="tablist">
                            <li class="nav-item m-x-auto">
                                <a class="nav-link rounded-sm active p-x-40" data-bs-toggle="tab" href="#tab-register" role="tab"><i class="fas fa-user-plus mr-5 va-middle"></i> <span class="va-middle">Particulier</span></a>
                            </li>

                            <li class="nav-item nav-tabs  m-x-auto">
                                <a class="nav-link rounded-sm p-x-40" data-bs-toggle="tab" href="#tab-registerR" role="tab"><i class="fas fa-building mr-5 va-middle"></i> <span class="va-middle">Entreprise</span></a>
                            </li>
                        </ul><!-- / nav tabs -->
                        <div class="tab-content">
                            <div class="tab-pane fade show active  mt-20 p-15" id="tab-register" role="tabpanel">
                                <form class="needs-validation" id="register-form3" novalidate action="{{ route('auth.register') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="typeUser" value="particulier">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user icon-yellow"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="nom" placeholder="Nom" required>
                                    </div>
                                    @error("nom")
                                        <small class="text-danger ml-2">{{ $message }}</small>
                                    @enderror
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user icon-yellow"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="prenom" placeholder="Prénom" required>
                                    </div>
                                    @error("prenom")
                                        <small class="text-danger ml-2">{{ $message }}</small>
                                    @enderror

                                    <div class="row">
                                        <div class="input-group col-md-6 mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope icon-yellow"></i></span>
                                            </div>
                                            <input type="email" class="form-control" name="email" placeholder="Email" required>
                                        </div>

                                        @error("email")
                                            <small class="text-danger ml-2">{{ $message }}</small>
                                        @enderror

                                        <div class="input-group col-md-6 mb-3">
                                            <input type="tel" name="numero" class="form-control" id="telephone" placeholder="Numéro de téléphone" style="border-radius: 0.5rem 0 0 0.5rem;" required>
                                        </div>

                                        @error("numero")
                                            <small class="text-danger ml-2">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-lock icon-yellow"></i></span>
                                        </div>
                                        <input type="password" id="passwordRegister2" class="form-control" name="password" placeholder="Mot de passe" required>
                                        <span class="fas fa-eye-slash" onclick="togglePassword('passwordRegister2')"></span>
                                    </div>
                                    @error("password")
                                        <small class="text-danger ml-2">{{ $message }}</small>
                                    @enderror
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-lock icon-yellow"></i></span>
                                        </div>
                                        <input type="password" id="passwordConfirmation" class="form-control" name="password_confirmation" placeholder="Confirmer mot de passe" required>
                                        <span class="fas fa-eye-slash" onclick="togglePassword('passwordConfirmation')"></span>
                                    </div>
                                    @error("password_confirmation")
                                        <small class="text-danger ml-2">{{ $message }}</small>
                                    @enderror

                                    <div class="row v-center">
                                        <div class="col-12 mb-25">
                                            <div class="ml-10">
                                                <label class="hidden"><input type="checkbox"></label>
                                                <input id="checkbox-register2" name="terms" type="checkbox"required>
                                                <label for="checkbox-register2">
                                                    <span> J'accepte les <a href="#x">Termes &amp; Conditions</a></span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary btn-block w-100" style="background-color: #F9DD00; color:black;"><i class="fas fa-user-plus mr-5"></i>S'inscrire</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane fade mt-20 p-15" id="tab-registerR" role="tabpanel">
                                <form class="needs-validation" id="register-form4" novalidate action="{{ route('auth.register') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="typeUser" value="entreprise">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user icon-yellow"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="nom" placeholder="Nom" required>
                                    </div>
                                    @error("nom")
                                        <small class="text-danger ml-2">{{ $message }}</small>
                                    @enderror
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-hashtag icon-yellow"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="ifu" placeholder="IFU" required>
                                    </div>
                                    @error("ifu")
                                        <small class="text-danger ml-2">{{ $message }}</small>
                                    @enderror
                                    <div class="row">
                                        <div class="input-group col-md-6 mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope icon-yellow"></i></span>
                                            </div>
                                            <input type="email" class="form-control" name="email" placeholder="Email" required>
                                        </div>

                                        @error("email")
                                            <small class="text-danger ml-2">{{ $message }}</small>
                                        @enderror

                                        <div class="input-group col-md-6 mb-3">
                                            <input type="tel" name="numero" class="form-control" id="phone" placeholder="Numéro de téléphone" style="border-radius: 0.5rem 0 0 0.5rem;" required>
                                        </div>

                                        @error("numero")
                                            <small class="text-danger ml-2">{{ $message }}</small>
                                        @enderror
                                    </div>

                                     <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-lock icon-yellow"></i></span>
                                        </div>
                                        <input type="password" id="passwordRegister3" class="form-control" name="password" placeholder="Mot de passe" required>
                                        <span class="fas fa-eye-slash" onclick="togglePassword('passwordRegister3')"></span>
                                    </div>
                                    @error("password")
                                        <small class="text-danger ml-2">{{ $message }}</small>
                                    @enderror
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-lock icon-yellow"></i></span>
                                        </div>
                                        <input type="password" id="passwordConfirmation1" class="form-control" name="password_confirmation" placeholder="Confirmer mot de passe" required>
                                        <span class="fas fa-eye-slash" onclick="togglePassword('passwordConfirmation1')"></span>
                                    </div>
                                    @error("password_confirmation")
                                        <small class="text-danger ml-2">{{ $message }}</small>
                                    @enderror

                                    <div class="row v-center">
                                        <div class="col-12 mb-25">
                                            <div class="ml-10">
                                                <label class="hidden"><input type="checkbox"></label>
                                                <input id="checkbox-register3" name="terms" type="checkbox" required>
                                                <label for="checkbox-register3"><span> J'accepte les <a href="#x">Termes &amp; Conditions</a></span></label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary btn-block w-100" style="background-color: #F9DD00; color:black;"><i class="fas fa-user-plus mr-5"></i>S'inscrire</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="mt-5 p-20 raised-sm">
                            <center><p class="mb-0"><a href="{{url('/connexion')}}">Connectez-vous</a></p></center>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- / full-height -->

    <!-- Core JavaScript -->
    <script src="{{asset('front/js/bootstrap.bundle.min.js')}}" defer></script>
    <script src="{{asset('front/js/theme.js')}}" defer></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" async></script>
    <!-- / Core JavaScript -->
    <script>
        function togglePassword(id) {
            const passwordField = document.getElementById(id);
            const toggleIcon = passwordField.nextElementSibling;

            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            } else {
                passwordField.type = "password";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            }
        }
    </script>

    <script>
    // Initialisez le plugin sur votre champ de téléphone avec les options nécessaires
    var input = document.querySelector("#telephone");
    input.value = "+33";
    var iti = window.intlTelInput(input, {
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        initialCountry: "fr",  // Sélection automatique du pays basée sur l'IP
        separateDialCode: false,  // Ne pas afficher le code pays séparément
        autoPlaceholder: "aggressive",  // Remplacement automatique du placeholder
        nationalMode: false,  // Toujours afficher le code pays
        formatOnDisplay: true,  // Formatage du numéro lors de l'affichage
        preferredCountries: ['us', 'gb', 'fr', 'de', 'es'],  // Pays préférés en haut de la liste
    });

    // Écoutez l'événement 'countrychange' pour mettre à jour le champ visible avec le numéro de téléphone complet
    input.addEventListener('countrychange', function(e) {
        var fullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164); // Obtenez le numéro de téléphone complet au format E.164
        document.getElementById("numero").value = fullNumber; // Mettez à jour la valeur du champ visible (numéro de téléphone)
    });
    // Au chargement initial de la page, assurez-vous de pré-remplir le numéro de téléphone complet s'il est déjà sélectionné
    var initialFullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164);
    document.getElementById("numero").value = initialFullNumber;
</script>

<script>
    // Initialisez le plugin sur votre champ de téléphone avec les options nécessaires
    var input = document.querySelector("#phone");
    input.value = "+33";
    var iti = window.intlTelInput(input, {
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        initialCountry: "fr",  // Sélection automatique du pays basée sur l'IP
        separateDialCode: false,  // Ne pas afficher le code pays séparément
        autoPlaceholder: "aggressive",  // Remplacement automatique du placeholder
        nationalMode: false,  // Toujours afficher le code pays
        formatOnDisplay: true,  // Formatage du numéro lors de l'affichage
        preferredCountries: ['us', 'gb', 'fr', 'de', 'es'],  // Pays préférés en haut de la liste
    });

    // Écoutez l'événement 'countrychange' pour mettre à jour le champ visible avec le numéro de téléphone complet
    input.addEventListener('countrychange', function(e) {
        var fullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164); // Obtenez le numéro de téléphone complet au format E.164
        document.getElementById("numero").value = fullNumber; // Mettez à jour la valeur du champ visible (numéro de téléphone)
    });

    // Au chargement initial de la page, assurez-vous de pré-remplir le numéro de téléphone complet s'il est déjà sélectionné
    var initialFullNumber = iti.getNumber(intlTelInputUtils.numberFormat.E164);
    document.getElementById("numero").value = initialFullNumber;

</script>
    <!-- aos -->
    <script src="{{asset('front/js/aos.js')}}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({ duration: 1200 });
        });
    </script>
    <!-- / aos -->


</body>
</html>
