@extends("app")

@section("content")
<style>
    .icon-yellow{
        color: #F9DD00;
    }
    .card-yellow{
        background-color: #F9DD00;
    }
    .card-black{
        background-color: #000000;
    }
    .icon-black{
        color: #000000;
    }
    .circle-sd {
        width: 50px;
        height: 50px;
    }
    .text-bold{
        font-weight: bold;
    }

      .timeline{
        counter-reset: year 2016;
        position: relative;
      }

      .timeline li{
        list-style: none;
        float: left;
        width: 25%;
        position: relative;
        text-align: center;
        text-transform: uppercase;
        font-family: 'Dosis', sans-serif;
      }

      ul:nth-child(1){
        color: #F9DD00;
        font-weight: bold;
      }

      .timeline li:before{
        content: "\e92b"; /* Code de l'icône check */
        font-family: "Feather"; /* Nom de la famille de police Feather */
        font-size: 24px; /* Taille de l'icône */
        width: 50px;
        height: 50px;
        border: 3px solid #000;
        border-radius: 50%;
        display: block;
        text-align: center;
        line-height: 50px;
        margin: 0 auto 10px auto;
        background: #F1F1F1;
        color: #000;
        transition: all ease-in-out .3s;
        cursor: pointer;
      }

      .timeline li:after{
        content: "";
        position: absolute;
        width: 100%;
        height: 5px;
        background-color: grey;
        top: 25px;
        left: -50%;
        z-index: -999;
        transition: all ease-in-out .3s;
      }

      .timeline li:first-child:after{
        content: none;
      }
      .timeline li.active{
        color: #555555;
      }
      .timeline li.active:before{
        background: #F9DD00;
        color: #000;
      }

      .timeline li.active + li:after{
        background: #F9DD00;
      }

      @media (max-width: 768px) {
        .timeline {
            position: static;
            width: 100%;
        }

        .timeline li {
            float: none;
            width: 100%;
            display: flex;
            align-items: center;
            padding: 10px 0;
            text-align: left; /* Align text to the left */
        }

        .timeline li:before {
            margin: 0 20px 0 0; /* Space between circle and text */
        }

        .timeline li:after {
            content: none; /* Hide horizontal lines */
        }

    }
</style>

