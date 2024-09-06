@extends("app")

@section("content")
<head>
</head>
<style>
        @import url("https://fonts.googleapis.com/css2?family=Archivo+Narrow:wght@400;700&display=swap");

    :root {
        --yellow: #F9DD00;
        --dark-yellow: #bf9d28;
        --dark-gray: #a5a4ac;
    }
    * {
        margin: 0;
        padding: 0;
    }

    body, html {
        background-color: lighten(var(--yellow), 30%);
    }
    .ticket {
        display: block;
        margin: 20px auto;
        position: relative;
        width: 700px;
        height: 200px;
    }

    @media print {
        .hide-from-print {
            display: none !important;
        }

      }


    .ticket-left {
        position: absolute;
        width: 500px;
        height: 200px;
        background: var(--yellow);
        clip-path: polygon(97% 0, 100% 5%, 100% 95%, 97% 100%, 0 100%, 0 100%, 0 0);
    }

    .ticket-left.thin-border {
        width: 502px;
        top: -1px;
        left: -1px;
        height: 202px;
        background: var(--dark-yellow);
        background-image: linear-gradient(
            to bottom,
            var(--yellow) 36%,
            rgba(255, 255, 255, 0) 0%
        );
        background-position: right;
        background-size: 1px 10px;
        background-repeat: repeat-y;
        clip-path: polygon(97% 0, 100% 5%, 100% 95%, 97% 100%, 0 100%, 0 100%, 0 0);
    }

    .ticket-left.thick-border {
        width: 508px;
        top: -4px;
        left: -4px;
        height: 208px;
        background: var(--yellow);
        clip-path: polygon(97% 0, 100% 5%, 100% 95%, 97% 100%, 0 100%, 0 100%, 0 0);
    }

    .ticket-right {
        position: absolute;
        right: 0;
        width: 200px;
        height: 200px;
        margin-left: 8px;
        background: white;
        clip-path: polygon(
            0 5%,
            6% 0,
            100% 0,
            100% 0,
            100% 100%,
            0 100%,
            6% 100%,
            0% 95%,
            0 0
        );
    }

    .ticket-right.thin-border {
        width: 202px;
        top: -1px;
        right: -1px;
        height: 202px;
        background: var(--dark-gray);
        background-image: linear-gradient(
            to bottom,
            white 36%,
            rgba(255, 255, 255, 0) 0%
        );
        background-position: left;
        background-size: 1px 10px;
        background-repeat: repeat-y;
        clip-path: polygon(
            0 5%,
            6% 0,
            100% 0,
            100% 0,
            100% 100%,
            0 100%,
            6% 100%,
            0% 95%,
            0 0
        );
    }

    .ticket-right.thick-border {
        width: 205px;
        top: -4px;
        right: -4px;
        height: 208px;
        background: white;
        clip-path: polygon(
            0 5%,
            6% 0,
            100% 0,
            100% 0,
            100% 100%,
            0 100%,
            6% 100%,
            0% 95%,
            0 0
        );
    }
    .ticket-left-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-gap: 5px;
        height: 180px;
    }

    .ticket-left-grid__item {
        grid-row: 2 / 4;
        padding-left: 15px;
        padding-top: 10px;
    }

    .ticket-left-grid__item div  {
        background-color: white;
        margin-top: 45px;
        margin-right: -42px;
        transform: rotate(-90deg);
        width: 200px;
    }

    .ticket-left-grid__item div div i {
        font-size: 28px;
        margin-left: -3px;
        display: inline;
    }

    .ticket-right-grid {

        height: 180px;
    }

    .ticket-right-grid__item {
        width: 100%;
        padding: 30px 30px 30px 30px;
    }

    .ticket h1, .ticket h2 {
        margin: 0;
    }

    .ticket h1 {
        font-size: 30px;
    }

    .ticket .ticket-right h1 {
        font-size: 20px;
    }

    .ticket h2 {
        font-size: 10px;
        text-transform: uppercase;
    }

    .ticket span, .ticket .ticket-right span {
        display: block;
        font-size: 8px;
    }

    .ticket span {
        color: darken(var(--dark-yellow), 15%);
    }

    .ticket .ticket-right span {
        font-size: 5px;
        color: darken(var(--dark-gray), 25%);
    }

    .plane-route {
        width: 65px;
        position: absolute;
        background: transparent;
        border-top: dashed 1px var(--dark-yellow);
        padding: 35px 40px;
        border-radius: 50%;
        left: 70px;
        top: 26px;
    }

    .plane-route::before,
    .plane-route::after {
        content: "";
        display: block;
        width: 3px;
        height: 3px;
        position: absolute;
        border-radius: 50%;
        background: darken(var(--dark-yellow), 20%);
    }

    .plane-route::before {
        left: 0;
        top: 25px;
    }

    .plane-route::after {
        right: 0;
        top: 25px;
    }

    .plane-left, .plane-right {
        position: absolute;
        top: 90px;
        font-size: 23px;
        transform: rotate(-35deg);
    }

    .plane-left {
        left: 125px;
    }

    .plane-right {
        left: 75px;
    }

    .plane-background {
        position: absolute;
        left: 70px;
        width: 200px; /* Largeur réduite de l'image */
        height: 200px; /* Hauteur réduite de l'image */
        {{--  background-image: url('{{asset("img/logo.svg")}}');  --}}
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;
        color: darken(var(--yellow), 5%);
        z-index: -1;
    }


    .based-on {
        color: var(--dark-yellow);
        text-align: center;
        font-size: 10px;
    }
    .btn-outline-dev {
            color: #F9DD00;
            border-color: #F9DD00;
        }

