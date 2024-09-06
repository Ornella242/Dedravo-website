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
          <h2 class="mb-2 page-title">Permissions</h2>
          <div class="row my-4">
            <!-- Small table -->
            <div class="col-md-12">
              <div class="card shadow">
                <div class="card-body">
                  <!-- table -->
                    <div class="mt-1">
                        @include('alerts.alert-message')
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="" class="btn  mt-2 mb-4 btn-long fw-bold custom-btn " data-toggle="modal" data-target="#modal-perm">
                            <i class="fas fa-key" style="font-size:16px;"></i> Ajouter une permission
                        </a>
                    </div>
                    <div class="tablediv">

                        <table class="table datatables" id="dataTable-1">
                              <thead>
                              <tr>
                                  <th>Nom de la permission</th>
                                  <th>Description</th>
                                  <th>Type</th>
                                  <th>Actions</th>
                              </tr>
                              </thead>

                              <tbody>
                              @foreach($permissions as $permission)
                              <tr>
                                  <td>{{ ucfirst(str_replace('_', ' ', $permission->name)) }}</td>
                                  <td>{{ $permission->description }}</td>
                                  <td>{{ $permission->type }}</td>
                                  <td>
                                      <a href="" class="btn mt-2 btn-long fw-bold" data-toggle="modal" data-target="#modal-permM{{$permission->id}}">
                                          <i class="fas fa-edit text-success" style="font-size:24px;"></i>
                                      </a>
                                      {{--  Modifier une permission  --}}
                                      <div class="modal fade" id="modal-permM{{$permission->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                                          <div class="modal-dialog" role="document">
                                          <div class="modal-content">
                                              <div class="modal-header">
                                              <h5 class="modal-title" id="modal-permLabel">Modification de permission</h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                              </button>
                                              </div>
                                              <div class="modal-body">
                                              <form method="POST" action="{{ route('modifierPermission', ['id' => $permission->id]) }}" id="permissionFormM">
                                                  @csrf
                                                  @method('PUT')
                                                  <div class="form-group">
                                                  <label for="recipient-name" class="col-form-label">Nom</label>
                                                  <input type="text" name="name" class="form-control" id="recipient-name" value="{{ $permission->name ?? '' }}">
                                                  </div>
                                                  <div class="form-group">
                                                  <label for="recipient-description" class="col-form-label">Description</label>
                                                  <input type="text" name="description" class="form-control" id="recipient-description" value="{{ $permission->description ?? '' }}">
                                                  </div>
                                                  <div class="form-group">
                                                      <label for="recipient-type" class="col-form-label">Type</label>
                                                      <select name="type" class="form-control" id="recipient-type">
                                                          <option value="">Choisissez un type</option>
                                                          <option value="Accueil" {{ isset($permission) && $permission->type == 'Accueil' ? 'selected' : '' }}>Accueil</option>
                                                          <option value="Utilisateurs" {{ isset($permission) && $permission->type == 'Utilisateurs' ? 'selected' : '' }}>Utilisateurs</option>
                                                          <option value="Facture et paiement" {{ isset($permission) && $permission->type == 'Facture et paiement' ? 'selected' : '' }}>Facture et paiement</option>
                                                          <option value="Roles et permissions" {{ isset($permission) && $permission->type == 'Roles et permissions' ? 'selected' : '' }}>Roles et permissions</option>
                                                          <option value="Blogs" {{ isset($permission) && $permission->type == 'Blogs' ? 'selected' : '' }}>Blogs</option>
                                                          <option value="Produits et commandes" {{ isset($permission) && $permission->type == 'Produits/commandes/Expéditions' ? 'selected' : '' }}>Produits/commandes/Expéditions</option>
                                                      </select>
                                                  </div>
                                                  <div class="d-flex justify-content-end">
                                                      <button type="submit" class="btn mb-2 btn-success" id="submitButtonM">Modifier</button>
                                                  </div>
                                              </form>
                                              </div>
                                          </div>
                                          </div>
                                      </div>

                                      <!-- Lien de suppression avec icône -->
                                      <a href="#" class="btn mt-2  btn-long fw-bold" data-toggle="modal" data-target="#confirmDeleteModal-{{ $permission->id }}">
                                          <i class="fas fa-trash text-danger" style="font-size:24px;"></i>
                                      </a>

                                      <!-- Modal de confirmation de suppression -->
                                      <div class="modal fade" id="confirmDeleteModal-{{ $permission->id }}" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel-{{ $permission->id }}" aria-hidden="true">
                                          <div class="modal-dialog" role="document">
                                              <div class="modal-content">
                                                  <div class="modal-header">
                                                      <h5 class="modal-title" id="confirmDeleteModalLabel-{{ $permission->id }}">Confirmation de suppression</h5>
                                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                          <span aria-hidden="true">&times;</span>
                                                      </button>
                                                  </div>
                                                  <div class="modal-body">
                                                      Êtes-vous sûr de vouloir supprimer cette permission ?
                                                  </div>
                                                  <div class="modal-footer">
                                                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Non</button>
                                                      <form id="deleteForm-{{ $permission->id }}" action="{{ route('supprimerPermission', ['id' => $permission->id]) }}" method="POST">
                                                          @csrf
                                                          @method('DELETE')
                                                          <button type="submit" class="btn btn-danger">Oui</button>
                                                      </form>
                                                  </div>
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
            </div> <!-- simple table -->
          </div> <!-- end section -->
        </div> <!-- .col-12 -->
      </div> <!-- .row -->
    </div> <!-- .container-fluid -->

    {{--  ajout d'une permission  --}}
    <div class="modal fade" id="modal-perm" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modal-permLabel">Nouvelle permission</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form method="POST" action="{{ route('ajouterPermission') }}" id="permissionForm">
                @csrf
                <div class="form-group">
                  <label for="recipient-name" class="col-form-label">Nom</label>
                  <input type="text" name="name" class="form-control" id="recipient-name">
                </div>
                <div class="form-group">
                  <label for="recipient-description" class="col-form-label">Description</label>
                  <input type="text" name="description" class="form-control"
                </div>
                <div class="form-group">
                    <label for="recipient-type" class="col-form-label">Type</label>
                    <select name="type" class="form-control" id="recipient-type">
                        <option>Choisissez un type</option>
                        <option value="Utilisateurs">Utilisateurs</option>
                        <option value="Facture et paiement">Facture et paiement</option>
                        <option value="Roles et permissions">Roles et permissions</option>
                        <option value="Blogs">Blogs</option>
                        <option value="Produits et commandes">Produits/commandes/Expéditions</option>
                    </select>
                </div>
                  <div class="d-flex justify-content-end">
                    <button type="submit" class="btn mb-2 btn-primary" id="submitButton">Ajouter</button>
                  </div>
              </form>
            </div>
          </div>
        </div>
    </div>
  </main> <!-- main -->

  <script>
    document.getElementById('permissionForm').addEventListener('submit', function (e) {
        var submitButton = document.getElementById('submitButton');
        submitButton.disabled = true;
        submitButton.innerHTML = `
             <button class="btn mb-2 btn-primary" type="button" disabled>
                      <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                      <span class="sr-only">Chargement...</span>
            </button>
        `;
    });

    document.getElementById('permissionFormM').addEventListener('submit', function (e) {
        var submitButton = document.getElementById('submitButtonM');
        submitButton.disabled = true;
        submitButton.innerHTML = `
              <button class="btn mb-2 btn-success" type="button" disabled>
                      <span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
                      <span class="sr-only">Chargement...</span>
              </button>
        `;
    });
  </script>
@endsection
