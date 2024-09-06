<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from kingstudio.ro/demos/glass-ui/templates/login-register.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 14 Jun 2024 09:53:23 GMT -->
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{asset('front/css/animate.min.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/aos.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/style.css')}}">
    <!-- Fonts -->
    <link rel="stylesheet" href="{{asset('front/css/fontawesome-all.min.css')}}" type="text/css">
    <style>

    .form-control {
        display: block;
        height: 50px;
        margin-right: 0.5rem;
        text-align: center;
        font-size: 1.25rem;
        min-width: 0;
        &:last-child {
        margin-right: 0;
        }
    }
    }
    </style>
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
                                <a class="nav-link rounded-sm active p-x-40" data-bs-toggle="tab" role="tab" style="background-color: #F9DD00; color:black;"><i class="fas fa-check-circle" mr-5 va-middle"></i> <span class="va-middle">Vérification</span></a>
                            </li>
                        </ul><!-- / nav tabs -->
                        <div class="tab-content">
                            <div class="tab-pane fade show active mt-20 p-15" id="tab-sign-in" role="tabpanel">
                            <form method="POST" action="{{ route('verification.verify') }}">
                                  @csrf
                                    <div class="mt-1">
                                        @include('alerts.alert-message')
                                    </div>
                                <h4 class="text-center mb-4">Entrez votre code</h4>
                                <div class="d-flex mb-3">
                                    <input type="tel" name="digit1" maxlength="1" pattern="[0-9]" class="form-control mr-2">
                                    <input type="tel" name="digit2" maxlength="1" pattern="[0-9]" class="form-control">
                                    <input type="tel" name="digit3" maxlength="1" pattern="[0-9]" class="form-control">
                                    <input type="tel" name="digit4" maxlength="1" pattern="[0-9]" class="form-control">
                                    <input type="tel" name="digit5" maxlength="1" pattern="[0-9]" class="form-control">
                                    <input type="tel" name="digit6" maxlength="1" pattern="[0-9]" class="form-control">
                                </div>
                                <button type="submit" class="w-100 btn btn-primary">Vérifier</button>
                            </form>
                                {{--  <div class="mt-50 p-20 bg-white-glass rounded-sm raised-sm">
                                     <p class="mb-0">Pas de code? <a href="{{ route('verification.resend') }}">Renvoyer</a></p>
                                </div>  --}}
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
    <script>
        const form = document.querySelector('form')
        const inputs = document.querySelectorAll('input[type="tel"]');
        const KEYBOARDS = {
        backspace: 8,
        arrowLeft: 37,
        arrowRight: 39,
        }

        function handleInput(e) {
        const input = e.target
        const nextInput = input.nextElementSibling
        if (nextInput && input.value) {
            nextInput.focus()
            if (nextInput.value) {
            nextInput.select()
            }
        }
        }

        function handlePaste(e) {
        e.preventDefault()
        const paste = e.clipboardData.getData('text')
        inputs.forEach((input, i) => {
            input.value = paste[i] || ''
        })
        }

        function handleBackspace(e) {
        const input = e.target
        if (input.value) {
            input.value = ''
            return
        }

        input.previousElementSibling.focus()
        }

        function handleArrowLeft(e) {
        const previousInput = e.target.previousElementSibling
        if (!previousInput) return
        previousInput.focus()
        }

        function handleArrowRight(e) {
        const nextInput = e.target.nextElementSibling
        if (!nextInput) return
        nextInput.focus()
        }

        form.addEventListener('input', handleInput)
        inputs[0].addEventListener('paste', handlePaste)

        inputs.forEach(input => {
        input.addEventListener('focus', e => {
            setTimeout(() => {
            e.target.select()
            }, 0)
        })

        input.addEventListener('keydown', e => {
            switch(e.keyCode) {
            case KEYBOARDS.backspace:
                handleBackspace(e)
                break
            case KEYBOARDS.arrowLeft:
                handleArrowLeft(e)
                break
            case KEYBOARDS.arrowRight:
                handleArrowRight(e)
                break
            default:
            }
        })
        })
    </script>
    <!-- / aos -->

</body>
</html>
