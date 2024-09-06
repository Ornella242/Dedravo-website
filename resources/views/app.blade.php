<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" href="{{ asset('front/images/favicon.webp') }}">
        <title>Dedravo</title>
        <!-- Simple bar CSS -->
        <link rel="stylesheet" href="{{asset('css/simplebar.css')}}">
        <!-- Fonts CSS -->
        <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/fontawesome.min.css">
        <!-- Inclure Feather Icons depuis le CDN -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.css">
        <!-- Icons CSS -->
        <link rel="stylesheet" href="{{asset('css/feather.css')}}">
        <link rel="stylesheet" href="{{asset('css/select2.css')}}">
        <link rel="stylesheet" href="{{asset('css/dropzone.css')}}">
        <link rel="stylesheet" href="{{asset('css/uppy.min.css')}}">
        <link rel="stylesheet" href="{{asset('css/jquery.steps.css')}}">
        <link rel="stylesheet" href="{{asset('css/jquery.timepicker.css')}}">
        <link rel="stylesheet" href="{{asset('css/quill.snow.css')}}">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet" />
        <!-- Date Range Picker CSS -->
        <link rel="stylesheet" href="{{asset('css/daterangepicker.css')}}">
        <!-- App CSS -->
        <link rel="stylesheet" href="{{asset('css/app-light.css')}}" id="lightTheme">
        <link rel="stylesheet" href="{{asset('css/app-dark.css')}}" id="darkTheme" disabled>
        <link rel="stylesheet" href="{{asset('css/dataTables.bootstrap4.css')}}">
        <link rel="stylesheet" media="print" href="{{asset('css/print.css')}}">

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
                .tablediv {
                    overflow-x: auto;
                }
        </style>
    </head>
    <body id="verticalLight" class="vertical light">
        <div class="wrapper">
        <nav class="topnav navbar navbar-light">
            <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar showmenu">
                <i class="fas fa-bars navbar-toggler-icon"></i>
            </button>
            {{--  <form class="form-inline mr-auto searchform text-muted">
            <input class="form-control mr-sm-2 bg-transparent border-0 pl-4 text-muted" type="search" placeholder="Rechercher..." aria-label="Search">
            </form>  --}}
            <ul class="nav">
            <li class="nav-item">
                <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="light">
                    <i class="fas fa-sun" style="font-size: 16px;"></i>
                </a>
            </li>
            @if(Auth::user()->role->name == 'Client')
                <li class="nav-item">
                    <a class="nav-link text-muted my-2" href="./#" data-toggle="modal" data-target=".modal-shortcut">
                    <span class="fas fa-square fe-16" style="font-size:16px"></span>
                    </a>
                    <div class="modal fade modal-shortcut modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="defaultModalLabel">Raccourcis</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body px-5">
                                <div class="row align-items-center">
                                    <div class="col-6 text-center">
                                        <a href="{{url('/produits')}}" style="text-decoration: none">
                                            <div class="squircle card-yellow justify-content-center">
                                                <i class="fas fa-cube align-self-center icon-black" style="font-size:32px"></i>
                                            </div>
                                        </a>
                                        <p>Produits</p>
                                    </div>
                                    <div class="col-6 text-center">
                                        <a href="{{url('/commandes')}}" style="text-decoration: none">
                                            <div class="squircle card-black justify-content-center">
                                            <i class="fas fa-shopping-cart align-self-center icon-yellow" style="font-size:32px"></i>
                                            </div>
                                        <a href=""></a>
                                        <p>Commandes</p>
                                    </div>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-6 text-center">
                                        <a href="{{url('/utilisateurs')}}" style="text-decoration: none">
                                            <div class="squircle card-black justify-content-center">
                                            <i class="fas fa-users align-self-center icon-yellow" style="font-size:32px"></i>
                                            </div>
                                        </a>
                                        <p>Utilisateurs</p>
                                    </div>
                                    <div class="col-6 text-center">
                                        <a href="{{url('/clients')}}" style="text-decoration: none">
                                            <div class="squircle card-yellow justify-content-center">
                                            <i class="fas fa-user-check align-self-center icon-black" style="font-size:32px"></i>
                                            </div>
                                        </a>
                                        <p>Clients</p>
                                    </div>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-6 text-center">
                                        <a href="{{url('/factures')}}" style="text-decoration: none">
                                            <div class="squircle card-yellow justify-content-center">
                                            <i class="fas fa-file align-self-center icon-black" style="font-size:32px"></i>
                                            </div>
                                        </a>
                                        <p>Factures</p>
                                    </div>
                                    <div class="col-6 text-center">
                                        <a href="{{url('/taux')}}" style="text-decoration: none">
                                            <div class="squircle card-black justify-content-center">
                                            <i class="fas fa-money-bill align-self-center icon-yellow" style="font-size:32px"></i>
                                            </div>
                                        </a>
                                        <p>Paiements</p>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                </li>
            @endif


            <li class="nav-item dropdown">
                <a class="nav-link  text-muted pr-0" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="avatar avatar-lg bg-primary text-dark rounded-circle d-inline-flex align-items-center justify-content-center mt-1" style="width: 30px; height: 30px; font-size: 15px; font-weight: bold">
                    <span style="line-height: 1;">{{ strtoupper(substr(Auth::user()->prenom ?? "", 0, 1)) }}{{ strtoupper(substr(Auth::user()->nom, 0, 1)) }}</span>
                </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                <a class="dropdown-item" href="/profil">Profil</a>
                    <form class="dropdown-item" action="/logout" method="POST">
                    @method("delete")
                    @csrf
                    <button style="all: unset;" class="nav-link">Déconnexion</button>
                    </form>
                </div>
            </li>
            </ul>
        </nav>

        <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
            <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
            <i class="fas fa-x"><span class="sr-only"></span></i>
            </a>
            <nav class="vertnav navbar navbar-light">
            <!-- nav bar -->
            <div class=" fixed w-100 mb-4 d-flex ">
                <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="/">
                <img id="logoImage" src="{{asset('img/logo.svg')}}" style="height: 80px" alt="">
                </a>
            </div>

            @if(Auth::user()->role->name == 'Administrateur')
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/accueil-admin')}}">
                        <i class="fas fa-house icon-yellow"></i>
                        <span class="ml-3 item-text">Accueil</span>
                        </a>
                    </li>
                </ul>

                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Gestion</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                    <a class="nav-link" href="{{url('/produits')}}">
                        <i class="fas fa-cube icon-yellow"></i>
                        <span class="ml-3 item-text">Produits</span>
                    </a>
                    </li>
                    <li class="nav-item w-100">
                    <a class="nav-link" href="{{url('/commandes')}}">
                        <i class="fas fa-cart-shopping icon-yellow"></i>
                        <span class="ml-3 item-text">Commandes</span>
                    </a>
                    </li>
                    <li class="nav-item w-100">
                    <a class="nav-link" href="{{url('/expeditions')}}">
                        <i class="fas fa-paper-plane icon-yellow"></i>
                        <span class="ml-3 item-text">Expéditions</span>
                    </a>
                    </li>
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/blogs')}}">
                        <i class="fas fa-blog icon-yellow"></i>
                        <span class="ml-3 item-text">Blogs</span>
                        </a>
                    </li>

                </ul>

                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Utilisateurs</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">

                    <li class="nav-item dropdown">
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{url('/utilisateurs')}}">
                            <i class="fas fa-users icon-yellow"></i>
                            <span class="ml-3 item-text">Utilisateurs</span>
                            </a>
                        </li>

                    </li>
                    <li class="nav-item w-100">
                    <a class="nav-link" href="{{url('/clients')}}">
                        <i class="fas fa-user icon-yellow"></i>
                        <span class="ml-3 item-text">Clients</span>
                        {{--  <span class="badge badge-pill badge-primary">New</span>  --}}
                    </a>
                    </li>
                </ul>

                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Facturation et paiement</span>
                </p>

                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                    <a class="nav-link" href="{{url('/factures')}}">
                        <i class="fas fa-file icon-yellow"></i>
                        <span class="ml-3 item-text">Factures</span>
                    </a>
                    </li>
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/taux')}}">
                        <i class="fas fa-money-bill icon-yellow"></i>
                        <span class="ml-3 item-text">Taux de Paiement</span>
                        </a>
                    </li>
                </ul>

                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Paramètres</span>
                </p>
                <ul  class="navbar-nav flex-fill w-100 mb-2">
                    {{--  <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/permissions')}}">
                            <i class="fas fa-lock icon-yellow"></i>
                            <span class="ml-3 item-text">Permissions</span>
                        </a>
                    </li>  --}}
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/roles')}}">
                        <i class="fas fa-id-badge icon-yellow"></i>
                        <span class="ml-3 item-text">Roles</span>
                        </a>
                    </li>
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/faqAdmin')}}">
                        <i class="fas fa-question icon-yellow"></i>
                        <span class="ml-3 item-text">FAQ</span>
                        </a>
                    </li>
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/application')}}">
                        <i class="fas fa-app-store icon-yellow"></i>
                        <span class="ml-3 item-text">Applications</span>
                        </a>
                    </li>
                </ul>
            @elseif(Auth::user()->role->name == 'Client')
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/accueil')}}">
                        <i class="fas fa-house icon-yellow"></i>
                        <span class="ml-3 item-text">Accueil</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/commandesClient')}}">
                        <i class="fas fa-cart-shopping icon-yellow"></i>
                        <span class="ml-3 item-text">Commandes</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/ExpeditionsClient')}}">
                        <i class="fas fa-paper-plane icon-yellow"></i>
                        <span class="ml-3 item-text">Expéditions</span>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/facturesClient')}}">
                        <i class="fas fa-file icon-yellow"></i>
                        <span class="ml-3 item-text">Factures</span>
                        </a>
                    </li>
                </ul>
                {{--  <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/paiement')}}">
                        <i class="fas fa-money-bill" style="font-size:16px;"></i>
                        <span class="ml-3 item-text">Paiements</span>
                        </a>
                    </li>
                </ul>  --}}

                @else
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/accueil-membre')}}">
                        <i class="fas fa-house icon-yellow"></i>
                        <span class="ml-3 item-text">Accueil</span>
                        </a>
                    </li>
                </ul>

                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Gestion</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">

                @if(auth()->user()->hasPermission('lecture_des_produits'))
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/produits')}}">
                        <i class="fas fa-cube icon-yellow"></i>
                        <span class="ml-3 item-text">Produits</span>
                        </a>
                    </li>
                @endif
                @if(auth()->user()->hasPermission('lecture_des_commandes'))
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/commandes')}}">
                        <i class="fas fa-cart-shopping icon-yellow"></i>
                        <span class="ml-3 item-text">Commandes</span>
                        </a>
                    </li>
                @endif
                </ul>

                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Utilisateurs</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    @if(auth()->user()->hasPermission('lecture_des_utilisateurs'))
                        <li class="nav-item dropdown">
                            <li class="nav-item w-100">
                                <a class="nav-link" href="{{url('/utilisateurs')}}">
                                <i class="fas fa-users icon-yellow"></i>
                                <span class="ml-3 item-text">Utilisateurs</span>
                                </a>
                            </li>
                        </li>
                    @endif
                    @if(auth()->user()->hasPermission('lecture_des_clients'))
                        <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/clients')}}">
                            <i class="fas fa-user icon-yellow"></i>
                            <span class="ml-3 item-text">Clients</span>
                            {{--  <span class="badge badge-pill badge-primary">New</span>  --}}
                        </a>
                        </li>
                    @endif
                </ul>

                <p class="text-muted nav-heading mt-4 mb-1">
                    <span>Facturation et paiement</span>
                </p>

                <ul class="navbar-nav flex-fill w-100 mb-2">
                    @if(auth()->user()->hasPermission('lecture_des_factures'))
                        <li class="nav-item w-100">
                        <a class="nav-link" href="{{url('/factures')}}">
                            <i class="fas fa-file icon-yellow"></i>
                            <span class="ml-3 item-text">Factures</span>
                        </a>
                        </li>
                    @endif
                    @if(auth()->user()->hasPermission('lecture_des_taux'))
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{url('/taux')}}">
                            <i class="fas fa-money-bill icon-yellow"></i>
                            <span class="ml-3 item-text">Taux de Paiement</span>
                            </a>
                        </li>
                    @endif
                </ul>
                @endif
            </nav>
        </aside>

            @yield('content')
        </div> <!-- .wrapper -->
        <script src="{{asset('js/jquery.min.js')}}"></script>
        <script src="{{asset('js/popper.min.js')}}"></script>
        <script src="{{asset('js/moment.min.js')}}"></script>
        <script src="{{asset('js/bootstrap.min.js')}}"></script>
        <script src="{{asset('js/simplebar.min.js')}}"></script>
        <script src="{{asset('js/daterangepicker.js')}}"></script>
        <script src="{{asset('js/jquery.stickOnScroll.js')}}"></script>
        <script src="{{asset('js/tinycolor-min.js')}}"></script>
        <script src="{{asset('js/config.js')}}"></script>
        <script src="{{asset('js/d3.min.js')}}"></script>
        <script src="{{asset('js/topojson.min.js')}}"></script>
        <script src="{{asset('js/datamaps.all.min.js')}}"></script>
        <script src="{{asset('js/datamaps-zoomto.js')}}"></script>
        <script src="{{asset('js/datamaps.custom.js')}}"></script>
        <script src="{{asset('js/Chart.min.js')}}"></script>
        <script>
        /* defind global options */
        Chart.defaults.global.defaultFontFamily = base.defaultFontFamily;
        Chart.defaults.global.defaultFontColor = colors.mutedColor;
        </script>
        <script src="{{asset('js/gauge.min.js')}}"></script>
        <script src="{{asset('js/jquery.sparkline.min.js')}}"></script>
        <script src="{{asset('js/apexcharts.min.js')}}"></script>
        <script src="{{asset('js/apexcharts.custom.js')}}"></script>
        <script src="{{asset('js/jquery.mask.min.js')}}"></script>
        <script src="{{asset('js/select2.min.js')}}"></script>
        <script src="{{asset('js/jquery.steps.min.js')}}"></script>
        <script src="{{asset('js/jquery.validate.min.js')}}"></script>
        <script src="{{asset('js/jquery.timepicker.js')}}"></script>
        <script src="{{asset('js/dropzone.min.js')}}"></script>
        <script src="{{asset('js/uppy.min.js')}}"></script>
        <script src="{{asset('js/quill.min.js')}}"></script>
        {{--  toggle bar marche quand j'enlève  --}}

        <script src="{{asset('js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('js/dataTables.bootstrap4.min.js')}}"></script>
        <script>
        $('#dataTable-1').DataTable(
        {
            autoWidth: true,
            "lengthMenu": [
            [16, 32, 64, -1],
            [16, 32, 64, "All"]
            ]
        });

        $('.select2').select2(
        {
            theme: 'bootstrap4',
        });
        $('.select2-multi').select2(
        {
            multiple: true,
            theme: 'bootstrap4',
        });
        $('.drgpicker').daterangepicker(
        {
            singleDatePicker: true,
            timePicker: false,
            showDropdowns: true,
            locale:
            {
            format: 'MM/DD/YYYY'
            }
        });
        $('.time-input').timepicker(
        {
            'scrollDefault': 'now',
            'zindex': '9999' /* fix modal open */
        });
        /** date range picker */
        if ($('.datetimes').length)
        {
            $('.datetimes').daterangepicker(
            {
            timePicker: true,
            startDate: moment().startOf('hour'),
            endDate: moment().startOf('hour').add(32, 'hour'),
            locale:
            {
                format: 'M/DD hh:mm A'
            }
            });
        }
        var start = moment().subtract(29, 'days');
        var end = moment();

        function cb(start, end)
        {
            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }
        $('#reportrange').daterangepicker(
        {
            startDate: start,
            endDate: end,
            ranges:
            {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, cb);
        cb(start, end);
        $('.input-placeholder').mask("00/00/0000",
        {
            placeholder: "__/__/____"
        });
        $('.input-zip').mask('00000-000',
        {
            placeholder: "____-___"
        });
        $('.input-money').mask("#.##0,00",
        {
            reverse: true
        });
        $('.input-phoneus').mask('(000) 000-0000');
        $('.input-mixed').mask('AAA 000-S0S');
        $('.input-ip').mask('0ZZ.0ZZ.0ZZ.0ZZ',
        {
            translation:
            {
            'Z':
            {
                pattern: /[0-9]/,
                optional: true
            }
            },
            placeholder: "___.___.___.___"
        });
        // editor
        var editor = document.getElementById('editor');
        if (editor)
        {
            var toolbarOptions = [
            [
            {
                'font': []
            }],
            [
            {
                'header': [1, 2, 3, 4, 5, 6, false]
            }],
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote', 'code-block'],
            [
            {
                'header': 1
            },
            {
                'header': 2
            }],
            [
            {
                'list': 'ordered'
            },
            {
                'list': 'bullet'
            }],
            [
            {
                'script': 'sub'
            },
            {
                'script': 'super'
            }],
            [
            {
                'indent': '-1'
            },
            {
                'indent': '+1'
            }], // outdent/indent
            [
            {
                'direction': 'rtl'
            }], // text direction
            [
            {
                'color': []
            },
            {
                'background': []
            }], // dropdown with defaults from theme
            [
            {
                'align': []
            }],
            ['clean'] // remove formatting button
            ];
            var quill = new Quill(editor,
            {
            modules:
            {
                toolbar: toolbarOptions
            },
            theme: 'snow'
            });
        }
            // Example starter JavaScript for disabling form submissions if there are invalid fields
            (function()
            {
            'use strict';
            window.addEventListener('load', function()
            {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function(form)
                {
                form.addEventListener('submit', function(event)
                {
                    if (form.checkValidity() === false)
                    {
                    event.preventDefault();
                    event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
                });
            }, false);
            })();
        </script>
        <script>
            var uptarg = document.getElementById('drag-drop-area');
            if (uptarg)
            {
                var uppy = Uppy.Core().use(Uppy.Dashboard,
                {
                    inline: true,
                    target: uptarg,
                    proudlyDisplayPoweredByUppy: false,
                    theme: 'dark',
                    width: 770,
                    height: 210,
                    plugins: ['Webcam']
                }).use(Uppy.Tus,
                {
                    endpoint: 'https://master.tus.io/files/'
                });
                uppy.on('complete', (result) =>
                {
                    console.log('Upload complete! We’ve uploaded these files:', result.successful)
                });
            }
        </script>

        <script>
            $(document).ready(function() {
                $(".showmenu").click(function() {
                    if ($("#verticalLight").hasClass("collapsed")) {
                        $("#verticalLight").removeClass("collapsed");
                    } else {
                        $("#verticalLight").addClass("collapsed");
                    }
                });
            });
        </script>
        <script src="{{asset('js/apps.js')}}"></script>
    </body>
</html>