@if(Auth::user()->role->name == 'Administrateur')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6 col-xl-4 mb-4">
                    <div class="card shadow card-yellow text-white border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-3 text-center">
                                    <span class="circle circle-sm">
                                        <i class="fas fa-bag-shopping mb-0" style="color: #000;font-size:32px;"></i>
                                    </span>
                                </div>
                                <div class="col pr-0">
                                    <p class="mb-0" style="color: #000; font-weight:bold;">Commandes Mensuelle</p>
                                    <span class="h3 mb-0 text-white">{{$facturesMoisC}} €</span>
                                    @if ($totalfactures < 0 )
                                        <p class="small text-bold mb-0" style="color:red;"><span>{{ $totalfactures}} € par rapport au mois dernier</span></p>
                                    @elseif ($totalfactures > 0)
                                        <p class="small text-bold mb-0" style="color:black;"><span class="fas fa-plus text-success" style="font-weight: bold; font-size: 12px;"></span><span> {{ $totalfactures}} € par rapport au mois dernier</span></p>
                                    @else
                                        <p class="small text-bold mb-0" style="color:black;"><span class=" fas fa-equals text-success" style="font-weight: bold;font-size: 12px;"></span><span class="text-bold"> {{ $totalfactures}} € par rapport au mois dernier</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 mb-4">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-3 text-center">
                                    <span class="">
                                        <i class="fas fa-cart-shopping mb-0  icon-yellow" style="font-size:32px; text-align:center;"></i>
                                    </span>
                                </div>
                                <div class="col pr-0">
                                    <p class="small mb-0 icon-yellow" style="font-weight: bold;">Total des commandes</p>
                                    <span class="h3 mb-0">{{$commandesMoisC}}</span>
                                    @if ($totalCommandes < 0 )
                                        <p class="small text-bold mb-0" style="color:red;"><span> {{ $totalCommandes}} par rapport au mois dernier</span></p>
                                    @elseif ($totalCommandes > 0)
                                        <p class="small text-bold mb-0"><span  class="fas fa-plus text-success" style="font-weight: bold; font-size: 12px;"></span><span> {{ $totalCommandes}} par rapport au mois dernier</span></p>
                                    @else
                                        <p class="small text-bold mb-0"><span  class="fas fa-equals text-success" style="font-weight: bold; font-size: 12px;"></span><span class="text-bold">{{ $totalCommandes}} par rapport au mois dernier</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 mb-4">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-3 text-center">
                                        <i class="fas fa-users icon-yellow mb-0" style="font-size: 32px;"></i>
                                </div>
                                <div class="col">
                                    <p class="small icon-yellow mb-0" style="font-weight: bold;">Clients</p>
                                    <span class="h3 mb-0">{{$clients}}</span>
                                    <p class="small text-muted text-bold mb-0"></span>&nbsp;<span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 mb-4">
                    <div class="card shadow card-yellow text-white border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-3 text-center">
                                        <i class="fas fa-paper-plane mb-0" style="color: #000; font-size:32px;"></i>

                                </div>
                                <div class="col pr-0">
                                    <p class="mb-0" style="color: #000; font-weight:bold;">Expéditions Mensuelle</p>
                                    <span class="h3 mb-0 text-white">{{$facturesExpeditionsMoisC}} €</span>
                                    @if ($totalFacturesExpeditions < 0 )
                                        <p class="small text-bold mb-0" style="color:red;"><span> {{ $totalFacturesExpeditions}} € par rapport au mois dernier</span></p>
                                    @elseif ($totalFacturesExpeditions > 0)
                                        <p class="small text-bold mb-0" style="color:black;"><span class="fas fa-plus text-success" style="font-weight: bold; font-size: 12px;"></span><span> {{ $totalFacturesExpeditions}} € par rapport au mois dernier</span></p>
                                    @else
                                        <p class="small text-bold mb-0" style="color:black;"><span class="fas fa-equals text-success" style="font-weight: bold; font-size: 12px;"></span><span class="text-bold"> {{ $totalFacturesExpeditions}} € par rapport au mois dernier</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4 mb-4">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-3 text-center">
                                    <i class="fas fa-cube icon-yellow mb-0" style="font-size:32px;"></i>
                                </div>
                                <div class="col pr-0">
                                    <p class="small mb-0 icon-yellow" style="font-weight: bold;">Total des expéditions</p>
                                    <span class="h3 mb-0">{{$expeditionsMoisC}}</span>
                                    @if ($totalexpeditions < 0 )
                                        <p class="small text-bold mb-0" style="color:red;"><span> {{ $totalexpeditions}} par rapport au mois dernier</span></p>
                                    @elseif ($totalexpeditions > 0)
                                        <p class="small text-bold mb-0"><span class="fas fa-plus text-success" style="font-weight: bold; font-size: 12px;"></span><span> {{ $totalexpeditions}} par rapport au mois dernier</span></p>
                                    @else
                                        <p class="small text-bold mb-0"><span class="fas fa-equals text-success" style="font-weight: bold; font-size: 12px;"></span><span class="text-bold"> {{ $totalexpeditions}} par rapport au mois dernier</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-4 mb-4">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-3 text-center">
                                    <i class="fas fa-filter icon-yellow mb-0" style="font-size:32px;"></i>
                                </div>
                                <div class="col">
                                    <p class="small icon-yellow mb-0" style="font-weight: bold;">Frais de commissions</p>
                                    <div class="row align-items-center no-gutters">
                                        <div class="col-auto">
                                            <span class="h3 mr-2 mb-0"> {{$totalCommissionC}} €</span>
                                        </div>
                                    <div class="col-lg-12">
                                            @if($totalCommission < 0 )
                                                <p class="small text-bold mb-0" style="color:red;"><span>{{ $totalCommission}} € par rapport au mois dernier</span></p>
                                            @elseif ($totalCommission > 0)
                                                <p class="small text-bold mb-0"><span class="fas fa-plus text-success"></span><span>{{ $totalCommission}} € par rapport au mois dernier</span></p>
                                            @else
                                                <p class="small text-bold mb-0"><span class="fas fa-equals text-success"> </span><span class="text-bold">{{ $totalCommission}} € par rapport au mois dernier</span></p>
                                            @endif
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row align-items-center my-2">
                <div class="col-auto ml-auto mr-2">
                    <i class="fas fa-calendar icon-yellow" style="font-size:16px;"></i>
                    <span class="small text-muted" style="font-weight: bold" id="currentMonthYear"></span>
                </div>
            </div>
            <div class="row">
                <!-- Recent orders -->
                <div class="col-md-12">
                    <h6 class="mb-3">Dernières commandes</h6>
                    <table class="table table-borderless table-striped">
                        <thead>
                        <tr role="row">
                            <th>N°</th>
                            <th>Client</th>
                            <th>Montant</th>
                            <th>Commission</th>
                            <th>Date Commande</th>
                            <th>Statut</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($commandes as $commande)
                                <tr>
                                    <th scope="col"><a href="/details-commande/{{ $commande->id }}">#{{ $commande->numero_commande }}</a></th>
                                    <td>{{ $commande->user->nom }} {{ $commande->user->prenom }}</td>
                                    <td>{{ $commande->montantCommande }}</td>
                                    <td>{{ $commande->commission }}</td>
                                    <td>{{ formatDate($commande->dateCommande) }}</td>
                                    <td class="">{{ getStatusCommande($commande->id) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div> <!-- / .col-md-3 -->


                <div class="col-md-12">
                    <h6 class="mb-3">Dernières expéditions</h6>
                    <table class="table table-borderless table-striped">
                        <thead>
                        <tr role="row">
                            <th>N°</th>
                            <th>Client</th>
                            <th>Départ - Destination</th>
                            <th>Montant</th>
                            <th>Date Commande</th>
                            <th>Statut</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($expeditions as $expedition)
                                <tr>
                                    <th scope="col"><a href="/details-expedition/{{ $expedition->id }}">#{{ $expedition->numero_expedition }}</a></th>
                                    <td>{{ $expedition->user->nom }} {{ $expedition->user->prenom }}</td>
                                    <td><i>{{ $expedition->depart }}</i> <i class="fas fa-arrow-right"></i> <i>{{ $expedition->destination }}</i></td>
                                    <td>{{ $expedition->montantExpedition }}</td>
                                    <td>{{ formatDate($expedition->dateDepot) }}</td>
                                    <td class="">{{ getStatusExpedition($expedition->id) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div> <!-- / .col-md-3 -->
            </div> <!-- end section -->
            </div>
        </div> <!-- .row -->
        </div> <!-- .container-fluid -->

        </div>
        </div>
        <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="defaultModalLabel">Raccourcis</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body px-5">
                <div class="row align-items-center">
                <div class="col-6 text-center">
                    <a href="{{url('/produits')}}" style="text-decoration: none">
                        <div class="squircle card-yellow justify-content-center">
                            <i class="fas fa-cube align-self-center icon-black" style="font-size:32px;"></i>
                        </div>
                    </a>
                    <p>Produits</p>
                </div>
                <div class="col-6 text-center">
                    <a href="{{url('/commandes')}}" style="text-decoration: none">
                        <div class="squircle card-black justify-content-center">
                        <i class="fas fa-cart-shopping align-self-center icon-yellow" style="font-size:32px;"></i>
                        </div>
                    <a href=""></a>
                    <p>Commandes</p>
                </div>
                </div>
                <div class="row align-items-center">
                <div class="col-6 text-center">
                    <a href="{{url('/utilisateurs')}}" style="text-decoration: none">
                        <div class="squircle card-black justify-content-center">
                        <i class="fas fa-users align-self-center icon-yellow" style="font-size:32px;"></i>
                        </div>
                    </a>
                    <p>Utilisateurs</p>
                </div>
                <div class="col-6 text-center">
                    <a href="{{url('/clients')}}" style="text-decoration: none">
                        <div class="squircle card-yellow justify-content-center">
                        <i class="fas fa-user-check align-self-center icon-black" style="font-size:32px;"></i>
                        </div>
                    </a>
                    <p>Clients</p>
                </div>
                </div>
                <div class="row align-items-center">
                <div class="col-6 text-center">
                    <a href="{{url('/factures')}}" style="text-decoration: none">
                        <div class="squircle card-yellow justify-content-center">
                        <i class="fas fa-file align-self-center icon-black" style="font-size:32px;"></i>
                        </div>
                    </a>
                    <p>Factures</p>
                </div>
                <div class="col-6 text-center">
                    <a href="{{url('/taux')}}" style="text-decoration: none">
                        <div class="squircle card-black justify-content-center">
                        <i class="fas fa-money-bill align-self-center icon-yellow" style="font-size:32px;"></i>
                        </div>
                    </a>
                    <p>Paiements</p>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>
    </main>

@elseif(Auth::user()->role->name == 'Client')
    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">
                <div class="row align-items-center mb-2">
                    <div class="col">
                    <h3 class="h4 page-title">Bienvenue dans votre espace personnel !</h3>
                    </div>
                </div>
                <div class="row align-items-center my-2">
                    <div class="col-auto ml-auto mr-2">
                        <i class="fas fa-calendar icon-yellow"></i>
                        <span class="small text-muted" style="font-weight: bold" id="currentMonthYear"></span>
                    </div>
                </div>
                <!-- widgets -->
                <div class="row my-4">
                    <div class="col-md-6">
                        <a href="/commandesClient" style="text-decoration: none; color: inherit;">
                            <div class="card shadow mb-2">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <small class="text-muted text-bold mb-1" >Commandes du mois</small>
                                            <h3 class="card-title mb-0">{{$commandesMoisCourant}}</h3>
                                            @if($totalCommande < 0 )
                                                <p class="small text-bold mb-0" style="color:red;"><span> {{ $totalCommande}} par rapport au mois dernier</span></p>
                                            @elseif($totalCommande > 0)
                                                <p class="small text-muted text-bold mb-0"><span class="fas fa-plus text-success" style="font-weight: bold; font-size: 12px;"></span><span> {{ $totalCommande}} par rapport au mois dernier</span></p>
                                            @else
                                                <p class="small text-muted text-bold mb-0"><span class="fas fa-equals text-success" style="font-weight: bold; font-size: 12px;"></span><span class="text-bold"> {{ $totalCommande}} par rapport au mois dernier</span></p>
                                            @endif
                                        </div>
                                        <div class="col-4 text-right">
                                            <i class="fas fa-cart-shopping icon-yellow mb-0" style="font-size:32px;"></i>
                                        </div>
                                    </div> <!-- /. row -->
                                </div> <!-- /. card-body -->
                            </div>
                        </a>
                        <!-- /. card -->
                    </div> <!-- /. col -->

                    <div class="col-md-6">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                    <small class="text-muted text-bold mb-1">Statut de la dernière commande</small>
                                        <h3 class="card-title mb-0 icon-yellow pt-2" style="font-weight: bold">{{$statutDerniereCommande}}</h3>
                                    </div>
                                </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div> <!-- /. card -->
                    </div> <!-- /. col -->
                </div>


                <div class="row my-4">
                    <div class="col-md-6">
                        <a href="/commandesClient" style="text-decoration: none; color: inherit;">
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <small class="text-muted text-bold mb-1" >Expédition du mois</small>
                                            <h3 class="card-title mb-0">{{$expeditionsMoisCourant}}</h3>
                                            @if($totalExpedition < 0 )
                                                <p class="small text-bold mb-0" style="color:red;"><span> {{ $totalExpedition}} € par rapport au mois dernier</span></p>
                                            @elseif($totalExpedition > 0)
                                                <p class="small text-muted text-bold mb-0"><span class="fas fa-plus text-success" style="font-weight: bold; font-size: 12px;"></span><span> {{ $totalExpedition}} € par rapport au mois dernier</span></p>
                                            @else
                                                <p class="small text-muted text-bold mb-0"><span class="fas fa-equals text-success" style="font-weight: bold; font-size: 12px;"></span><span class="text-bold"> {{ $totalExpedition}} € par rapport au mois dernier</span></p>
                                            @endif
                                        </div>
                                        <div class="col-4 text-right">
                                            <i class="fas fa-cart-shopping icon-yellow mb-0" style="font-size:32px;"></i>
                                        </div>
                                    </div> <!-- /. row -->
                                </div> <!-- /. card-body -->
                            </div>
                        </a>
                        <!-- /. card -->
                    </div> <!-- /. col -->

                    <div class="col-md-6">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                    <small class="text-muted text-bold mb-1">Statut de la dernière expédition</small>
                                        <h3 class="card-title mb-0 icon-yellow pt-2" style="font-weight: bold">{{$statutDerniereExpedition}}</h3>
                                    </div>
                                </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div> <!-- /. card -->
                    </div> <!-- /. col -->
                </div> <!-- end section -->
                <!-- /.col -->
            </div> <!-- .row -->

            <div class="col-md-12 time" style="padding-bottom: 15px">
                <h4 class="mb-3">Suivi de colis</h4>
                @foreach ( $commandesEnAttente as $commande )
                    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; padding-bottom: 40px;">
                        <div style="display: flex; align-items: center; padding-bottom: 50px;">
                            <h5 style="margin-right: 20px;">Numéro du colis : <span style="color: #F9DD00;">{{$commande->numeroColis}}</span></h5>
                            <h5>Date : <span style="color: #F9DD00;">{{ formatDate($commande->dateCommande) }}</span></h5>
                        </div>

                        <div class="container">
                            <ul class="timeline" style="bottom:30px;">
                                <li @if(isset($commande->dateCommande)) class="active" @endif>Validation <br> de la commande</li>
                                <li @if(isset($commande->dateEnvoi)) class="active" @endif><br>Expédition</li>
                                <li @if(isset($commande->dateArriver)) class="active" @endif><br>Récupération</li>
                                <li @if(isset($commande->dateReception)) class="active" @endif><br>Livraison</li>
                            </ul>
                        </div>
                    </div>
                @endforeach


                @foreach ( $expeditionsEnAttente as $expedition )
                    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; padding-bottom: 40px;">
                        <div style="display: flex; align-items: center; padding-bottom: 50px;">
                            <h5 style="margin-right: 20px;">Numéro du colis : <span style="color: #F9DD00;">{{$expedition->numeroColis}}</span></h5>
                            <h5>Date : <span style="color: #F9DD00;">{{ formatDate($expedition->dateDepot) }}</span></h5>
                        </div>

                        <div class="container">
                            <ul class="timeline" style="bottom:30px;">
                                <li @if(isset($expedition->dateDepot)) class="active" @endif>Validation <br> de l'expédition</li>
                                <li @if(isset($expedition->dateEnvoi)) class="active" @endif><br>Expédition</li>
                                <li @if(isset($expedition->dateArriver)) class="active" @endif><br>Récupération</li>
                                <li @if(isset($expedition->dateReception)) class="active" @endif><br>Livraison</li>
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div> <!-- .container-fluid -->

        </div>

    </main>
@else
<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="mt-1">
                    @include('alerts.alert-message')
                  </div>
            <div class="row align-items-center my-2">
                <div class="col-auto ml-auto mr-2">
                    <i class="fas fa-calendar icon-yellow" style="font-size:16px;"></i>
                    <span class="small text-muted" style="font-weight: bold" id="currentMonthYear"></span>
                </div>
            </div>
            <!-- widgets -->
            <div class="row my-4">
                <div class="col-md-4">
                    <a href="/commandes" style="text-decoration: none; color: inherit;">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <small class="text-muted text-bold mb-1" >Commandes du mois</small>
                                        <h3 class="card-title mb-0">{{$totalCommandes}}</h3>
                                    </div>
                                    <div class="col-4 text-right">
                                        <i class="fas fa-bag-shopping icon-yellow mb-0" style="font-size:32px;"></i>
                                    </div>
                                </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div>
                    </a>
                    <!-- /. card -->
                </div> <!-- /. col -->
                <div class="col-md-4">
                    <a href="/factures" style="text-decoration: none; color: inherit;">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                <small class="text-muted text-bold mb-1">Nombre de Clients</small>
                                <h3 class="card-title mb-0">{{$clients}}</h3>
                                </div>
                                <div class="col-4 text-right">
                                    <i class="fas fa-users icon-yellow mb-0" style="font-size:32px;"></i>
                                </div>
                            </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div> <!-- /. card -->
                    </a>
                </div> <!-- /. col -->
                <div class="col-md-4">
                    <a href="/commandes/en-expeditions" style="text-decoration: none; color: inherit;">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                <small class="text-muted text-bold mb-1">Commandes en expédition</small>
                                <h3 class="card-title mb-0">{{countCommandesEnExpeditions()}}</h3>
                                </div>
                                <div class="col-4 text-right">
                                    <i class="fas fa-paper-plane icon-yellow mb-0" style="font-size:32px;"></i>
                                </div>
                            </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div> <!-- /. card -->
                    </a>
                </div>  <!-- /. col -->
            </div> <!-- end section -->

            <div class="row my-4">
                <div class="col-md-6">
                    <a href="/commandes/receptionnees" style="text-decoration: none; color: inherit;">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <small class="text-muted text-bold mb-1" >Commandes réceptionnées</small>
                                        <h3 class="card-title mb-0">{{countCommandesReceptionnees()}}</h3>
                                    </div>
                                    <div class="col-4 text-right">
                                        <i class="fas fa-circle-check icon-yellow mb-0" style="font-size:32px;"></i>
                                    </div>
                                </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div>
                    </a>
                    <!-- /. card -->
                </div> <!-- /. col -->
                <div class="col-md-6">
                    <a href="/commandes/livrees" style="text-decoration: none; color: inherit;">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                <small class="text-muted text-bold mb-1">Commandes livrées</small>
                                <h3 class="card-title mb-0">{{countCommandesLivrees()}}</h3>
                                </div>
                                <div class="col-4 text-right">
                                    <i class="fas fa-cart-shopping icon-yellow mb-0" style="font-size:32px;"></i>
                                </div>
                            </div> <!-- /. row -->
                            </div> <!-- /. card-body -->
                        </div> <!-- /. card -->
                    </a>
                </div> <!-- /. col -->

            </div> <!-- end section -->
            <!-- /.col -->
        </div> <!-- .row -->

        <div class="col-md-12">
            <h4 class="mb-3">Dernières Commandes</h4>
            <div class="container">
                <div class="row">
                    <!-- Recent orders -->
                    <div class="col-md-12 tablediv">
                    <table class="table table-borderless table-striped">
                        <thead>
                        <tr role="row">
                            <th>N°</th>
                            <th>Client</th>
                            <th>Montant</th>
                            <th>Commission</th>
                            <th>Date Commande</th>
                            <th>Statut</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($commandes as $commande)
                                <tr>
                                    <th scope="col">{{ $commande->numero_commande }}</th>
                                    <td>{{ $commande->user->nom }} {{ $commande->user->prenom }}</td>
                                    <td>{{ $commande->montantCommande }}</td>
                                    <td>{{ $commande->commission }}</td>
                                    <td>{{ formatDate($commande->dateCommande) }}</td>
                                    <td class="text-warning">{{ getStatusCommande($commande->id) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div> <!-- / .col-md-3 -->
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <h6 class="mb-3">Dernières expéditions</h6>
            <table class="table table-borderless table-striped">
                <thead>
                <tr role="row">
                    <th>N°</th>
                    <th>Client</th>
                    <th>Départ - Destination</th>
                    <th>Montant</th>
                    <th>Date Commande</th>
                    <th>Statut</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($expeditions as $expedition)
                        <tr>
                            <th scope="col"><a href="/details-expedition/{{ $expedition->id }}">#{{ $expedition->numero_expedition }}</a></th>
                            <td>{{ $expedition->user->nom }} {{ $expedition->user->prenom }}</td>
                            <td><i>{{ $expedition->depart }}</i> <i class="fas fa-arrow-right"></i> <i>{{ $expedition->destination }}</i></td>
                            <td>{{ $expedition->montantExpedition }}</td>
                            <td>{{ formatDate($expedition->dateDepot) }}</td>
                            <td class="">{{ getStatusExpedition($expedition->id) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div> <!-- .container-fluid -->

    </div>

</main>
@endif
<script>
    // JavaScript code to display current month and year
    const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    const currentDate = new Date();
    const currentMonth = months[currentDate.getMonth()];
    const currentYear = currentDate.getFullYear();
    document.getElementById('currentMonthYear').textContent = `${currentMonth} ${currentYear}`;
</script>

@endsection
