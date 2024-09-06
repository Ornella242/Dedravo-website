<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
    <title>Clients</title>
    <meta name="description" content="Clients">
    <style type="text/css">
        a:hover {
            text-decoration: underline !important;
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
            background-color: black;
            color: white;
        }


        th, td {
            padding: 10px;
            text-align: center;
            margin-right: 15px;
            margin-left: 15px;
        }
        th {
            background-color: #F9DD00;
            font-weight: bold;
        }

    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body>
    <!-- Contenu du document à convertir en PDF -->
    <div id="pdf-content" style="text-align: center">
        <div class="header">
            <table style="height:10px; background-color: black;">
            </table>
        </div>
        <table style="margin-top: 55px">
            <tr>
                <td>
                    <img src="data:image/webp;base64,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" height="100px" alt="" style="margin-left:-80px">
                </td>
                <td><h1 style="font-weight:bold;">Clients</h1></td>
                {{--  <td style="background-color:#F9DD00; height: 20px;" class="box-down">&nbsp;</td>  --}}
                </table>
            </tr>
        </table>
        <div style="margin-top:30px; margin-left: 30px; margin-right: 30px;">
            <center>
                <table width="92%">
                    <thead>
                      <tr>
                        <th>Noms</th>
                        <th>Prénoms</th>
                        <th>Emails</th>
                        <th>Téléphones</th>
                        <th>Adresses</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($clients as $client)
                          <tr>
                          <td>{{$client->nom}}</td>
                          <td>{{$client->prenom}}</td>
                          <td>{{$client->email}}</td>
                          <td>{{$client->numero}}</td>
                          <td>{{$client->adresse}}</td>
                          </tr>
                      @endforeach
                    </tbody>
                  </table>
            </center>
        </div>

        <!-- Footer -->
        <div style="position: absolute; bottom: 0px; width: 100%; text-align: center; background-color: #202020; color: white; padding: 22px;">
            <span>
                <a href="https://github.com/sanketbodke" target="_blank"><i class="fas fa-facebook"></i></a>
            </span>
            <span>
                <a href="https://github.com/sanketbodke" target="_blank"><i class="fas fa-instagram"></i></a>
            </span>
            <span>
                <a href="https://github.com/sanketbodke" target="_blank"><i class="fas fa-whatsapp"></i></a>
            </span>
            <span style="background-color:#F9DD00; display: inline-block; height: 15px; width: 223px; margin-left: 45%; margin-top:10px; margin-bottom:10px;"></span>
        </div>


    </div>

    <!-- Script pour générer le PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script>
    <script>
        // Fonction pour générer le PDF
        function generatePDF() {
            // Initialiser jspdf
            var doc = new jsPDF('p', 'pt', 'a4');

            // Obtenir le contenu HTML à convertir en PDF
            var pdfContent = document.getElementById('pdf-content');

            // Options pour le PDF
            var options = {
                background: '#fff' // Couleur de fond
            };

            // Convertir le contenu HTML en PDF
            doc.html(pdfContent, options, function () {
                // Appliquer les styles personnalisés après le rendu
                doc.setDrawColor(0); // Couleur de la bordure
                doc.setFillColor('#F9DD00'); // Couleur de remplissage
                doc.rect(40, 40, 10, pdfContent.clientHeight); // Dessiner un rectangle
                doc.save('clients.pdf'); // Télécharger le PDF
            });
        }

        // Appeler la fonction pour générer le PDF
        generatePDF();
    </script>
</body>

</html>
