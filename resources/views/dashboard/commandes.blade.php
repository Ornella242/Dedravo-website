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
                <h2 class="h3 mb-3 page-title">Commandes</h2>
                <div class="row mb-4 items-align-center">
                    <div class="col-md">
                    <ul class="nav nav-pills justify-content-start">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === null || request()->segment(2) === 'commandes' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/commandes">Toutes <span class="badge badge-pill text-black ml-2 pt-2">{{ countCommandes() }}</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === 'en-attentes' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/commandes/en-attentes">En attentes <span class="badge badge-pill bg-white border text-muted ml-2 pt-2">{{ countCommandesEnAttentes() }}</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === 'en-expeditions' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/commandes/en-expeditions">En expéditions <span class="badge badge-pill bg-white border text-muted ml-2 pt-2">{{ countCommandesEnExpeditions() }}</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === 'receptionnees' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/commandes/receptionnees">Receptionnées <span class="badge badge-pill bg-white border text-muted ml-2 pt-2">{{ countCommandesReceptionnees() }}</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->segment(2) === 'livrees' ? 'active bg-transparent pr-2 pl-0 text-primary' : 'text-muted px-2' }}" href="/commandes/livrees">Livrées<span class="badge badge-pill bg-white border text-muted ml-2 pt-2">{{ countCommandesLivrees() }}</span></a>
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
                        @if(auth()->user()->hasPermission('ajout_des_commandes'))
                            <div class="d-flex justify-content-end">
                                <a href="" class="btn mt-2 mb-4 btn-long fw-bold custom-btn" data-toggle="modal" data-target=".modal-commande">
                                    <i class="fas fa-shopping-cart" style="font-size: 16px"></i> Ajouter une commande
                                </a>
                            </div>
                        @endif
                        <div class="tablediv">
                            <table class="table datatables" id="dataTable-1">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Client</th>
                                        <th>Montant</th>
                                        <th>Commission</th>
                                        <th>Date Commande</th>
                                        <th>Date Réception</th>
                                        <th>Statut</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($commandes as $commande)
                                        <tr>
                                            <td><a href="/details-commande/{{ $commande->id }}">#{{ $commande->numero_commande }}</a></td>
                                            <td>{{ $commande->nom_client }} {{ $commande->prenom_client }}</td>
                                            <td style="text-align: right">{{ $commande->montantCommande }} €</td>
                                            <td style="text-align: right">{{ $commande->commission }} €</td>
                                            <td style="text-align: center">{{ formatDate($commande->dateCommande) }}</td>
                                            <td>{{ $commande->dateReception ? formatDate($commande->dateReception) : "" }}</td>
                                            <td>{!! badgeStatus(getStatusCommande($commande->id)) !!}</td>
                                            <td>
                                                <a class="btn btn-secondary btn-sm more-horizontal" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Action
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    @if(auth()->user()->hasPermission('lecture_détails_commandes'))
                                                        <a class="dropdown-item" href="/details-commande/{{ $commande->id }}"><i class="fas fa-eye text-primary mr-2"></i>Détails</a>
                                                    @endif
                                                    {{--  @if(auth()->user()->hasPermission('modification_des_commandes'))
                                                        <a class="dropdown-item" href="#"><i class="fas fa-edit text-success mr-2"></i>Modifier</a>
                                                    @endif  --}}

                                                    @if(auth()->user()->hasPermission('suppression_des_commandes'))
                                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#suppressionCommande{{ $commande->id }}"><i class="fas fa-trash text-danger mr-2 "></i>Supprimer</a>
                                                    @endif
                                                </div>

                                                <!-- Modal suppression -->
                                                <div class="modal fade" id="suppressionCommande{{ $commande->id }}" tabindex="-1" role="dialog" aria-labelledby="suppressionCommandeTitle" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="suppressionCommandeTitle">Suppression</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">Etes vous sur de vouloir supprimer la commande N° : &nbsp; {{ $commande->id }} </div>
                                                            <form action="/supprimer-commande/{{ $commande->id }}" method="POST">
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
                        <span class="fas fa-box fe-24"></span>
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
                        <span class="fas fa-download fe-24"></span>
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
                        <span class="fas fa-inbox fe-24"></span>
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
                        <span class="fas fa-link fe-24"></span>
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


    <div class="modal fade modal-commande modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="defaultModalLabel">Ajouter une commande</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="/ajouter-commande">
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
                                        <span class="input-group-text" id="basic-addon1"><i class="fas fa-users"></i></span>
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

                            <h5>Produit commandé</h5>
                            <div class="produit-content">
                                <input type="hidden" name="nombreProduit" class="nombreProduit" value="1">
                                <div class="card produit1 mb-2">
                                    <div class="container">
                                        <div class="row mb-2">
                                            <div class="col-lg-6 mt-3">
                                                <input type="nom" name="nomProduit1" required class="form-control" placeholder="Nom du produit" aria-label="produit" aria-describedby="basic-addon1" required>
                                            </div>
                                            <div class="col-lg-6 mt-3">
                                                <input type="url" name="lienProduit1" required class="form-control" placeholder="Lien du produit" aria-label="produit" aria-describedby="basic-addon1" required>
                                            </div>
                                            <div class="col-lg-6 mt-3">
                                                <input type="number" name="quantite1" required onchange="calculMontantCommande()" onkeyup="calculMontantCommande()" class="form-control" placeholder="Quantité" aria-label="quantite" aria-describedby="basic-addon1">
                                            </div>
                                            <div class="col-lg-6 mt-3">
                                                <input type="number" name="montant1" required onchange="calculMontantCommande()" onkeyup="calculMontantCommande()" step="0.01" class="form-control" placeholder="Montant" aria-label="montant" aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end mb-2">
                                            <button type="button" class="btn btn-primary btn-sm btn-ajout1" onclick="ajouterProduit(1)">Ajouter</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h5 class="mt-3 d-none">Livraison</h5>
                            <div class="input-group mb-3 d-none">
                                <input type="number" name="poids" value="0" class="form-control poids" onkeyup="calculMontantCommande()" onchange="calculMontantCommande()" placeholder="Entrez le poids" aria-label="poids" aria-describedby="basic-addon1" step="0.01" required>
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">KG</span>
                                </div>
                            </div>

                            <div class="card mt-2">
                                <div class="row">
                                    <div class="col-lg-6"><h5 class="float-left m-3">Montant (€)</h5></div>
                                    <div class="col-lg-6"><h5 class="float-right m-3 montant-commande"></h5></div>
                                </div>
                            </div>
                            <div class="card mt-2">
                                <div class="row">
                                    <div class="col-lg-6"><h5 class="float-left m-3">Commission (€)</h5></div>
                                <div class="col-lg-6"><h5 class="float-right m-3 montant-commission-commande"></h5></div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block mt-3 custum-btn" id="saveCommande"><i class="fas fa-plus"></i>&nbsp;&nbsp;Enregistrer la commande</button>
                            <br>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>


@endsection
