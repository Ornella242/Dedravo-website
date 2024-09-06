@extends("app")

@section("content")
<style>
    .text-green{
        color: rgb(37, 192, 37)
    }

    .text-red {
        color: rgb(255, 45, 45);
    }
</style>

<main role="main" class="main-content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12">
          <h2 class="mb-2 page-title">Rôles</h2>
           <div class="mt-1">
               @include('alerts.alert-message')
            </div>
            <div class="d-flex justify-content-end">
                <a href="" class="btn  mt-1 mb-2 btn-long fw-bold btn-outline-warning "  data-toggle="modal" data-target="#exampleModal">
                    <i class="fas fa-shield" style="font-size:16px;"></i> Ajouter un rôle
                </a>
            </div>
            <div class="row">
                @foreach($roles as $role)
                    <div class="col-md-4 mb-4">
                            <div class="card shadow">
                                <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                    <span class="h2 mb-0">
                                        {{ $role->users->count() > 10 ? '10 +' : $role->users->count() }}
                                    </span>
                                    <p class="small text-muted mb-2">
                                        {{ $role->name }}{{ $role->users->count() > 1 ? 's' : '' }}
                                    </p>
                                    <a href=""  onclick="showFormButton({{$role->id}})" style="text-decoration: none"><i class="fas fa-eye text-green" style="font-size:24px;"></i></a>
                                    <a href="#" style="text-decoration: none" data-toggle="modal" data-target="#confirmDeleteModal-{{ $role->id }}">
                                        <i class="fas fa-trash text-danger" style="font-size:24px;"></i>
                                    </a>
                                    <!-- Modal de confirmation de suppression -->
                                    <div class="modal fade" id="confirmDeleteModal-{{ $role->id }}" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel-{{ $role->id }}" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="confirmDeleteModalLabel-{{ $role->id }}">Confirmation de suppression</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Êtes-vous sûr de vouloir supprimer ce rôle ? <br>
                                                    Assurer vous d'avoir supprimer tous les utilisateurs qui ont ce rôle ou d'avoir modifier leur rôle avant.
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Non</button>
                                                    <form id="deleteForm-{{ $role->id }}" action="{{ route('supprimerRole', ['id' => $role->id]) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Oui</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    <div class="col-auto">
                                        @if($role->name == 'Client')
                                            <img src="{{ asset('img/clients.webp') }}" height="70px" alt="client">
                                        @elseif($role->name == 'Administrateur')
                                            <img src="{{ asset('img/admin.webp') }}" height="70px" alt="administrateur">
                                        @elseif($role->name == 'Gestionnaire')
                                            <img src="{{ asset('img/gestionnaires.webp') }}" height="70px" alt="gestionnaire">
                                        @else
                                            <img src="{{ asset('img/default.webp') }}" height="70px" alt="default">
                                        @endif
                                    </div>
                                </div>
                                </div>
                            </div>
                    </div>
        @endforeach
        </div>
        </div>
    </div>
    @foreach($roles as $role)
        <div id="espaceRole">
            <div id="roleForm{{$role->id}}" class="col-md-12 mb-4" style="display: none;">
                <div class="card shadow">
                <div class="card-body">
                    <h2>Modifier les permissions</h2>
                    <div class="row align-items-center">
                        <div class="col">
                            <form method="POST" action="{{ route('modifierRole', ['id' => $role->id]) }}">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="name">Nom</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ $role->name }}">
                                </div>
                                <!-- Liste des permissions avec cases à cocher -->
                                <div class="form-group">
                                    <h4>Permissions</h4>
                                    @foreach($uniquePermissionTypes as $type)
                                    <div class="permission-checkbox mb-6">
                                        <h5>{{ $type }}</h5>
                                        <div class="table-responsive tablediv">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Permissions</th>
                                                        <th scope="col">Autorisé</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($permissions->where('type', $type) as $permission)
                                                    <tr>
                                                        <td>{{ $permission->name }}</td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="{{ $permission->name }}" name="permissions[]" value="{{ $permission->name }}"
                                                                    {{ $role->permissions->contains('name', $permission->name) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="{{ $permission->name }}"></label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <!-- Fin de la liste des permissions -->
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">Modifier</button>
                                </div>
                            </form>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">

                <h5 class="modal-title" id="exampleModalLabel">Ajouter un rôle</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('ajouterRole') }}">
                    @csrf
                    <div class="form-group">
                        <label for="name">Nom</label>
                        <input type="text" class="form-control" id="name" name="name">
                    </div>
                    <!-- Liste des permissions avec cases à cocher -->
                    <div class="form-group">
                        <h4>Permissions</h4>
                        <hr>
                        @foreach($uniquePermissionTypes as $type)
                        <div class="permission-checkbox mb-6">
                            <h5>{{ $type }}</h5>
                            <div class="row">
                                @foreach($permissions->where('type', $type) as $permission)
                                    <div class="col-lg-3">
                                        <div class="form-check ml-3">
                                            <input class="form-check-input" type="checkbox" id="{{ $permission->name }}" name="permissions[]" value="{{ $permission->name }}">
                                            <label class="form-check-label" for="{{ $permission->name }}">{{ $permission->name }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <hr>
                    @endforeach

                    </div>
                     <div class="d-flex justify-content-end">
                         <button type="submit" class="btn btn-primary">Ajouter</button>
                     </div>
                </form>

            </div>
        </div>
    </div>
</div>
</main>

<script>
    function showFormButton(roleId) {
        // Cacher tous les formulaires de rôles
        event.preventDefault();
        $('[id^=roleForm]').hide();

        // Afficher le formulaire spécifique au rôle cliqué
        $('#roleForm' + roleId).show();
    }
</script>

@endsection
