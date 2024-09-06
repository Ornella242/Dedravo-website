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
          <h2 class="mb-2 page-title">Produits</h2>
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
                    <!-- <a href="" class="btn mt-2 mb-4 btn-long fw-bold custom-btn " data-toggle="modal" data-target=".modal-client">
                        <i class="fas fa-user-plus" style="font-size:16px;"></i> Ajouter un produit
                    </a> -->
                </div>
                <div class="tablediv">

                    <table class="table datatables" id="dataTable-1">
                      <thead>
                        <tr>
                          <th>Nom</th>
                          <th>Url</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($produits as $produit)
                          <tr>
                            <td>{{ $produit->nomProduit }}</td>
                            <td>{{ $produit->lienProduit }}</td>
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


@endsection