</style>

<main role="main" class="main-content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12">
            <div class="hide-from-print ">
                <h2 class="mb-2 page-title">Aperçu</h2>
                <div class="col-lg-6 justify-content-start" style="">
                    <a href="javascript:history.back()" class="btn btn-outline-secondary mt-1"><i class="fas fa-chevron-left"></i> Retour</a>
                </div>
                <div class="d-flex justify-content-end">
                    <button class="print-button btn btn-outline-dev" onclick="exportToPDF()">Imprimer le ticket</button>
                </div>
            </div>

          <div class="ticket" id="ticket">
            <div class="ticket-left thick-border"></div>
            <div class="ticket-left thin-border"></div>

            <div class="ticket-left">
                {{--  <i class="fas fa-plane plane-left"></i>  --}}
                <i class="fas fa-plane plane-background"></i>
                <div class="ticket-left-grid">
                    <div class="ticket-left-grid__item">
                        <h5>Nom: {{$client->nom}}</h5>
                        <h5>Prénom: {{$client->prenom}}</h5>
                        <h5>Email: {{$client->email}}</h5>
                        <h5>Téléphone: {{$client->numero}}</h5>
                        <h5>Numéro Colis: {{isset($commande) ? $commande->numeroColis : $expedition->numeroColis }}</h5>
                    </div>

                    <div class="ticket-left-grid__item">
                        <div class="bar-code">
                            <img src="{{asset('img/logo.webp')}}" width="100%" alt="">
                        </div>
                    </div>
                </div>
            </div>

            <div class="ticket-right thick-border"></div>
            <div class="ticket-right thin-border"></div>

            <div class="ticket-right" style=" background-color: rgb(247, 247, 247);">

                <div class="ticket-right-grid">
                    <div class="ticket-right-grid__item">
                    @if(!empty($commande))
                        <img src="{{ url('/qrcode/' . $commande->qrCode) }}" width="100%" alt="..." class="avatar rounded-1">
                    @else
                        <img src="{{ url('/qrcode/' . $expedition->qrCode) }}" width="100%" alt="..." class="avatar rounded-1">
                    @endif
                    </div>
                </div>
            </div>

        </div>
        </div> <!-- .col-12 -->
      </div> <!-- .row -->
    </div> <!-- .container-fluid -->
  </main> <!-- main -->
  <!-- <script>
    function printTicket() {
        window.print();
    }
</script> -->


    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
      function exportToPDF() {
        const { jsPDF } = window.jspdf;
        const A4_WIDTH = 210; // largeur A4 en mm
        const A4_HEIGHT = 60; // hauteur A4 en mm

        html2canvas(document.getElementById('ticket'), {
          scale: 3, // Augmente la résolution
          useCORS: true // Utiliser les images CORS si nécessaire
        }).then(canvas => {
          const imgData = canvas.toDataURL('image/png');
          const pdf = new jsPDF({
            orientation: 'landscape', // Mode portrait (ou 'landscape' pour paysage)
            unit: 'mm',
            format: [A4_HEIGHT, A4_WIDTH] // Format A4
          });

          // Calculez la largeur et la hauteur de l'image à insérer dans le PDF
          const imgWidth = A4_WIDTH;
          const imgHeight = (canvas.height * A4_WIDTH) / canvas.width; // Hauteur proportionnelle à la largeur A4

          // Centrez l'image verticalement sur la page A4
          const yOffset = (A4_HEIGHT - imgHeight) / 2;

          pdf.addImage(imgData, 'PNG', 0, yOffset, imgWidth, imgHeight);
          pdf.save('ticket.pdf');
        }).catch(error => {
          console.error('Error exporting to PDF:', error);
        });
      }
    </script>

@endsection
