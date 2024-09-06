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
</style>
<main role="main" class="main-content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12">
          <h2 class="mb-2 page-title">Taux</h2>
            <div class="mt-1">
                @include('alerts.alert-message')
            </div>
          <div class="d-flex justify-content-end">
            @if(auth()->user()->hasPermission('ajout_des_taux'))
                <a href="" class="btn mt-1 mb-1 btn-outline-secondary fw-bold" data-toggle="modal" data-target="#varyModal">
                    <i class="fas fa-percent" style="font-size:16px;"></i> Ajouter un taux
                </a>
            @endif
          </div>
            <div class="row my-4">
                @foreach($tarifs as $tarif)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow">
                            <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col ">
                                @if($tarif->nom == "Commandes")
                                    <span class="h2 mb-0">{{ $tarif->montantTaux .' '. $tarif->taux}}</span>
                                    <p class="icon-yellow mb-2" style="font-weight: bold">{{$tarif->nom}} {{$tarif->signe .' '. $tarif->montant}} €</p>
                                @elseif($tarif->nom == "Livraison")
                                    <span class="h2 mb-0">{{ $tarif->montant}} €</span>
                                    <p class="icon-yellow mb-2" style="font-weight: bold">{{$tarif->nom}} {{$tarif->signe .' '. $tarif->montant}} €</p>
                                @endif

                                @if(auth()->user()->hasPermission('modification_des_taux'))
                                    <span class=""><a href="" style="text-decoration: none"  data-toggle="modal" data-target="#varyModalM{{$tarif->id}}" data-whatever="@mdo"><i class="fas fa-edit text-muted" style="font-size:24px;"></i></a></span>
                                @endif
                                {{--  modification  --}}
                                <div class="modal fade" id="varyModalM{{$tarif->id}}" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                        <h5 class="modal-title" id="varyModalLabel">Modification du taux</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('modifier', ['id' => $tarif->id]) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="nom" value="{{ $tarif->nom }}">
                                                <div class="form-group">
                                                    <label for="montant" class="col-form-label">Montant</label>
                                                    @if($tarif->nom == "Commandes")
                                                        <div class="input-group">
                                                            <input type="text" name="montantTaux" class="form-control" id="montant" value="{{ $tarif->montantTaux }}">
                                                            <div class="input-group-append">
                                                                <select class="custom-select bg-light" id="inputGroupSelect04" name="taux">
                                                                    <option value="%" @if ($tarif->taux == '%') selected @endif>%</option>
                                                                    <option value="€" @if ($tarif->taux == '€') selected @endif>€</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    @elseif($tarif->nom == "Livraison")
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder="Montant" name="montant" value="{{ $tarif->montant }}" aria-label="Montant" aria-describedby="basic-addon1">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text" id="basic-addon2">€</span>
                                                        </div>
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex justify-content-end">
                                                    <button type="submit" class="btn mb-2 btn-primary">Modifier</button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                    </div>
                                </div>

                                </div>
                                <div class="col-auto">
                                    @if($tarif->nom == "Livraison")
                                        <span class="fas fa-truck icon-yellow mb-0" style="font-size:32px;"></span>
                                    @else
                                        <span class="fas fa-bag-shopping icon-yellow mb-0" style="font-size:32px;"></span>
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
        </div>
    </div>
</div>

{{--  ajout  --}}
<div class="modal fade" id="varyModal" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="varyModalLabel">Ajout du taux</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form action="{{ route('enregistrer') }}" method="POST">
                @csrf
              <div class="form-group">
                <label for="condition" class="col-form-label">Type</label>
                  <div class="input-group mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <select class="custom-select bg-light border-0" id="inputGroupSelectNom" name="nom">
                                <option value="Veuillez Choisir" selected>Choisir le type</option>
                                <option value="Commandes"> Commandes </option>
                                <option value="Livraison"> Livraison </option>
                            </select>
                        </div>

                        <div id="selectSigneContainer" class="input-group-append d-none">
                            <select class="custom-select bg-light border-0" id="inputGroupSelectSigne" name="signecommande">
                                <option selected> < </option>
                                <option> <= </option>
                                <option> > </option>
                                <option> >= </option>
                            </select>
                        </div>

                        <div id="selectKgContainer" class="input-group-append d-none">
                            <select class="input-group-text border-0" id="basic-addonkg" name="signelivraison">
                                <option selected>/kg</option>
                            </select>
                        </div>

                        <input type="text" class="form-control" placeholder="Montant" name="montant" aria-label="Montant" aria-describedby="basic-addon1">

                        <div class="input-group-append">
                            <span class="input-group-text" id="basic-addon2">€</span>
                        </div>
                    </div>
                </div>
                  <div class="input-group"  id="tauxInput" style="display: none;">
                      <input type="text" name="montantTaux" class="form-control" id="recipient-name" placeholder="Taux">
                      <div class="input-group-append">
                          <select class="custom-select bg-light" id="inputGroupSelect04" name="taux">
                              <option selected>%</option>
                              <option>€</option>
                          </select>
                      </div>
                  </div>
                </div>
                <div class="d-flex justify-content-end">
                <button type="submit" class="btn mb-2 btn-primary">Ajouter</button>
                </div>
          </form>
        </div>
      </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" async></script>
<script>
    $(document).ready(function() {
        $('#inputGroupSelectNom').change(function() {
            var selectedValue = $(this).val();

            // Cacher tous les containers
            $('#selectSigneContainer').addClass('d-none');
            $('#selectKgContainer').addClass('d-none');
            $('#euroContainer').addClass('d-none');

            // Afficher le container approprié en fonction de la sélection
            if (selectedValue === 'Commandes') {
                $('#selectSigneContainer').removeClass('d-none');
                $('#euroContainer').removeClass('d-none');
                $('#tauxInput').show(); // Afficher le champ Taux
            } else if (selectedValue === 'Livraison') {
                $('#selectKgContainer').removeClass('d-none');
                $('#tauxInput').hide(); // Cacher le champ Taux
            }
        });
    });
</script>
</main>

@endsection
