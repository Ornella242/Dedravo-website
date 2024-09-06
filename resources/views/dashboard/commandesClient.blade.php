@extends("app")

@section("content")

<main role="main" class="main-content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12">
          <h2 class="mb-2 page-title">Commandes</h2>
           <div class="mt-1">
               @include('alerts.alert-message')
            </div>

            <div class="col-md-12">
                <div class="card shadow">
                  <div class="card-body">
                    <!-- table -->
                    <table class="table datatables" id="dataTable-1">
                      <thead>
                        <tr>
                          <th>Date Commande</th>
                          <th>N° commande</th>
                          <th>Statut</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                          @foreach($commandes as $commande)
                             <tr>
                                  <td>{{ formatDate($commande->dateCommande) }}</td>
                                  <td>#{{$commande->numero_commande}}</td>
                                  <td class="text-warning" style="font-weight: bold">{{ getStatusCommande($commande->id) }}</td>
                                  <td>
                                    <a style="text-decoration: none; color:green; margin-top:2px" href="/details-commande/{{ $commande->id }}">
                                        <i class="fas fa-eye text-success mt-8" style="font-size:24px;"></i>
                                    </a>
                                  </td>
                              </tr>
                          @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
        </div>
        </div>
    </div>
</main>


@endsection
