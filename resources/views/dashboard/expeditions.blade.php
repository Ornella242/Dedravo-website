@extends("app")

@section("content")
<style>
    .color{
        background-color: #F9DD00;
    }
    .custom-btn {
        background-color: #F9DD00;
        border-color: #F9DD00;
        color: #000;
    }

    .custom-btn:hover {
        background-color: #f9dd00;
        border-color: #e6c100;
        color: #fff;
    }
</style>

<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h3 mb-3 page-title">Expéditions</h2>
                <div class="row mb-4 items-align-center">
                    <div class="col-md">
                    <ul class="nav nav-pills justify-content-start">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === null || request()->segment(2) === 'expedition' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/expeditions">Toutes <span class="badge badge-pill text-black ml-2 pt-2">{{ countExpeditions() }}</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === 'en-attentes' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/expeditions/en-attentes">En attentes <span class="badge badge-pill bg-white border text-muted ml-2 pt-2">{{ countExpeditionsEnAttentes() }}</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === 'en-expeditions' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/expeditions/en-expeditions">En expéditions <span class="badge badge-pill bg-white border text-muted ml-2 pt-2">{{ countExpeditionsEnExpeditions() }}</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === 'receptionnees' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/expeditions/receptionnees">Receptionnées <span class="badge badge-pill bg-white border text-muted ml-2 pt-2">{{ countExpeditionsReceptionnees() }}</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === 'livrees' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/expeditions/livrees">Livrées<span class="badge badge-pill bg-white border text-muted ml-2 pt-2">{{ countExpeditionsLivrees() }}</span></a>
                        </li>
                    </ul>
                    </div>
                </div>

                <div class="mt-1">
                    @include('alerts.alert-message')

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <div class="card shadow">
                    <div class="card-body">
                        <!-- @if(auth()->user()->hasPermission('ajout_des_expeditions')) -->
                            <div class="d-flex justify-content-end">
                                <a href="" class="btn mt-2 mb-4 btn-long fw-bold custom-btn" data-toggle="modal" data-target=".modal-expedition">
                                    <i class="fas fa-shopping-cart"></i> Ajouter une expédition
                                </a>
                            </div>
                        <!-- @endif -->
                        <div class="tablediv">
                            <table class="table datatables" id="dataTable-1">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Client</th>
                                        <th>Produit</th>
                                        <th>Commission</th>
                                        <th>Date Expédition</th>
                                        <th>Date Réception</th>
                                        <th>Statut</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expeditions as $expedition)
                                        <tr>
                                            <td><a href="/details-expedition/{{ $expedition->id }}">#{{ $expedition->numero_expedition }}</a></td>
                                            <td>{{ $expedition->nom_client }} {{ $expedition->prenom_client }}</td>
                                            <td>{{ $expedition->descriptionProduit }}</td>
                                            <td style="text-align: right">{{ $expedition->montantExpedition }} {{ $expedition->depart == "BENIN" ? "FCFA" : "€" }}</td>
                                            <td style="text-align: center">{{ formatDate($expedition->dateDepot) }}</td>
                                            <td>{{ formatDate($expedition->dateReception) }}</td>
                                            <td>{!! badgeStatus(getStatusExpedition($expedition->id)) !!}</td>
                                            <td>
                                                <a class="btn btn-secondary btn-sm more-horizontal" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Action
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    @if(auth()->user()->hasPermission('lecture_détails_expeditions'))
                                                        <a class="dropdown-item" href="/details-expedition/{{ $expedition->id }}"><i class="fas fa-eye text-primary mr-2"></i>Détails</a>
                                                    @endif
                                                    {{--  @if(auth()->user()->hasPermission('modification_des_expeditions'))
                                                        <a class="dropdown-item" href="#"><i class="fas fa-edit text-success mr-2"></i>Modifier</a>
                                                    @endif  --}}

                                                    @if(auth()->user()->hasPermission('suppression_des_expeditions'))
                                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#suppressionExpedition{{ $expedition->id }}"><i class="fas fa-trash text-danger mr-2 "></i>Supprimer</a>
                                                    @endif
                                                </div>

                                                <!-- Modal suppression -->
                                                <div class="modal fade" id="suppressionExpedition{{ $expedition->id }}" tabindex="-1" role="dialog" aria-labelledby="suppressionExpeditionTitle" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="suppressionExpeditionTitle">Suppression</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">Etes vous sur de vouloir supprimer la expedition N° : &nbsp; {{ $expedition->id }} </div>
                                                            <form action="/supprimer-expedition/{{ $expedition->id }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <!-- <div class="form-check">
                                                                    <input type="checkbox" class="form-check-input" id="deleteClient" name="delete_client" value="1">
                                                                    <label class="form-check-label" for="deleteClient">Supprimer le client</label>
                                                                </div> -->
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn mb-2 btn-secondary" data-dismiss="modal">Non</button>
                                                                    <button type="submit" class="btn mb-2 btn-danger">Oui</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                         </div>
                    </div>
                </div>
            </div>
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->


    <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">Notifications</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="list-group list-group-flush my-n3">
                <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="fas fa-box"></span>
                    </div>
                    <div class="col">
                        <small><strong>Package has uploaded successfull</strong></small>
                        <div class="my-0 text-muted small">Package is zipped and uploaded</div>
                        <small class="badge badge-pill badge-light text-muted">1m ago</small>
                    </div>
                    </div>
                </div>
                <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="fas fa-download"></span>
                    </div>
                    <div class="col">
                        <small><strong>Widgets are updated successfull</strong></small>
                        <div class="my-0 text-muted small">Just create new layout Index, form, table</div>
                        <small class="badge badge-pill badge-light text-muted">2m ago</small>
                    </div>
                    </div>
                </div>
                <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="fas fa-inbox"></span>
                    </div>
                    <div class="col">
                        <small><strong>Notifications have been sent</strong></small>
                        <div class="my-0 text-muted small">Fusce dapibus, tellus ac cursus commodo</div>
                        <small class="badge badge-pill badge-light text-muted">30m ago</small>
                    </div>
                    </div> <!-- / .row -->
                </div>
                <div class="list-group-item bg-transparent">
                    <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="fas fa-link"></span>
                    </div>
                    <div class="col">
                        <small><strong>Link was attached to menu</strong></small>
                        <div class="my-0 text-muted small">New layout has been attached to the menu</div>
                        <small class="badge badge-pill badge-light text-muted">1h ago</small>
                    </div>
                    </div>
                </div> <!-- / .row -->
                </div> <!-- / .list-group -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Clear All</button>
            </div>
            </div>
        </div>
    </div>


    <div class="modal fade modal-expedition modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="defaultModalLabel">Ajouter une expedition</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="/ajouter-expedition">
                        @csrf
                        <div class="list-group list-group-flush my-n3 ">
                            <br>
                            <input type="hidden" id="selectedType" name="typeChoisi" value="">

                            <div class="row">
                                <div class="col-lg-4" style="cursor: pointer">
                                    <div class="card" id="card-existant" onclick="typeClient('existant')">
                                        <div class="card-body" style="font-weight: bold">
                                            <center>Client existant</center>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4" style="cursor: pointer">
                                    <div class="card" id="card-particulier" onclick="typeClient('particulier')">
                                        <div class="card-body" style="font-weight: bold">
                                            <center>Particulier</center>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4" style="cursor: pointer">
                                    <div class="card" id="card-entreprise" onclick="typeClient('entreprise')">
                                        <div class="card-body" style="font-weight: bold">
                                            <center>Entreprise</center>
                                        </div>
                                    </div>
                                </div>
                            </div><br>

                            <div class="contenu1" style="display: none;">
                                <h5>Client existant</h5>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1"><i class="fas fa-user"></i></span>
                                    </div>
                                    {{--  <select class="form-control select2" placeholder="Sélectionnez le client" name="client" id="simple-select2">
                                        <option value="">Sélectionnez le client</option>
                                        @foreach(getListClient() as $client)
                                            <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }}</option>
                                        @endforeach
                                    </select>  --}}
                                    <select class="form-control select2" id="simple-select2" name="client" >
                                        <option value="">Sélectionnez le client</option>
                                        <optgroup label="Clients">
                                            @foreach(getListClient() as $client)
                                                <option value="{{ $client->id }}">{{ $client->nom }} {{ $client->prenom }}</option>
                                            @endforeach
                                        </optgroup>
                                        <optgroup label="Entreprise">
                                            @foreach(getListEntreprise() as $entreprise)
                                                <option value="{{ $entreprise->id }}">{{ $entreprise->nom }}</option>
                                            @endforeach
                                        </optgroup>
                                    </select>
                                </div>
                            </div>

                            <div class="row contenu2 mb-3" style="display: none;">
                                <div class="container">
                                    <h5>Particulier</h5>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicFullname">Nom</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" name="nomParticulier" class="form-control" placeholder="Nom" aria-label="Nom" aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicFullname">Prénoms</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" name="prenomParticulier" class="form-control" placeholder="Prénoms" aria-label="prenom" aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicFullname">Email</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-envelope"></i></span>
                                                </div>
                                                <input type="email" name="emailParticulier" class="form-control" placeholder="email" aria-label="email" aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicFullname">Téléphone</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-phone"></i></span>
                                                </div>
                                                <input type="text" name="telephoneParticulier" class="form-control" placeholder="telephone" aria-label="telephone" aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicFullname">Adresse</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-map-pin"></i></span>
                                                </div>
                                                <input type="text" name="adresseParticulier" class="form-control" placeholder="Adresse" aria-label="Adresse" aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row contenu3 mb-3" style="display: none;">
                                <div class="container">
                                    <h5>Entreprise</h5>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicFullname">Nom</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" name="nomEntreprise" class="form-control" placeholder="Nom" aria-label="Nom" aria-describedby="basic-addon1" maxlength="255">
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicIfu">IFU</label>
                                            <div class="input-group mb-3">
                                                <input type="number" name="ifuEntreprise" class="form-control" placeholder="IFU" aria-label="IFU" aria-describedby="basic-addon1" max="9999999999999">
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicEmail">Email</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-mail"></i></span>
                                                </div>
                                                <input type="email" name="emailEntreprise" class="form-control" placeholder="Email" aria-label="Email" aria-describedby="basic-addon1" maxlength="255">
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicTelephone">Téléphone</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-phone"></i></span>
                                                </div>
                                                <input type="text" name="telephoneEntreprise" class="form-control" placeholder="Téléphone" aria-label="Téléphone" aria-describedby="basic-addon1" maxlength="15">
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <label class="form-label" for="basicAdresse">Adresse</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-map-pin"></i></span>
                                                </div>
                                                <input type="text" name="adresseEntreprise" class="form-control" placeholder="Adresse" aria-label="Adresse" aria-describedby="basic-addon1" maxlength="255">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-lg-5">
                                    <label for="depart">Lieu de départ</label>
                                    <input type="text" class="form-control" readonly name="depart" id="depart" value="BENIN">
                                </div>
                                <div class="col-lg-2">
                                    <span>
                                        <center><label for="">-<br></label></center>
                                        <button type="button" onclick="departVersDestination()" class="form-control departVersDestination"><i class="fas fa-repeat"></i></button>
                                    </span>
                                </div>
                                <div class="col-lg-5">
                                    <label for="destination">Destination</label>
                                    <input type="text" class="form-control" readonly name="destination" id="destination" value="FRANCE">
                                </div>
                            </div>

                            <h5>Produits à expédier</h5>
                            <div class="produit-content">
                                <div class="card produit1 mb-2">
                                    <div class="container">
                                        <div class="row mb-2">
                                            <div class="col-lg-12 mt-3">
                                                <label for="">Description du produit</label>
                                                <textarea name="description_produit" id="" class="form-control"></textarea>
                                            </div>
                                            <div class="col-lg-6 mt-3">
                                                <div class="input-group mb-3">
                                                    <input type="number" name="poids" class="form-control poids" placeholder="Entrez le poids" aria-label="poids" aria-describedby="basic-addon1" step="0.01" required>
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="basic-addon1">KG</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 mt-3">
                                                <div class="input-group mb-3">
                                                <input type="number" name="montant_expedition" step="0.01" class="form-control" placeholder="Montant" aria-label="montant" aria-describedby="basic-addon1">
                                                    <!-- <input type="number" name="poids" class="form-control poids" placeholder="Entrez le poids" aria-label="poids" aria-describedby="basic-addon1" step="0.01" required> -->
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="devise-span">FCFA</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="card mt-2">
                                <div class="row">
                                    <div class="col-lg-6"><h5 class="float-left m-3">Commission</h5></div>
                                    <div class="col-lg-6"><h5 class="float-right m-3 montant-commission">...</h5></div>
                                </div>
                            </div> -->

                            <button type="submit" class="btn btn-primary btn-block mt-3 custum-btn" id="saveExpedition"><i class="fas fa-plus"></i>&nbsp;&nbsp;Enregistrer l'expédition</button>
                            <br>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>


@endsection
