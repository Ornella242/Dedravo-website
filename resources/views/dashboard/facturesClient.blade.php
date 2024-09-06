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
          <div class="row my-4">
            <!-- Small table -->
            <div class="col-md-12">
              <div class="card shadow">
                <div class="card-body">
                  <!-- table -->
                  <table class="table datatables" id="dataTable-1">
                    <thead>
                      <tr>
                        <th>N° facture</th>
                        <th>Type</th>
                        <th>Date de facturation</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($factures as $facture)
                        @if($facture->commande != null)
                          <tr>
                            <td>{{$facture->numero}}</td>
                            <td>Commande</td>
                            <td>{{formatDate($facture->commande->dateCommande)}}</td>
                            <td>
                              <a href="{{ route('facture.apercu', getFacture($facture->commande->id)['id'])}}" style="text-decoration: none">

                                <i class="fas fa-eye text-success" style="font-size:16px;"></i>
                              </a>
                            </td>
                          </tr>
                        @endif
                        @if($facture->expedition != null)
                          <tr>
                            <td>{{$facture->numero}}</td>
                            <td>Expédition</td>
                            <td>{{ formatDate($facture->expedition->dateDepot) }}</td>
                            <td>
                              <a href="{{ route('facture-expedition.apercu', getFactureExpedition($facture->expedition->id)['id'])}}" style="text-decoration: none">
                                <i class="fas fa-eye text-success" style="font-size:16px;"></i>
                              </a>
                            </td>
                          </tr>
                        @endif
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div> <!-- simple table -->
          </div> <!-- end section -->
        </div> <!-- .col-12 -->
      </div> <!-- .row -->
    </div> <!-- .container-fluid -->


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
