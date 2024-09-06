@extends("app")

@section("content")

    <main role="main" class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">
                    <h2 class="h3 mb-4 page-title">Détails commande</h2>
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
                    <div class="row align-items-center">
                        <div class="col-lg-3">
                            <img src="{{ url('/qrcode/' . $commande->qrCode) }}" width="90%" alt="..." class="avatar rounded-1">
                        </div>
                        <div id="printableArea" class="col-lg-9">
                            <div class="row align-items-center">
                                <div class="col-md-12 mt-2">
                                    <h4 class="mb-1">Commande N° :&nbsp; {{ $commande->numero_commande }}</h4>
                                    <p class="small mb-3" style="top:-5px;"><span class="badge badge-dark">Date : {{ formatDate($commande->dateCommande) }}</span></p>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-lg-6">
                                    <b><span class="dot dot-lg bg-warning mr-2"></span>{!! badgeStatus(getStatusCommande($commande->id)) !!}</b><br>
                                    <br>
                                    <b class="mt-3">Numero colis : {{ $commande->numeroColis }}</b><br><br>

                                    <b class="mt-3">Montant commande : {{ $commande->montantCommande }}</b> €<br>
                                    <b class="mt-3">Commission commande : {{ $commande->commissionCommande }}</b> €<br>
                                    <b class="mt-3">Commission livraison : {{ (int)$commande->commissionLivraison == "0" ? "En attente" : $commande->commissionLivraison. " €" }}</b>
                                    <br>
                                    
                                    @if(Auth::user()->role->name == 'Administrateur')
                                        <div class="mt-3">
                                            <a href="" class="btn btn-outline-danger" data-toggle="modal" data-target="#poidsModal"><i class="fas fa-kilo"></i>Poids</a>

                                            <a href="" class="btn btn-outline-primary" data-toggle="modal" data-target="#varyModal"><i class="fas fa-credit-card"></i> Mode de règlement</a>

                                            {{--  <a href="javascript:void(0);" onclick="previewAndPrint()" class="btn btn-success" style="color: white"><i class="fas fa-printer"></i> Imprimer</a>  --}}
                                            <a href="{{ route('commande.preview', ['id' => $commande->id]) }}" class="btn btn-success" style="color: white"><i class="fas fa-printer"></i> Imprimer</a>
                                            <a href="" class="btn btn-secondary mt-1" data-toggle="modal" data-target="#devis"><i class="fas fa-file"></i> Devis</a>
                                            <a href="" class="btn btn-outline-dark mt-1" data-toggle="modal" data-target="#notes"><i class="fas fa-file"></i> Notes</a>
                                        </div>
                                    @else
                                        <div class="mt-3">
                                            <a href="" class="btn btn-outline-danger" data-toggle="modal" data-target="#poidsModal"><i class="fas fa-kilo"></i>Poids</a>

                                            <a href="" class="btn btn-outline-primary" data-toggle="modal" data-target="#varyModal"><i class="fas fa-credit-card"></i> Mode de règlement</a>

                                            {{--  <a href="javascript:void(0);" onclick="previewAndPrint()" class="btn btn-success" style="color: white"><i class="fas fa-printer"></i> Imprimer</a>  --}}
                                            <a href="{{ route('commande.preview', ['id' => $commande->id]) }}" class="btn btn-success" style="color: white"><i class="fas fa-printer"></i> Imprimer</a>
                                            <a href="" class="btn btn-secondary mt-1" data-toggle="modal" data-target="#devis"><i class="fas fa-file"></i> Devis</a>
                                            <a href="" class="btn btn-outline-dark mt-1" data-toggle="modal" data-target="#notes"><i class="fas fa-file"></i> Notes</a>
                                        </div>
                                    @endif

                                    <a href="{{ route('facture.apercu', getFacture($commande->id)['id'])}}" class="btn btn-outline-warning mt-1"><i class="fas fa-file"></i> Facture</a>


                                    <div class="modal fade" id="devis" tabindex="-1" role="dialog" aria-labelledby="devisLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                        <?php
                                            // Formater le contenu de la carte comme message WhatsApp
                                            $message = "ACHATS\n";
                                            $message .= "MONTANT : " . $commande->montantCommande . " EU\n";
                                            $tauxInfo = getTauxInfo(calculCommission($commande->montantCommande, $commande->poids));
                                            $message .= "COMMISSION " . $tauxInfo['montantTaux'] . $tauxInfo['taux'] . " : " . $commande->commission . " EU\n";
                                            $message .= "TOTAL : " . ($commande->montantCommande + $commande->commission) . " EU\n";
                                            $message .= separateurMilliers(convertirEuroEnFrancCFA($commande->montantCommande + $commande->commission)) . " ( taux appliqué 660FCFA )";

                                            // Encoder le message pour l'URL
                                            $encodedMessage = urlencode($message);
                                        ?>

                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <button type="button" class="close text-15" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <br>
                                                <div class="card" id="contentToCopy">
                                                    <div class="m-2">
                                                        <b>ACHATS</b><br>
                                                        MONTANT : {{ $commande->montantCommande }} EU<br>
                                                        COMMISSION <?= $tauxInfo['montantTaux'].$tauxInfo['taux'] ?> : <?= $commande->commission ?> EU<br>
                                                        TOTAL : <?= $commande->montantCommande + $commande->commission ?> EU<br>
                                                        <?= separateurMilliers(convertirEuroEnFrancCFA($commande->montantCommande + $commande->commission)) ?> ( taux appliqué 660FCFA )
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-primary" onclick="copyToClipboard()">Copier</button>
                                                @if($client->numero != null)
                                                    <a href="https://api.whatsapp.com/send?phone={{ verifierNumeroAvecPlus($client->numero)  }}&text=<?= $encodedMessage ?>" class="btn btn-success" target="_blank">Partager sur WhatsApp</a>
                                                @endif
                                            </div>
                                        </div>
                                        </div>
                                    </div>


                                    <div class="modal fade" id="poidsModal" tabindex="-1" role="dialog" aria-labelledby="poidsModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="poidsModalLabel">Poids du colis</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form method="POST" action="{{ route('modifierMontantLivraison') }}">
                                                        @csrf
                                                        <input type="hidden" name="commande_id" value="{{ $commande->id }}">
                                                        <label for="custom-select">Poids</label>
                                                        <div class="input-group mb-3">
                                                            <input type="number" name="poids" class="form-control poids" onkeyup="calculMontantCommission( {{ $commande->montantCommande }} )" onchange="calculMontantCommission( {{ $commande->montantCommande }} )" placeholder="Entrez le poids" aria-label="poids" aria-describedby="basic-addon1" step="0.01" required>
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="basic-addon1">KG</span>
                                                            </div>
                                                        </div>
                                                        <div class="card mt-2">
                                                            <div class="row">
                                                                <div class="col-lg-6"><h5 class="float-left m-3">Livraison (€)</h5></div>
                                                                <div class="col-lg-6"><h5 class="float-right m-3 montant-commission-livraison">...</h5></div>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn mb-2 btn-danger float-right mt-3">Modifier</button>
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

                                                    <input type="hidden" name="facture_id" value="{{getFacture($commande->id)['id']}}">
                                                    <label for="custom-select">Mode de règlement</label>
                                                    <select class="custom-select" id="custom-select" name="type_reglement">
                                                    <option selected>Séléctionnez le mode de règlement</option>
                                                    <option value="Mobile Money">Mobile Money</option>
                                                    <option value="Virement Bancaire">Virement Bancaire</option>
                                                    <option value="Paiement Cash">Paiement Cash</option>
                                                    </select>
                                                    <button type="submit" class="btn mb-2 btn-primary float-right mt-3">Enregistrer</button>
                                                </form>
                                            </div>
                                            </div>
                                        </div>
                                    </div>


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
                                                    <form method="POST" action="{{ route('ajoutNoteCommande') }}">
                                                        @csrf
                                                        <input type="hidden" name="commande_id" value="{{ $commande->id }}">
                                                        <textarea row="14" class="form-control" name="note" id="">{{ $commande->notes }}</textarea>
                                                        <button type="submit" class="btn mb-2 btn-light float-right mt-3">Enregistrer</button>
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

                    <h6 class="mb-3">Produits</h6>
                    <div class="row">
                        <table class="table table-borderless table-striped" width="100%">
                            <thead>
                                <tr role="row">
                                    <th class="text-center">Url</th>
                                    <th class="text-center">Description</th>
                                    <th class="text-center">Prix Unitaire</th>
                                    <th class="text-center">Quantité</th>
                                    <th class="text-center">Total</th>
                                </tr>
                            </thead>
                            <tbody width="100%">
                                @php
                                    $total = 0;
                                    $total = $commande->montantCommande + $commande->commissionCommande + $commande->commissionLivraison;
                                @endphp

                                @foreach($produits as $produit)
                                    <tr>
                                        <td><a href="{{ $produit->lienProduit }}" target="_blank"><span class="fas fa-link"></span></a></td>
                                        <td class="text-left">{{ $produit->nomProduit }}</td>
                                        <td class="text-right">{{ $produit->montant }}</td>
                                        <td class="text-right">{{ $produit->quantite }}</td>
                                        <td class="text-right">{{ $produit->montant * $produit->quantite }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td></td>
                                    <td class="text-left">Commission</td>
                                    <td class="text-right">{{ $commande->commissionCommande }}</td>
                                    <td class="text-right">1</td>
                                    <td class="text-right">{{ $commande->commissionCommande }}</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td class="text-left">LIVRAISON A COTONOU</td>
                                    <td class="text-right">{{ $commande->commissionLivraison }}</td>
                                    <td class="text-right">1</td>
                                    <td class="text-right">{{ $commande->commissionLivraison }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="col-lg-8"></div>
                        <div class="col-lg-4">
                            <div class="row">
                                <table class="table table-borderless table-striped" width="100%">
                                    <tr>
                                        <td class="text-left h5" colspan="4" ><b>TOTAL HT :</b></td>
                                        <td class="text-right h5">{{ $total }} €</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left h5" colspan="4" ><b>TVA 0,00% :</b></td>
                                        <td class="text-right h5">0,00 €</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left h5" colspan="4" ><b>REMISE :</b></td>
                                        <td class="text-right h5"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-left h5" colspan="4" ><b>TOTAL</b></td>
                                        <td class="text-right h5"><b>{{ $total }} €</b></td>
                                    </tr>
                                </table>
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
