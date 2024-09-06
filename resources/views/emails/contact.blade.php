<!doctype html>
<html lang="en-US">
<head>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
    <title>Code de vérification</title>
    <meta name="description" content="Identifiant de connexion">
    <style type="text/css">
        a:hover {text-decoration: underline !important;}
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
      .box-right{
        height: 100%;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        background-color: #F9DD00;
        margin-top: 40px;
        width: 10px;
      }

      .box-down{
        height: 100%;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        background-color: #F9DD00;
        margin-bottom: 40px;
        width: 10px;
      }
    </style>
</head>

<body marginheight="0" topmargin="0" marginwidth="0" style="margin: 0px; background-color: #f2f3f8;" leftmargin="0">
    <!-- 100% body table -->
    <table cellspacing="0" border="0" cellpadding="0" width="100%" bgcolor="#f2f3f8"
        style="@import url(https://fonts.googleapis.com/css?family=Rubik:300,400,500,700|Open+Sans:300,400,600,700); font-family: 'Open Sans', sans-serif;">
        <tr>
            <td>
                <table style="background-color: #f2f3f8; max-width:670px; margin:0 auto;" width="100%" border="0"
                    align="center" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="height:80px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="height:20px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                            <table width="95%" border="0" align="center" cellpadding="0" cellspacing="0"
                                style="max-width:670px; background:#fff; border-radius:3px; text-align:center;-webkit-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);-moz-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);box-shadow:0 6px 18px 0 rgba(0,0,0,.06);">
                                <tr style="background-color:black">
                                    <td colspan="3">&nbsp;</td>
                                </tr>

                                <tr>
                                    <td><img src="{{asset('img/logo.png')}}" alt="Logo" style="width: 30%; height: auto; float: left; margin-left:-25px;"></td>
                                    <td></td>
                                  <td style="background-color:#F9DD00; height:100px;" class="box-right">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td style="padding:0 35px;">

                                        <h1 style="color:#1e1e2d; font-weight:500; margin:0;font-size:32px;font-family:'Rubik',sans-serif;">Contact
                                        </h1>

                                        <span
                                            style="display:inline-block; vertical-align:middle; margin:29px 0 26px; border-bottom:1px solid #cecece; width:100px;"></span>
                                        {{--  <p
                                            style="color:#455056; font-size:18px;line-height:20px; margin:0; font-weight: 500;">
                                            <strong
                                                style="display: block;font-size: 13px; margin: 0 0 4px; color:rgba(0,0,0,.64); font-weight:normal;">Nom: {{ $formData['nom'] }}</strong>
                                            <strong
                                            <strong
                                                  style="display: block;font-size: 13px; margin: 0 0 4px; color:rgba(0,0,0,.64); font-weight:normal;">Email: {{ $formData['email'] }}</strong>
                                            <strong
                                            <strong
                                                   style="display: block;font-size: 13px; margin: 0 0 4px; color:rgba(0,0,0,.64); font-weight:normal;">Sujet: {{ $formData['sujet'] }}</strong>
                                            <strong
                                            <strong
                                                style="display: block;font-size: 13px; margin: 0 0 4px; color:rgba(0,0,0,.64); font-weight:normal;">Message: {{ $formData['message'] }}</strong>
                                            <strong

                                        </p>  --}}

                                        <table border="0"
                                                    style="color: #444;
                                                    width: 600px;
                                                    margin: 0 auto;
                                                    font-family: Arial, Helvetica, sans-serif;
                                                    line-height: 1.4;"
                                            cellpadding="15" cellspacing="1"  width="600">

                                            <tr  style="background-color:#fff">
                                                <td width="30%"><strong>Nom</strong></td>
                                                <td style="text-align: left;">{{ $formData['nom'] }}</td>
                                            </tr>
                                            <tr  style="background-color:#fff">
                                                <td width="30%"><strong>Email</strong></td>
                                                <td style="text-align: left;">{{ $formData['email'] }}</td>
                                            </tr>
                                            <tr  style="background-color:#fff">
                                                <td width="30%"><strong>Sujet</strong></td>
                                                <td style="text-align: left;">{{ $formData['sujet'] }}</td>
                                            </tr>
                                            <tr  style="background-color:#fff">
                                                <td width="30%"><strong>Message</strong></td>
                                                <td style="text-align: left;">{{ $formData['message'] }}</td>
                                            </tr>
                                        </table>
                                <tr>
                                  <td style="background-color:#F9DD00; height:100px;" class="box-down">&nbsp;</td>
                                </tr>

                                <tr>
                                    <td style="height:50px; background-color:black" colspan="3">
                                        <span>
                                            <a href="https://web.facebook.com/dedravoexpress?_rdc=1&_rdr" target="blank"><img src="{{asset('img/images/facebook.webp')}}" alt="Logo" style="width:30px; height: auto; float: left; padding-left: 10px"></a>
                                          </span>
                                          <span>
                                            <a href="https://www.instagram.com/dedravoexpress229/" target="blank"><img src="{{asset('img/images/instagram.webp')}}" alt="Logo" style="width:30px; height: auto; float: left; padding-left: 10px"></a>
                                          </span>
                                          <span>
                                            <a href="https://wa.me/message/BYYDIPQDAFK6L1" target="blank"><img src="{{asset('img/images/whatsapp.webp')}}" alt="Logo" style="width:30px; height: auto; float: left; padding-left: 10px"></a>
                                          </span>
                                      <span style="background-color:#F9DD00; display: inline-block; height: 20%; width: 180px; margin-left: 50%"></span>
                                    <td style="background-color:#F9DD00;"></td>
                                  </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:20px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="height:80px;">&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <!--/100% body table-->
</body>
</html>
