@extends("app")

@section("content")
<style>
    .outer-circle {
        width: 25px;
        height: 25px;
        border: 2px solid #ccc;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .circle-icon {
        width: 15px; /* Diamètre du cercle */
        height: 15px; /* Diamètre du cercle */
        background-color: #F9DD00; /* Couleur de fond */
        border-radius: 50%; /* Pour créer un cercle */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .circle-icon i {
        font-size: 10px;
        color: #FFF;
    }

    .custom-btn {
        background-color: #F9DD00;
        border-color: #F9DD00;
        color: #000;
    }

    .custom-btn:hover {
        background-color: #e6c100;
        border-color: #e6c100;
        color: #000;
    }
</style>

<main role="main" class="main-content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12">
          <h2 class="mb-2 page-title">Clients</h2>
          <div class="row my-4">
            <div class="col-md-6">
                <a href="" style="text-decoration: none; color: inherit;">
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h4 class="text-muted text-bold mb-1" >Particuliers</h4>
                                    <h3 class="card-title mb-0">{{$clientsParticuliers}}</h3>
                                </div>
                                <div class="col-4 text-right">
                                    <i class="fas fa-users icon-yellow mb-0" style="font-size:32px;"></i>
                                </div>
                            </div> <!-- /. row -->
                        </div> <!-- /. card-body -->
                    </div>
                </a>
                <!-- /. card -->
            </div> <!-- /. col -->
            <div class="col-md-6">
                <a href="" style="text-decoration: none; color: inherit;">
                    <div class="card shadow mb-4">
                        <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="text-muted text-bold mb-1" >Entreprises</h4>
                                <h3 class="card-title mb-0">{{$clientsEntreprises}}</h3>
                            </div>
                            <div class="col-4 text-right">
                                <i class="fas fa-building icon-yellow mb-0" style="font-size:32px;"></i>
                            </div>
                        </div> <!-- /. row -->
                        </div> <!-- /. card-body -->
                    </div> <!-- /. card -->
                </a>
            </div> <!-- /. col -->

        </div>

          <div class="row my-4">
            <!-- Small table -->
            <div class="col-md-12">
              <div class="mt-1">
                @include('alerts.alert-message')
              </div>
              <div class="card shadow">
                <div class="card-body">
                  <!-- table -->
                  <div class="d-flex justify-content-end">

                    @if(auth()->user()->hasPermission('importation_des_clients'))
                        <a href="#" class="btn btn-outline-success mr-2 mt-2 mb-4 btn-long fw-bold" data-toggle="modal" data-target="#importerClient">
                        <i class="fas fa-download text-black mr-2" style="font-size:16px;"></i> Importer
                        </a>
                    @endif
                        <a href="#" class="btn btn-outline-warning mr-2 mt-2 mb-4 btn-long fw-bold dropdown-toggle" data-toggle="dropdown">
                        <i class="fas fa-upload" style="font-size:16px;"></i> Exporter
                        </a>

                    <div class="dropdown-menu">
                        @if(auth()->user()->hasPermission('exportation_des_clients'))
                            <a class="dropdown-item" href="{{ route('export-pdf') }}">PDF</a>
                        @endif
                        {{--  @if(auth()->user()->hasPermission('exportation_excel_des_clients'))
                             <a class="dropdown-item" href="{{ route('users.export') }}">Excel</a>
                        @endif  --}}
                    </div>

                    @if(auth()->user()->hasPermission('ajout_des_clients'))
                        <a href="" class="btn mt-2 mb-4 btn-long fw-bold custom-btn " data-toggle="modal" data-target=".modal-client">
                            <i class="fas fa-user-plus" style="font-size:16px;"></i> Ajouter un client
                        </a>
                    @endif
                </div>
                <div class="tablediv">
                    <table class="table datatables" id="dataTable-1">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Intitulé</th>
                            <th>Type</th>
                            <th>E-mail</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($clients as $user)
                            <tr>
                              <td>
                                <div class="outer-circle">
                                  <div class="circle-icon" data-toggle="modal" data-target="#userModal{{ $user->id }}">
                                      <i style="color: black" class="fas fa-plus"></i>
                                  </div>
                                  <div class="modal fade" id="userModal{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="userModalLabel{{ $user->id }}" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                          <div class="modal-content">
                                              <div class="modal-header">
                                                  <h5 class="modal-title" id="userModalLabel{{ $user->id }}">Détails de {{ $user->nom }} {{ $user->prenom }}</h5>
                                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                      <span aria-hidden="true">&times;</span>
                                                  </button>
                                              </div>
                                              <div class="modal-body">
                                                  <table class="table">
                                                      <tbody>
                                                          <tr>
                                                              <td>Numéro Client :</td>
                                                              <td>{{ $user->id }}</td>
                                                          </tr>
                                                          <tr>
                                                              <td>Nom :</td>
                                                              <td>{{ $user->nom ?? "" }} {{ $user->prenom ?? "" }}</td>
                                                          </tr>
                                                          <tr>
                                                              <td>Type :</td>
                                                              <td>{{ $user->typeUser ?? "" }}</td>
                                                          </tr>
                                                          <tr>
                                                              <td>Email :</td>
                                                              <td>{{ $user->email }}</td>
                                                          </tr>
                                                          <tr>
                                                              <td>Téléphone :</td>
                                                              <td>{{ $user->numero }}</td>
                                                          </tr>
                                                          <tr>
                                                              <td>Adresse :</td>
                                                              <td>{{ $user->adresse }}</td>
                                                          </tr>
                                                      </tbody>
                                                  </table>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                </div>
                              </td>

                              <td>{{ $user->nom ?? "" }} {{ $user->prenom ?? "" }}</td>
                              <td>{{ $user->typeUser ?? "" }}</td>
                              <td>{{ $user->email }}</td>
                              <td>{{ $user->numero }}</td>
                              <td>{{ $user->adresse }}</td>
                              <td>
                                @if(auth()->user()->hasPermission('modification_des_clients'))
                                    <a href="" style="text-decoration:none" class="fw-bold" data-toggle="modal" data-target=".modal-userM{{ $user->id }}">
                                    <i class="fas fa-edit text-success" style="font-size:24px;"></i>
                                    </a>
                                @endif
                              </td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                </div>

                </div>
              </div>
            </div> <!-- simple table -->
          </div> <!-- end section -->
        </div> <!-- .col-12 -->
      </div> <!-- .row -->
    </div> <!-- .container-fluid -->

    {{--  ajout de client  --}}
    <div class="modal fade modal-client modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="defaultModalLabel">Ajouter un client</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-lg-6" style="cursor: pointer">
                <div class="card" id="card-particulier" onclick="choixClientaAjouter('particulier')">
                  <div class="card-body" style="font-weight: bold">
                    <center>Particulier</center>
                  </div>
                </div>
              </div>
              <div class="col-lg-6" style="cursor: pointer">
                <div class="card" id="card-entreprise" onclick="choixClientaAjouter('entreprise')">
                  <div class="card-body" style="font-weight: bold">
                    <center>Entreprise</center>
                  </div>
                </div>
              </div>
            </div>

            <!-- Form Particulier -->
            <form method="POST" action="ajouter-client">
              @csrf
              <div class="contenu2" style="display: none;">
                <input type="hidden" id="selectedType" name="typeChoisi" value="">
                <input type="hidden" name="role_id" value="2">
                <label class="form-label mt-4" for="basicFullname">Nom</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" name="nomParticulier" placeholder="Nom" aria-label="Nom" aria-describedby="basic-addon1">
                </div>
                <label class="form-label mt-1" for="basicFullname">Prénoms</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" name="prenomParticulier" placeholder="Prénoms" aria-label="Prénoms" aria-describedby="basic-addon1">
                </div>
                <label class="form-label mt-1" for="basicFullname">Email</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-envelope" style="font-size:16px;"></i></span>
                  </div>
                  <input type="email" class="form-control" name="emailParticulier" placeholder="Email" aria-label="Email" aria-describedby="basic-addon1">
                </div>
                <label class="form-label mt-1" for="basicFullname">Téléphone</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-phone" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" name="numeroParticulier" placeholder="Téléphone" aria-label="Téléphone" aria-describedby="basic-addon1">
                </div>
                <label class="form-label mt-1" for="basicFullname">Adresse</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-map-pin" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" name="adresseParticulier" placeholder="Adresse" aria-label="Adresse" aria-describedby="basic-addon1">
                </div>
                <div class="d-flex justify-content-end">
                  <button type="submit" class="btn btn-primary"><i class="fas fa-plus" style="font-size:16px;"></i>Ajouter</button>
                </div>
              </div>
            </form>

            <!-- Form Entreprise -->
            <form method="POST" action="ajouter-client">
              @csrf
              <div class="contenu3" style="display: none;">
                <input type="hidden" id="selectedType" name="typeChoisi" value="">
                <input type="hidden" name="role_id" value="2">
                <label class="form-label mt-4" for="basicFullname">Nom</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" name="nomEntreprise" placeholder="Nom" aria-label="Nom" aria-describedby="basic-addon1">
                </div>
                <label class="form-label mt-1" for="basicFullname">IFU</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                  </div>
                  <input type="number" maxlength="13" minlength="13" class="form-control" name="ifuEntreprise" placeholder="IFU" aria-label="IFU" aria-describedby="basic-addon1" minlength="13" maxlength="13">
                </div>
                <label class="form-label mt-1" for="basicFullname">Email</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-envelope" style="font-size:16px;"></i></span>
                  </div>
                  <input type="email" class="form-control" name="emailEntreprise" placeholder="Email" aria-label="Email" aria-describedby="basic-addon1">
                </div>
                <label class="form-label mt-1" for="basicFullname">Téléphone</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-phone" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" name="numeroEntreprise" placeholder="Téléphone" aria-label="Téléphone" aria-describedby="basic-addon1">
                </div>
                <label class="form-label mt-1" for="basicFullname">Adresse</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-map-pin" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" name="adresseEntreprise" placeholder="Adresse" aria-label="Adresse" aria-describedby="basic-addon1">
                </div>
                <div class="d-flex justify-content-end">
                  <button type="submit" class="btn btn-primary"><i class="fas fa-plus" style="font-size:16px;"></i>Ajouter</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>


   {{--  Modifier un client  --}}
   @foreach($clients as $user)
    <div class="modal fade modal-userM{{ $user->id }} modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="defaultModalLabel">Modifier un client</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST" action="modifier-client/{{ $user->id }}">
              @csrf
              @method('PUT')
              <input type="hidden" name="typeUser" value="{{ $user->typeUser }}">
              <div class="list-group list-group-flush my-n3 ">
                <label class="form-label  mt-4" for="basicFullname">Nom</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" placeholder="Nom" value="{{ $user->nom ?? '' }}" name="nom" aria-label="Nom" aria-describedby="basic-addon1" reqiured>
                </div>
                @if($user->typeUser == "particulier")
                  <label class="form-label  mt-1" for="basicFullname">Prénoms</label>
                  <div class="input-group mb-3">
                      <div class="input-group-prepend">
                        <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                      </div>
                      <input type="text" class="form-control" placeholder="prenom" value="{{ $user->prenom ?? '' }}" name="prenom" aria-label="prenom" aria-describedby="basic-addon1" reqiured>
                  </div>
                  @else
                  <label class="form-label  mt-1" for="basicFullname">IFU</label>
                  <div class="input-group mb-3">
                      <div class="input-group-prepend">
                        <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                      </div>
                      <input type="number" maxlength="13" class="form-control" placeholder="ifu" value="{{ $user->ifu ?? '' }}" name="ifu" aria-label="ifu" aria-describedby="basic-addon1" reqiured>
                  </div>
                @endif

                <label class="form-label mt-1" for="basicFullname">Email</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-envelope" style="font-size:16px;"></i></span>
                  </div>
                  <input type="email" readonly class="form-control" placeholder="email" value="{{ $user->email }}" name="email" aria-label="email" aria-describedby="basic-addon1" reqiured>
                </div>


                <label class="form-label mt-1" for="basicFullname">Téléphone</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-phone" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" placeholder="telephone" value="{{ $user->numero }}"  name="numero" aria-label="telephone" aria-describedby="basic-addon1" reqiured>
                </div>

                <label class="form-label mt-1" for="basicFullname">Adresse</label>
                <div class="input-group mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-map-pin" style="font-size:16px;"></i></span>
                  </div>
                  <input type="text" class="form-control" placeholder="Adresse" value="{{ $user->adresse }}" name="adresse" aria-label="Adresse" aria-describedby="basic-addon1" reqiured>
                </div>

                <div class="d-flex justify-content-end">
                  <button type="submit" class="btn btn-primary"><i class="fas fa-edit" style="font-size:16px;"></i>Modifier</button>
                </div>
              </div>
            </form>
        </div>
        </div>
      </div>
      </div>

    </main>
  @endforeach


  <!-- Modal suppression -->
  <div class="modal fade" id="importerClient" tabindex="-1" role="dialog" aria-labelledby="suppressionCommandeTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="suppressionCommandeTitle"><i class="fas fa-download" style="font-size:16px;"></i>&nbsp;&nbsp;Importation</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="container mt-3">
            <form action="{{ route('excel.import') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <input class="form-control" type="file" name="file">
              </div>
              <button type="submit" class="btn btn-success float-right mb-3">
                Importer
              </button>
            </form>
          </div>
        </div>
    </div>
  </div>

@endsection
