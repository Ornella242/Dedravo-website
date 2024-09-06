@extends("app")

@section("content")

    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">
                    <h2 class="h3 mb-4 page-title">Détails expédition</h2>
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
                     <div class="col-lg-6 justify-content-start" style="">
                        <a href="javascript:history.back()" class="btn btn-outline-secondary mt-1"><i class="fas fa-chevron-left"></i> Retour</a>
                    </div>
                    <div class="row mt-5 align-items-center">
                        <div class="col-lg-3">
                            <img src="{{ url('/qrcode/' . $expedition->qrCode) }}" width="90%" alt="..." class="avatar rounded-1">
                        </div>
                        <div id="printableArea" class="col-lg-9">
                            <div class="row align-items-center">
                                <div class="col-md-12 mt-4">
                                    <h4 class="mb-1">Expédition N° :&nbsp; {{ $expedition->numero_expedition }}</h4>
                                    <p class="small mb-3" style="top:-5px;"><span class="badge badge-dark">Date : {{ formatDate($expedition->dateDepot) }}</span></p>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-lg-6">
                                    <b class="mt-3">{{ $expedition->depart }}&nbsp;&nbsp;&nbsp;<i class="fas fa-arrow-right"></i>&nbsp;&nbsp;&nbsp;{{ $expedition->destination }}</b><br>
                                    <br>
                                    <b class="mt-3">N° colis : {{ $expedition->numeroColis }}</b> <br><br>
                                    <b class="mt-3">Montant expédition : {{ $expedition->montantExpedition }} {{ $expedition->depart == "BENIN" ? "FCFA" : "€" }}</b><br>
                                    <br>
                                    <b><span class="dot dot-lg bg-warning mr-2"></span>{!! badgeStatus(getStatusExpedition($expedition->id)) !!}</b><br>
                                    <br>
                                    @if(Auth::user()->role->name == 'Administrateur')
                                        <div class="mt-3">
                                            <a href="" class="btn btn-outline-primary" data-toggle="modal" data-target="#varyModal"><i class="fas fa-credit-card"></i> Mode de règlement</a>

                                            {{--  <a href="javascript:void(0);" onclick="previewAndPrint()" class="btn btn-success" style="color: white"><i class="fas fa-printer"></i> Imprimer</a>  --}}
                                            <a href="{{ route('expedition.preview', ['id' => $expedition->id]) }}" class="btn btn-success" style="color: white"><i class="fas fa-printer"></i> Imprimer</a>
                                            <a href="" class="btn btn-outline-dark mt-1" data-toggle="modal" data-target="#notes"><i class="fas fa-file"></i> Notes</a>
                                        </div>
                                    @else
                                        <div class="mt-3">
                                            <a href="" class="btn btn-outline-primary" data-toggle="modal" data-target="#varyModal"><i class="fas fa-credit-card"></i> Mode de règlement</a>

                                            {{--  <a href="javascript:void(0);" onclick="previewAndPrint()" class="btn btn-success" style="color: white"><i class="fas fa-printer"></i> Imprimer</a>  --}}
                                            <a href="{{ route('expedition.preview', ['id' => $expedition->id]) }}" class="btn btn-success" style="color: white"><i class="fas fa-printer"></i> Imprimer</a>
                                            <a href="" class="btn btn-outline-dark mt-1" data-toggle="modal" data-target="#notes"><i class="fas fa-file"></i> Notes</a>
                                        </div>
                                    @endif
                                    
                                    <a href="{{ route('facture-expedition.apercu', getFactureExpedition($expedition->id)['id'])}}" class="btn btn-outline-warning mt-1"><i class="fas fa-file"></i> Facture</a>

                                    <div class="modal fade" id="notes" tabindex="-1" role="dialog" aria-labelledby="notesLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">

                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="varyModalLabel">Notes</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form method="POST" action="{{ route('ajoutNoteExpedition') }}">
                                                        @csrf
                                                        <input type="hidden" name="expedition_id" value="{{ $expedition->id }}">
                                                        <textarea row="14" class="form-control" name="note" id="">{{ $expedition->notes }}</textarea>
                                                        <button type="submit" class="btn mb-2 btn-light float-right mt-3">Enregistrer</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="varyModal" tabindex="-1" role="dialog" aria-labelledby="varyModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="varyModalLabel">Mode de règlement</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="POST" action="{{ route('enregistrerTypeReglement') }}">
                                                    @csrf

                                                    <input type="hidden" name="facture_id" value="{{getFactureExpedition($expedition->id)['id']}}">
                                                    <label for="custom-select">Mode de règlement</label>
                                                    <select class="custom-select" id="custom-select" name="type_reglement">
                                                    <option selected>Séléctionnez le mode de règlement</option>
                                                    <option value="Mobile Money">Mobile Money</option>
                                                    <option value="Virement Bancaire">Virement Bancaire</option>
                                                    <option value="Paiement Cash">Paiement Cash</option>
                                                    </select>
                                                    <div class="modal-footer">
                                                    <button type="submit" class="btn mb-2 btn-primary">Enregistrer</button>
                                                    </div>
                                                </form>
                                            </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-6 mt-2">
                                    <table class="table table-sm table-borderless" width="100%">
                                        <tr style="">
                                            <th class="text-left">Nom :</th>
                                            <td class="text-right">{{ $client->nom }}</td>
                                        </tr>
                                        <tr style="">
                                            <th class="text-left">Prénom(s) :</th>
                                            <td class="text-right">{{ $client->prenom }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-left">Téléphone :</th>
                                            <td class="text-right">{{ $client->numero }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-left">E-mail :</th>
                                            <td class="text-right">{{ $client->email }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-left">Adresse :</th>
                                            <td class="text-right">{{ $client->adresse }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <!-- /.col-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    </main>

    <script type="text/javascript">
        function previewAndPrint() {
            // Obtenir le contenu HTML à imprimer
            var divContents = document.getElementById("printableArea").innerHTML;

            // Ouvrir une nouvelle fenêtre ou onglet
            var printWindow = window.open('', '', 'height=800,width=800');

            // Créer le contenu HTML pour la nouvelle fenêtre
            printWindow.document.write('<html><head><title>Aperçu de l\'impression</title>');
            printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">');
            printWindow.document.write('</head><body>');
            printWindow.document.write(divContents);
            printWindow.document.write('</body></html>');

            // Fermer le document pour terminer l'écriture
            printWindow.document.close();

            // Attendre que le contenu soit entièrement chargé avant d'imprimer
            printWindow.onload = function() {
                printWindow.print();
            };
        }
    </script>


@endsection
