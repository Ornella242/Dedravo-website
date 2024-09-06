@extends("app")

@section("content")
<head>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
</head>
<main role="main" class="main-content">
    <div class="mt-1">
        @include('alerts.alert-message')
    </div>


    @if($type == "commande")
        <div class="container-fluid">
            <div class="container col-md-10">
                <div class="row justify-content-center">
                    <div class="mt-1">
                        @include('alerts.alert-message')
                    </div>
                    <div class="col-lg-6 justify-content-start" style="">
                        <a href="javascript:history.back()" class="btn btn-outline-secondary mt-1"><i class="fas fa-chevron-left"></i> Retour</a>
                    </div>

                    <div class="col-lg-6 d-flex justify-content-end float-end" style="">
                        <form method="GET" action="{{ route('download-facture-commande', ['id' => $facture->id]) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary mb-4 mr-3">Télécharger la facture</button>
                        </form>
                        <form method="GET" action="{{ route('download-pdf', ['id' => $facture->id]) }}">
                            @csrf
                            @if(Auth::user()->role->name == 'Administrateur')
                                <button type="submit" class="btn btn-outline-success mb-4">Envoyer au client</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-10" style="background-color: rgb(255, 255, 255)">
                    <style type="text/css">
                        a:hover {
                            text-decoration: none !important;
                        }
                        #pdf-content > * {
                            width: 100%;
                            text-align: center;
                        }
                        footer {
                            padding: 16px;
                        }
                        @page {
                            margin: 0px;
                        }
                        .header, .footer {
                            position: absolute;
                            width: 100%;
                            text-align: center;
                        }
                        .header {
                            top: 0;
                            left: -0.20px;
                            right:auto;
                            background-color: black;
                            color: white;
                        }

                        th, td {
                            padding: 10px;
                            text-align: center;
                            margin-right: 15px;
                            margin-left: 15px;
                        }

                            @media only screen and (max-width: 600px) {
                                /* Styles à appliquer lorsque la largeur de l'écran est inférieure ou égale à 600px */
                                table {
                                    width: 90%;
                                    margin: 0 auto;
                                }

                                h1 {
                                    font-size: 30px; /* Réduire la taille du titre FACTURE pour les mobiles */
                                }

                                /* Exemples d'autres ajustements possibles */
                                td {
                                    padding: 5px; /* Ajouter un peu d'espacement autour des cellules */
                                }

                                td > img {
                                    height: 80px; /* Réduire la taille du logo */
                                    margin-left: -40px; /* Ajuster la marge gauche du logo */
                                    margin-bottom: 8px;
                                }

                                div > span {
                                    font-size: 8px; /* Réduire la taille du texte des réseaux sociaux */
                                }
                            }
                    </style>
                <body>
                    <!-- Contenu du document à convertir en PDF -->
                    <div id="pdf-content" style="text-align: center">
                        <div class="header">
                            <table style="height:10px; background-color: black;">
                            </table>
                        </div>

                        <table style="width: 2px; height:8%; position: absolute;right:-1px; top:68px">
                            <tr>
                                <td style="background-color:#F9DD00; height: 5%; " class="box-down">&nbsp;</td>
                            </tr>
                        </table>

                        <table style="margin-top: 50px">
                            <tr>
                                <td>
                                    <img src="{{asset('img/logo.svg')}}" height="120px" style="margin-left:-70px; font-family: sans-serif" alt="">
                                    <div style="margin-top:-30px">
                                        <span style="margin-right: 5px; font-size: 10px;">
                                            <img src="{{asset('img/facebook.png')}}" style="height: 15px;" alt="facebook">
                                            DEDRAVOEXPRESS
                                        </span>
                                        <span style="margin-right: 5px; font-size: 10px;">
                                            <img src="{{asset('img/instagram.png')}}" style="height: 15px;" alt="instagram">
                                            DEDRAVOEXPRESS229
                                        </span><br>
                                        <span style="margin-right: 5px; font-size: 10px;">
                                            <img src="{{asset('img/whatsapp.png')}}" style="height: 15px;" alt="whatsapp">
                                            +33 7 52 87 19 12
                                        </span>

                                    </div>
                                </td>
                                <td><h1 style="font-weight:900; font-size:50px; color:black; margin-top:10px">FACTURE</h1></td>
                                </table>
                            </tr>
                        </table>
                        <div style="margin-top:30px"></div>
                        <div style="width: 100%">
                            <table class="table" style="width:90%; margin: 0 auto;">
                                <thead>
                                    <tr>
                                        <th scope="col" style="border-top: none; text-align: left; color: black; font-weight:bolder ;font-size:20px">DATE : {{ formatDate($commande->dateCommande) }}</th>
                                        <th scope="col" style="border-top: none; text-align: right; color: black; font-weight:bolder ;font-size:20px">FACTURE N° {{$facture->numero}} </th>
                                    </tr>
                                </thead>
                                <tbody class="" style="color: #000000;">
                                    <tr>
                                        <td scope="row" style="text-align: left;  color: black; font-weight:bolder ;font-size:18px">Emetteur :
                                        </td>
                                        <td style="text-align: right;  color: black; font-weight:bolder ;font-size:18px;">Destinataire :</td>
                                    </tr>
                                <th style="border-top: none; text-align: left;  color: black; font-weight:bolder ;font-size:15px;">
                                        DEDRAVO SHOPPING AND EXPRESS SHIPPING <br>
                                        N° RCCM RB/COT/20 A 64475 <br>
                                        N° IFU : 0202012096283 <br>
                                        +229 50 02 57 27 / +33 7 55 798 794 <br>
                                        dedravoexpress@gmail.com <br>
                                </th>
                                @if($typeUser == "particulier")
                                <th style="border-top: none; text-align: right; width:50%;  color: black; font-weight:bolder ;font-size:15px;">
                                        {{$user->nom .' '. $user->prenom}} <br>
                                        {{$user->adresse}} <br>
                                        {{$user->numero}} <br>
                                        {{$user->email}} <br>
                                </th>
                                @elseif ($typeUser == "entreprise")
                                    <th style="border-top: none; text-align: right; width:50%;  color: black; font-weight:bolder ;font-size:15px;">
                                        {{$user->nom}} <br>
                                        {{$user->ifu}} <br>
                                        {{$user->adresse}} <br>
                                        {{$user->numero}} <br>
                                        {{$user->email}} <br>
                                    </th>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <div style="width: 100%; margin-top: 50px;">
                            <table class="table" style=" width:90%; margin: 0 auto;">
                                <thead>
                                <tr>
                                    <th style="border-top: none; width:40%; color: black; font-weight:bolder ;font-size:15px;"  scope="col">Description</th>
                                    <th style="border-top: none; color: black; font-weight:bolder ;font-size:15px;" scope="col">Prix Unitaire</th>
                                    <th style="border-top: none; color: black; font-weight:bolder ;font-size:15px;" scope="col">Quantité</th>
                                    <th style="border-top: none; color: black; font-weight:bolder ;font-size:15px;" scope="col">Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($facture->produit as $produit)
                                        <tr>
                                        <th scope="row" style="text-align: left;" >{{$produit->nomProduit}}</th>
                                        <td>{{$produit->montant}}</td>
                                        <td>{{$produit->quantite}}</td>
                                        <td>{{$produit->montant * $produit->quantite}}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <th style="text-align: left;">Commission</th>
                                        <td>{{$commissionCommande}}</td>
                                        <td>-</td>
                                        <td>{{$commissionCommande}}</td>

                                    </tr>
                                    <tr>
                                        <th style="text-align: left;">LIVRAISON A COTONOU</th>
                                        <td>{{$commissionLivraison}}</td>
                                        <td>-</td>
                                        <td>{{$commissionLivraison}}</td>

                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div style="width: 100%; margin-top: 50px;">
                            <table class="table" style="width:90%; margin: 0 auto; border-collapse: collapse;">
                                <thead>
                                    <tr>
                                        <th style="border: none; width:50%; color: black; font-weight: bold; font-size: 20px;" scope="col">REGLEMENT : {{ $facture->type_reglement}}</th>
                                        <th style="border: none; color: black;text-align: right; font-weight: bold; font-size: 20px;" scope="col">TOTAL HT: </th>
                                        <th style="border: none; color: black; text-align: right; font-weight: bold; font-size: 15px;" scope="col">
                                            {{ $commande->montantCommande + $commande->commissionLivraison +$commande->commissionCommande  ?? 'N/A' }} €
                                        </th>
                                    </tr>
                                </thead>
                                <tr>
                                    <th style="border: none;"></th>
                                    <th style="border: none; color: black;text-align: right; font-weight: bold; font-size: 20px;" scope="col">TVA 0,00% : </th>
                                    <th style="border: none; color: black; text-align: right; font-weight: bold; font-size: 15px;" scope="col">
                                    0,00 €
                                    </th>
                                </tr>
                                <tr>
                                    <th style="border: none;"></th>
                                    <th style="border: none; color: black;text-align: right; font-weight: bold; font-size: 20px;" scope="col">REMISE : </th>
                                    <th style="border: none; color: black; text-align: right; font-weight: bold; font-size: 15px;" scope="col">
                                        -
                                    </th>
                                </tr>
                                <tr>
                                    <th style="border: none;"></th>
                                    <th style="border: none; color: black;text-align: right; font-weight: bold; font-size: 20px;" scope="col">TOTAL TTC : </th>
                                    <th style="border: none; color: black; text-align: right; font-weight: bold; font-size: 15px;" scope="col">
                                        {{ $commande->montantCommande + $commande->commissionLivraison +$commande->commissionCommande ?? 'N/A' }} €
                                    </th>
                                </tr>
                            </table>
                        </div>

                        <br><br><br><br><br>

                        <div style="margin-top:30px; margin-left: 30px; margin-right: 30px;">
                            <center>

                            </center>
                        </div>
                        <table style="width: 0; height:25%; position: absolute; bottom: 12%; left:-1px;">
                            <tr>
                                <td style="background-color:#F9DD00; height: 7%; " class="box-down">&nbsp;</td>
                            </tr>
                        </table>

                        <!-- Footer -->
                        <div style="position: absolute; bottom: 0px; width: 100%; text-align: center; background-color: #202020; color: white; padding: 22px;left: -0.20px;
                            right:auto;">
                            <span style="background-color:#F9DD00; display: inline-block; height: 15px; width: 223px; margin-left: 45%; margin-top:10px; margin-bottom:10px;"></span>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    @elseif($type == "expedition")

        <div class="container-fluid">
            <div class="container col-md-10">
                <div class="row justify-content-center">
                    <div class="mt-1">
                        @include('alerts.alert-message')
                    </div>
                    <div class="col-lg-6 justify-content-start" style="">
                        <a href="javascript:history.back()" class="btn btn-outline-secondary mt-1"><i class="fas fa-chevron-left"></i> Retour</a>
                    </div>

                    <div class="col-lg-6 d-flex justify-content-end float-end" style="">
                        <form method="GET" action="{{ route('download-facture-expedition', ['id' => $facture->id]) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary mb-4 mr-3">Télécharger la facture</button>
                        </form>
                        <form method="GET" action="{{ route('download-pdf', ['id' => $facture->id]) }}">
                            @csrf
                            @if(Auth::user()->role->name == 'Administrateur')
                            <button type="submit" class="btn btn-outline-success mb-4">Envoyer au client</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-10" style="background-color: rgb(255, 255, 255)">
                    <style type="text/css">
                        a:hover {
                            text-decoration: none !important;
                        }
                        #pdf-content > * {
                            width: 100%;
                            text-align: center;
                        }
                        footer {
                            padding: 16px;
                        }
                        @page {
                            margin: 0px;
                        }
                        .header, .footer {
                            position: absolute;
                            width: 100%;
                            text-align: center;
                        }
                        .header {
                            top: 0;
                            left: -0.20px;
                            right:auto;
                            background-color: black;
                            color: white;
                        }

                        th, td {
                            padding: 10px;
                            text-align: center;
                            margin-right: 15px;
                            margin-left: 15px;
                        }

                            @media only screen and (max-width: 600px) {
                                /* Styles à appliquer lorsque la largeur de l'écran est inférieure ou égale à 600px */
                                table {
                                    width: 90%;
                                    margin: 0 auto;
                                }

                                h1 {
                                    font-size: 30px; /* Réduire la taille du titre FACTURE pour les mobiles */
                                }

                                /* Exemples d'autres ajustements possibles */
                                td {
                                    padding: 5px; /* Ajouter un peu d'espacement autour des cellules */
                                }

                                td > img {
                                    height: 80px; /* Réduire la taille du logo */
                                    margin-left: -40px; /* Ajuster la marge gauche du logo */
                                    margin-bottom: 8px;
                                }

                                div > span {
                                    font-size: 8px; /* Réduire la taille du texte des réseaux sociaux */
                                }
                            }
                    </style>
                <body>
                    <!-- Contenu du document à convertir en PDF -->
                    <div id="pdf-content" style="text-align: center">
                        <div class="header">
                            <table style="height:10px; background-color: black;">
                            </table>
                        </div>

                        <table style="width: 2px; height:8%; position: absolute;right:-1px; top:68px">
                            <tr>
                                <td style="background-color:#F9DD00; height: 5%; " class="box-down">&nbsp;</td>
                            </tr>
                        </table>

                        <table style="margin-top: 50px">
                            <tr>
                                <td>
                                    <img src="{{asset('img/logo.svg')}}" height="120px" style="margin-left:-70px; font-family: sans-serif" alt="">
                                    <div style="margin-top:-30px">
                                        <span style="margin-right: 5px; font-size: 10px;">
                                            <img src="{{asset('img/facebook.png')}}" style="height: 15px;" alt="facebook">
                                            DEDRAVOEXPRESS
                                        </span>
                                        <span style="margin-right: 5px; font-size: 10px;">
                                            <img src="{{asset('img/instagram.png')}}" style="height: 15px;" alt="instagram">
                                            DEDRAVOEXPRESS229
                                        </span><br>
                                        <span style="margin-right: 5px; font-size: 10px;">
                                            <img src="{{asset('img/whatsapp.png')}}" style="height: 15px;" alt="whatsapp">
                                            +33 7 52 87 19 12
                                        </span>

                                    </div>
                                </td>
                                <td><h1 style="font-weight:900; font-size:50px; color:black; margin-top:10px">FACTURE</h1></td>
                                </table>
                            </tr>
                        </table>
                        <div style="margin-top:30px"></div>
                        <div style="width: 100%">
                            <table class="table" style="width:90%; margin: 0 auto;">
                                <thead>
                                    <tr>
                                        <th scope="col" style="border-top: none; text-align: left; color: black; font-weight:bolder ;font-size:20px">DATE : {{ formatDate($expedition->dateDepot) }}</th>
                                        <th scope="col" style="border-top: none; text-align: right; color: black; font-weight:bolder ;font-size:20px">FACTURE N° {{$facture->numero}} </th>
                                    </tr>
                                </thead>
                                <tbody class="" style="color: #000000;">
                                    <tr>
                                        <td scope="row" style="text-align: left;  color: black; font-weight:bolder ;font-size:18px">Emetteur :
                                        </td>
                                        <td style="text-align: right;  color: black; font-weight:bolder ;font-size:18px;">Destinataire :</td>
                                    </tr>
                                <th style="border-top: none; text-align: left;  color: black; font-weight:bolder ;font-size:15px;">
                                        DEDRAVO SHOPPING AND EXPRESS SHIPPING <br>
                                        N° RCCM RB/COT/20 A 64475 <br>
                                        N° IFU : 0202012096283 <br>
                                        +229 50 02 57 27 / +33 7 55 798 794 <br>
                                        dedravoexpress@gmail.com <br>
                                </th>
                                @if($typeUser == "particulier")
                                <th style="border-top: none; text-align: right; width:50%;  color: black; font-weight:bolder ;font-size:15px;">
                                        {{$user->nom .' '. $user->prenom}} <br>
                                        {{$user->adresse}} <br>
                                        {{$user->numero}} <br>
                                        {{$user->email}} <br>
                                </th>
                                @elseif ($typeUser == "entreprise")
                                    <th style="border-top: none; text-align: right; width:50%;  color: black; font-weight:bolder ;font-size:15px;">
                                        {{$user->nom}} <br>
                                        {{$user->ifu}} <br>
                                        {{$user->adresse}} <br>
                                        {{$user->numero}} <br>
                                        {{$user->email}} <br>
                                    </th>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <div style="width: 100%; margin-top: 50px;">
                            <table class="table" style=" width:90%; margin: 0 auto;">
                                <thead>
                                <tr>
                                    <th style="border-top: none; width:40%; color: black; font-weight:bolder ;font-size:15px;"  scope="col">Description</th>
                                    <th style="border-top: none; color: black; font-weight:bolder ;font-size:15px;" scope="col">Prix Unitaire</th>
                                    <th style="border-top: none; color: black; font-weight:bolder ;font-size:15px;" scope="col">Quantité</th>
                                    <th style="border-top: none; color: black; font-weight:bolder ;font-size:15px;" scope="col">Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th style="text-align: left;">Expédition {{ $expedition->depart }} - {{ $expedition->destination }}</th>
                                        <td>{{ $montantExpedition }}</td>
                                        <td>-</td>
                                        <td>{{ $montantExpedition }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div style="width: 100%; margin-top: 50px;">
                            <table class="table" style="width:90%; margin: 0 auto; border-collapse: collapse;">
                                <thead>
                                    <tr>
                                        <th style="border: none; width:50%; color: black; font-weight: bold; font-size: 20px;" scope="col">REGLEMENT : {{ $facture->type_reglement}}</th>
                                        <th style="border: none; color: black;text-align: right; font-weight: bold; font-size: 20px;" scope="col">TOTAL HT : </th>
                                        <th style="border: none; color: black; text-align: right; font-weight: bold; font-size: 15px;" scope="col">
                                            {{ $montantExpedition ?? 'N/A' }} {{ $expedition->depart == "BENIN" ? "FCFA" : "€" }}
                                        </th>
                                    </tr>
                                </thead>
                                <tr>
                                    <th style="border: none;"></th>
                                    <th style="border: none; color: black;text-align: right; font-weight: bold; font-size: 20px;" scope="col">TVA 0,00% : </th>
                                    <th style="border: none; color: black; text-align: right; font-weight: bold; font-size: 15px;" scope="col">
                                    0,00 {{ $expedition->depart == "BENIN" ? "FCFA" : "€" }}
                                    </th>
                                </tr>
                                <tr>
                                    <th style="border: none;"></th>
                                    <th style="border: none; color: black;text-align: right; font-weight: bold; font-size: 20px;" scope="col">REMISE : </th>
                                    <th style="border: none; color: black; text-align: right; font-weight: bold; font-size: 15px;" scope="col">
                                        -
                                    </th>
                                </tr>
                                <tr>
                                    <th style="border: none;"></th>
                                    <th style="border: none; color: black;text-align: right; font-weight: bold; font-size: 20px;" scope="col">TOTAL TTC : </th>
                                    <th style="border: none; color: black; text-align: right; font-weight: bold; font-size: 15px;" scope="col">
                                        {{ $montantExpedition ?? 'N/A' }} {{ $expedition->depart == "BENIN" ? "FCFA" : "€" }}
                                    </th>
                                </tr>
                            </table>
                        </div>

                        <br><br><br><br><br>

                        <div style="margin-top:30px; margin-left: 30px; margin-right: 30px;">
                            <center>

                            </center>
                        </div>
                        <table style="width: 0; height:25%; position: absolute; bottom: 12%; left:-1px;">
                            <tr>
                                <td style="background-color:#F9DD00; height: 7%; " class="box-down">&nbsp;</td>
                            </tr>
                        </table>

                        <!-- Footer -->
                        <div style="position: absolute; bottom: 0px; width: 100%; text-align: center; background-color: #202020; color: white; padding: 22px;left: -0.20px;
                            right:auto;">
                            <span style="background-color:#F9DD00; display: inline-block; height: 15px; width: 223px; margin-left: 45%; margin-top:10px; margin-bottom:10px;"></span>
                        </div>

                    </div>

                    <!-- Script pour générer le PDF -->
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script>

</main>

@endsection
