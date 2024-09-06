
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Glass UI - Glassmorphism UI Kit">
    <meta name="author" content="kingstudio.ro">
    <!-- Favicon -->
    <link rel="icon" href="{{asset('front/images/favicon.webp')}}">
    <!-- Site Title -->
    <title>Dedravo</title>
    <!-- Bootstrap 5 Core CSS -->
    <link href="{{asset('front/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{asset('front/css/animate.min.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/aos.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/style.css')}}">
    <!-- Fonts -->
    <link rel="stylesheet" href="{{asset('front/css/fontawesome-all.min.css')}}" type="text/css">
</head>

<body>

    <div id="loader-wrapper">
        <div id="loader"></div>
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
    </div>

    <a href="{{('/')}}" class="top-logo"><img src="{{asset('front/images/logo.webp')}}" alt=""></a>

    <div class="pnf-container relative p-y-60 v-center bg-img" style="background-image: url(../front/images/blur-light.webp)">
        <div class="container p-y-70">
            <div class="m-x-auto" style="max-width: 500px;">
                <div class="card mb-15" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-body p-x-25">
                        <ul class="nav nav-tabs nav-pills form-tabs text-center p-x-50" role="tablist">
                            <li class="nav-item m-x-auto">
                                <a class="nav-link rounded-sm active p-x-40" data-bs-toggle="tab" role="tab" style="background-color: #F9DD00; color:black;"><i class="fas fa-user mr-5 va-middle"></i> <span class="va-middle">Réinitialisation</span></a>
                            </li>
                        </ul><!-- / nav tabs -->
                        <div class="tab-content">
                            <div class="tab-pane fade show active mt-20 p-15" id="tab-sign-in" role="tabpanel">

                                <form action="{{ route('reset.password.post') }}" method="POST" class="needs-validation" id="login-form3" novalidate>
                                    @csrf
                                     <div class="mt-1">
                                        @include('alerts.alert-message')
                                     </div>
                                     <input type="text" hidden name="token" value={{$token}}>
                                    <div class="form-group">
                                        <input type="email" class="form-control" name="email" placeholder="&#xf2bd; Email" style="font-family:'Font Awesome 5 Free', sans-serif !important; font-weight: 400" required>
                                    </div>
                                    @error("email")
                                            <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                    <div class="form-group mb-10">
                                        <input type="password" class="form-control" name="password" placeholder="&#xf11c; Password" style="font-family:'Font Awesome 5 Free', sans-serif !important; font-weight: 400" required>
                                    </div>
                                    @error("password")
                                            <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                    <div class="form-group mb-10">
                                        <input type="password" class="form-control" name="password_confirmation" placeholder="&#xf11c; Password" style="font-family:'Font Awesome 5 Free', sans-serif !important; font-weight: 400" required>
                                    </div>
                                    @error("password")
                                            <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                    <div class="row v-center mt-20">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary btn-block w-100"><i class="fas fa-sign-in-alt mr-5"></i>Réinitialiser</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- / full-height -->

    <!-- Core JavaScript -->
    <script src="{{asset('front/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('front/js/theme.js')}}"></script>
    <!-- / Core JavaScript -->

    <!-- aos -->
    <script src="{{asset('front/js/aos.js')}}"></script>
    <script>
        AOS.init({
          duration: 1200,
        })
    </script>
    <!-- / aos -->

</body>
</html>
