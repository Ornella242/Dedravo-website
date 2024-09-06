@extends("app")

@section("content")


<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-8">
                <h2 class="h3 mb-4 page-title">Profil</h2>
                <div class="my-4">
                    <div class="mt-1">
                        @include('alerts.alert-message')
                    </div>
                    <h6>Informations personnelles</h6>
                    <br>
                    <div class="ml-4"> 
                        <form action="/modifier-profil" method="post">
                            @csrf
                            @method('PUT')
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="firstname">Prénom</label>
                                    <input type="text" id="firstname" name="prenom" class="form-control" value="{{ old('prenom', Auth::user()->prenom) }}" placeholder="Brown">
                                    @if ($errors->has('prenom'))
                                        <div class="text-danger">{{ $errors->first('prenom') }}</div>
                                    @endif
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="lastname">Nom</label>
                                    <input type="text" id="lastname" name="nom" class="form-control" value="{{ old('nom' ,Auth::user()->nom) }}" placeholder="Asher">
                                    @if ($errors->has('nom'))
                                        <div class="text-danger">{{ $errors->first('nom') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="inputEmail4">E-mail</label>
                                    <input type="email" name="email" readonly class="form-control" id="inputEmail4" value="{{ Auth::user()->email }}" placeholder="brown@asher.me">
                                    @if ($errors->has('email'))
                                        <div class="text-danger">{{ $errors->first('email') }}</div>
                                    @endif
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="inputEmail4">Téléphone</label>
                                    <input type="phone" name="numero" class="form-control" id="inputPhone" value="{{ old('numero' , Auth::user()->numero) }}" placeholder="+22900000000">
                                    @if ($errors->has('numero'))
                                        <div class="text-danger">{{ $errors->first('numero') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputAddress5">Adresse</label>
                                <input type="text" class="form-control" name="adresse" id="inputAddress5" value="{{ old('adresse', Auth::user()->adresse) }}" placeholder="">
                                @if ($errors->has('adresse'))
                                        <div class="text-danger">{{ $errors->first('adresse') }}</div>
                                    @endif
                            </div>

                            <button type="submit" class="btn btn-primary float-right">Enregistrer les modifications</button>
                        </form>
                    </div>
                    <br>
                    <br>
                    <hr>
                    <h6>Mot de passe</h6>
                    <br>
                    <div class="ml-4"> 
                        <form action="/modifier-mdp" method="POST">
                            @csrf
                            @method("PUT")
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inputPassword4">Ancien mot de passe</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="inputPassword4" name="old_password">
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="fas fa-eye" id="toggleOldPassword" style="cursor: pointer;"></i>
                                                </span>
                                            </div>
                                        </div>
                                        @if ($errors->has('old_password'))
                                            <div class="text-danger">{{ $errors->first('old_password') }}</div>
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <label for="inputPassword5">Nouveau mot de passe</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="inputPassword5" name="new_password">
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="fas fa-eye" id="toggleNewPassword" style="cursor: pointer;"></i>
                                                </span>
                                            </div>
                                        </div>
                                        @if ($errors->has('new_password'))
                                            <div class="text-danger">{{ $errors->first('new_password') }}</div>
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <label for="inputPassword6">Confirmer le mot de passe</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="inputPassword6" name="new_password_confirmation">
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="fas fa-eye" id="toggleConfirmPassword" style="cursor: pointer;"></i>
                                                </span>
                                            </div>
                                        </div>
                                        @if ($errors->has('new_password_confirmation'))
                                            <div class="text-danger">{{ $errors->first('new_password_confirmation') }}</div>
                                        @endif
                                    </div>
                                    <button type="submit" class="btn btn-primary float-right mt-2">Enregistrer</button>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2">Exigences de mot de passe</p>
                                    <p class="small text-muted mb-2"> Pour créer un nouveau mot de passe, vous devez remplir toutes les conditions suivantes : </p>
                                    <ul class="small text-muted pl-4 mb-0">
                                        <li>Minimum 8 caractères </li>
                                        <li>Au moins un numéro</li>
                                        <li>Au moin un majuscule</li>
                                        <li>Au moins un caractère spécial</li>
                                    </ul>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleOldPassword = document.getElementById('toggleOldPassword');
        const toggleNewPassword = document.getElementById('toggleNewPassword');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const oldPassword = document.getElementById('inputPassword4');
        const newPassword = document.getElementById('inputPassword5');
        const confirmPassword = document.getElementById('inputPassword6');

        toggleOldPassword.addEventListener('click', function () {
            const type = oldPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            oldPassword.setAttribute('type', type);
            this.classList.toggle('fe-eye-off');
        });

        toggleNewPassword.addEventListener('click', function () {
            const type = newPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            newPassword.setAttribute('type', type);
            this.classList.toggle('fe-eye-off');
        });

        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.classList.toggle('fe-eye-off');
        });

        // Save the active tab in a cookie
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            var activeTab = $(e.target).attr('href');
            document.cookie = "activeTab=" + activeTab;
        });

        // Load the active tab from the cookie
        var activeTab = document.cookie.replace(/(?:(?:^|.*;\s*)activeTab\s*\=\s*([^;]*).*$)|^.*$/, "$1");
        if (activeTab) {
            $('a[href="' + activeTab + '"]').tab('show');
        } else {
            $('#profile-tab').tab('show'); // Default to the profile tab
        }
    });
</script>

@endsection
