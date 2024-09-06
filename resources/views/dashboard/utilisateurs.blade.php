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
        width: 15px;
        height: 15px;
        background-color: #F9DD00;
        border-radius: 50%;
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
        color: #000; /*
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
          <h2 class="mb-2 page-title">Utilisateurs</h2>
          <div class="row my-4">
            <!-- Small table -->
            <div class="col-md-12">
              <div class="card shadow">
                <div class="card-body">
                  <!-- table -->
                  <div class="d-flex justify-content-end">
                    @if(auth()->user()->hasPermission('ajout_des_utilisateurs'))
                        <a href="" class="btn mt-2 mb-4 btn-long fw-bold custom-btn " data-toggle="modal" data-target=".modal-user">
                            <i class="fas fa-user-plus" style="font-size:16px;"></i> Ajouter un utilisateur
                        </a>
                    @endif
                </div>
                <div class="tablediv">

                    <table class="table datatables" id="dataTable-1">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Noms</th>
                          <th>Prénoms</th>
                          <th>Emails</th>
                          <th>Numéros</th>
                          <th>Adresses</th>
                          <th>Roles</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                          @foreach ($users as $user )
                        <tr>
                          <td>
                              <div class="outer-circle">
                                  <div class="circle-icon" data-toggle="modal" data-target="#defaultModal{{$user->id}}">
                                      <i class="fas fa-plus"></i>
                                  </div>
                              </div>
                                  <div class="modal fade" id="defaultModal{{$user->id}}" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title" id="defaultModalLabel">Détails de {{$user->prenom}}</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                          </div>
                                          <div class="modal-body">
                                              <table class="table">
                                                  <tbody>

                                                      <tr>
                                                          <td>Nom</td>
                                                          <td>{{$user->nom}}</td>
                                                      </tr>
                                                      <tr>
                                                          <td>Prénoms</td>
                                                          <td>{{$user->prenom}}</td>
                                                      </tr>
                                                      <tr>
                                                          <td>Email</td>
                                                          <td>{{$user->email}}</td>
                                                      </tr>
                                                      <tr>
                                                          <td>Téléphone</td>
                                                          <td>{{$user->numero}}</td>
                                                      </tr>
                                                      <tr>
                                                          <td>Adresse</td>
                                                          <td>{{$user->adresse}}</td>
                                                      </tr>
                                                  </tbody>
                                              </table>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                              </div>
                          </td>

                          <td>{{$user->nom}}</td>
                          <td>{{$user->prenom}}</td>
                          <td>{{$user->email}}</td>
                          <td>{{$user->numero}}</td>
                          <td>{{$user->adresse}}</td>
                          @if($user->role->name == 'Gestionnaire')
                              <td class="text-warning">
                                  <i class="fas fa-shield" style="font-size:16px;"></i> {{$user->role->name}}
                              </td>
                              @elseif($user->role->name == 'Administrateur')
                              <td class="text-danger">
                                  <i class="fas fa-lock" style="font-size:16px;"></i> {{$user->role->name}}
                              </td>
                              @elseif($user->role->name == 'Client')
                              <td class="text-success">
                                  <i class="fas fa-user" style="font-size:16px;"></i> {{$user->role->name}}
                              </td>
                          @endif
                          <td>
                              @if(auth()->user()->hasPermission('modification_des_utilisateurs'))
                                  <a href="" class="fw-bold" style="text-decoration: none;" data-toggle="modal" data-target=".modal-userM{{$user->id}}">
                                      <i class="fas fa-edit text-success" style="font-size:16px;"></i>
                                  </a>
                              @endif
                               {{--  Modifier un utilisateur  --}}
                              <div class="modal fade modal-userM{{$user->id}} modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
                                  <div class="modal-dialog modal-sm" role="document">
                                  <div class="modal-content">
                                      <div class="modal-header">
                                      <h5 class="modal-title" id="defaultModalLabel">Modifier un utilisateur</h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                      </button>
                                      </div>
                                      <div class="modal-body">
                                          <form method="POST" action="{{ route('modifierUser', ['id' => $user->id]) }}">
                                              {{ csrf_field() }}
                                              {{ method_field('put') }}
                                          <div class="list-group list-group-flush my-n3 ">
                                              <label class="form-label  mt-4" for="basicFullname">Nom</label>
                                              <div class="input-group mb-3">
                                                  <div class="input-group-prepend">
                                                      <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                                                  </div>
                                                  <input type="text" name="nom" value="{{$user->nom ?? '' }}" class="form-control" placeholder="Nom" aria-label="Nom" aria-describedby="basic-addon1">
                                              </div>

                                              <label class="form-label  mt-1" for="basicFullname">Prénoms</label>
                                              <div class="input-group mb-3">
                                                  <div class="input-group-prepend">
                                                      <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                                                  </div>
                                                  <input type="text" name="prenom" value="{{$user->prenom ?? '' }}" class="form-control" placeholder="prenom" aria-label="prenom" aria-describedby="basic-addon1">
                                              </div>

                                              <label class="form-label mt-1" for="basicFullname">Email</label>
                                              <div class="input-group mb-3">
                                                  <div class="input-group-prepend">
                                                      <span class="input-group-text" id="basic-addon1"><i class="fas fa-envelope" style="font-size:16px;"></i></span>
                                                  </div>
                                                  <input type="email" name="email" value="{{$user->email ?? '' }}" class="form-control" placeholder="email" aria-label="email" aria-describedby="basic-addon1">
                                              </div>


                                              <label class="form-label mt-1" for="basicFullname">Téléphone</label>
                                              <div class="input-group mb-3">
                                                  <div class="input-group-prepend">
                                                      <span class="input-group-text" id="basic-addon1"><i class="fas fa-phone" style="font-size:16px;"></i></span>
                                                  </div>
                                                  <input type="text" name="numero" value="{{$user->numero ?? '' }}" class="form-control" placeholder="telephone" aria-label="telephone" aria-describedby="basic-addon1">
                                              </div>

                                              <label class="form-label mt-1" for="basicFullname">Adresse</label>
                                              <div class="input-group mb-3">
                                                  <div class="input-group-prepend">
                                                      <span class="input-group-text" id="basic-addon1"><i class="fas fa-map-pin" style="font-size:16px;"></i></span>
                                                  </div>
                                                  <input type="text" name="adresse" value="{{$user->adresse ?? '' }}" class="form-control" placeholder="Adresse" aria-label="Adresse" aria-describedby="basic-addon1">
                                              </div>

                                              <label class="form-label mt-1" for="basicFullname">Rôle</label>
                                              <div class="form-group">
                                                  <select class="form-control" id="role_id" name="role_id">
                                                      <option value="">Sélectionnez un role</option>
                                                      @foreach($roles as $role)
                                                          <option value="{{$role->id}}" {{$role->id == $user->role->id ? "selected" : ""}}>{{$role->name}}</option>
                                                      @endforeach
                                                  </select>
                                              </div>

                                              <!-- Bouton Soumettre -->
                                              <div class="list-group-item bg-transparent d-flex justify-content-end">
                                                  <button type="submit" class="btn btn-primary"><i class="fas fa-edit" style="font-size:16px;"></i>Modifier</button>
                                              </div>
                                          </div> <!-- / .list-group -->
                                      </form>
                                  </div>
                                  </div>
                                  </div>
                              </div>

                              @if(auth()->user()->hasPermission('suppression_des_utilisateurs'))
                                  <!-- Lien de suppression avec icône -->
                                  <a href="#" class="fw-bold" style="text-decoration: none;" data-toggle="modal" data-target="#confirmDeleteModal-{{ $user->id }}">
                                      <i class="fas fa-trash text-danger" style="font-size:16px;"></i>
                                  </a>
                              @endif

                              <!-- Modal de confirmation de suppression -->
                              <div class="modal fade" id="confirmDeleteModal-{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel-{{ $user->id }}" aria-hidden="true">
                                  <div class="modal-dialog" role="document">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <h5 class="modal-title" id="confirmDeleteModalLabel-{{ $user->id }}">Confirmation de suppression</h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                              </button>
                                          </div>
                                          <div class="modal-body">
                                              Êtes-vous sûr de vouloir supprimer cet utilisateur ?
                                          </div>
                                          <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Non</button>
                                              <form id="deleteForm-{{ $user->id }}" action="{{ route('supprimerUtilisateur', ['id' => $user->id]) }}" method="POST">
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

    {{--  ajout d'un utilisateur  --}}
    <div class="modal fade modal-user modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="defaultModalLabel">Ajouter un utilisateur</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST" action="{{ route('ajouterUser') }}">
                @csrf
                <div class="list-group list-group-flush my-n3 ">
                    <label class="form-label  mt-4" for="basicFullname">Nom</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                        </div>
                        <input type="text"  name="nom" class="form-control" placeholder="Nom" aria-label="Nom" aria-describedby="basic-addon1">
                    </div>

                    <label class="form-label  mt-1" for="basicFullname">Prénoms</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="basic-addon1"><i class="fas fa-user" style="font-size:16px;"></i></span>
                        </div>
                        <input type="text" name="prenom" class="form-control" placeholder="prenom" aria-label="prenom" aria-describedby="basic-addon1">
                    </div>

                    <label class="form-label mt-1" for="basicFullname">Email</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="basic-addon1"><i class="fas fa-envelope" style="font-size:16px;"></i></span>
                        </div>
                        <input type="email" name="email" class="form-control" placeholder="email" aria-label="email" aria-describedby="basic-addon1">
                    </div>


                    <label class="form-label mt-1" for="basicFullname">Téléphone</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="basic-addon1"><i class="fas fa-phone" style="font-size:16px;"></i></span>
                        </div>
                        <input type="text" name="numero" class="form-control" placeholder="telephone" aria-label="telephone" aria-describedby="basic-addon1">
                    </div>

                    <label class="form-label mt-1" for="basicFullname">Rôle</label>
                    <div class="form-group">
                        <select class="form-control" id="role_id" name="role_id">
                            <option value="">Sélectionnez un role</option>
                            @foreach($roles as $role)
                            <option value="{{$role->id}}">{{$role->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Bouton Soumettre -->
                    <div class="list-group-item bg-transparent d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus" style="font-size:16px;"></i>Ajouter</button>
                    </div>
                </div> <!-- / .list-group -->
            </form>
        </div>
        </div>
      </div>
    </div>
  </main> <!-- main -->
@endsection
