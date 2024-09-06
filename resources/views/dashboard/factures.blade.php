@extends("app")

@section("content")
{{--  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>  --}}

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
          <h2 class="mb-2 page-title">Factures</h2>
          <div class="mt-1">
            @include('alerts.alert-message')
        </div>
          <div class="row my-4">
            <!-- Small table -->
            <div class="col-md-auto ml-auto text-right mb-2">
                @if(isset($moisAnneeSelectionnes))
                    <span class="small bg-white border py-1 px-2 rounded mr-2 d-none d-lg-inline">
                        <a href="{{url('/factures')}}" class="text-muted" style="text-decoration:none"><i class="fas fa-x mx-1"></i></a>
                        <span class="text-muted">{{ $moisAnneeSelectionnes }}</span>
                    </span>
                @endif
                <button type="button" class="btn" data-toggle="modal" data-target=".modal-facture"><span class="fas fa-filter" style="font-size:16px;"></span></button>
                <button type="button" id="refresh-button" class="btn">
                    <span class="fas fa-arrows-rotate" style="font-size:16px;"></span>
                </button>
            </div>

            <div class="col-md-12">
              <div class="card shadow">
                <div class="card-body">
                  <!-- table -->
                  <div class="tablediv">
                      <table class="table datatables" id="dataTable-1">
                        <thead>
                          <tr>
                            <th>N° facture</th>
                            <th>N° commande</th>
                            <th>Client</th>
                            <th>Date de facturation</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach($factures as $facture)
                              @if($facture->commande != null)
                                <tr>
                                  <td>{{$facture->numero}}</td>
                                  <td>{{ $facture->commande->numero_commande }}</td>
                                  <td>{{$facture->user->nom .' '. $facture->user->prenom}}</td>
                                  <td>{{ formatDate($facture->commande->dateCommande) }}</td>
                                  <td>
                                      <a href="{{ route('facture.apercu', getFacture($facture->commande->id)['id'])}}" style="text-decoration: none">
                                          <i class="fas fa-eye text-success" style="font-size: 16px;"></i>
                                      </a>
                                  </td>
                                </tr>
                              @endif

                              @if($facture->expedition != null)
                                <tr>
                                  <td>{{$facture->numero}}</td>
                                  <td>{{ $facture->expedition->numero_expedition }}</td>
                                  <td>{{$facture->user->nom .' '. $facture->user->prenom}}</td>
                                  <td>{{formatDate($facture->expedition->dateExpedition)}}</td>
                                  <td>
                                      <a href="{{ route('facture.apercu', getFactureExpedition($facture->expedition->id)['id'])}}" style="text-decoration: none">
                                          <i class="fas fa-eye text-success" style="font-size: 16px;"></i>
                                      </a>
                                  </td>
                                </tr>
                              @endif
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

    <!-- Slide Modal -->
    <div class="modal fade modal-slide modal-facture" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="defaultModalLabel">Filtres</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <i class="fas fa-x" style="font-size:12px;"></i>
            </button>
          </div>
          <div class="modal-body">
              <form action="{{ route('factures.filtre') }}" method="POST">
                  @csrf
                    <div class="p-2">
                        <div class="form-group my-4">
                        <label class="mb-2" for="example-month"><strong>Mois</strong></label>
                        <div class="input-group">
                            <input class="form-control" id="example-month" lang="fr" type="month" name="month">
                        </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn mb-2 btn-outline-primary btn-block" >Filtrer</button>
                </div>
              </form>
        </div>
      </div>
    </div>
</main> <!-- main -->
  <!-- Ajoutez jQuery si ce n'est pas déjà fait -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const refreshButton = document.getElementById('refresh-button');

        refreshButton.addEventListener('click', function() {
            window.location.href = '/factures'; // Rediriger vers la page /factures
        });
    });
</script>
@endsection
