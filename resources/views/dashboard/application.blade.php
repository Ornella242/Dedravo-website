@extends("app")

@section("content")

<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="container">
                <div class="card body-card d-flex align-items-center justify-content-center" style="height: 75vh">
                    <div class="row my-4 w-100">
                        <div class="col-md-6 d-flex justify-content-center">
                            <div class="card shadow text-dark border-success text-center mb-4">
                                <div class="card-body p-5">
                                    <div class="col-lg-12"><img src="{{ asset('img/android-icon.webp') }}" style="width: 50%" alt=""></div>
                                    <br>
                                    <a href="#" id="download-btn" class="btn btn-lg bg-success-light text-white">OBTENIR<i class="fe fe-arrow-right fe-16 ml-2"></i></a>
                                </div> <!-- .card-body -->
                            </div> <!-- .card -->
                        </div> <!-- .col-md-->
                        <div class="col-md-6 d-flex justify-content-center">
                            <div class="card shadow text-dark border-dark text-center mb-4">
                                <div class="card-body p-5">
                                    <div class="col-lg-12"><img src="{{ asset('img/apple-icon.webp') }}" style="width: 50%" alt=""></div>
                                    <br>
                                    <a href="#" class="btn btn-lg bg-dark-light text-white">OBTENIR<i class="fe fe-arrow-right fe-16 ml-2"></i></a>
                                </div> <!-- .card-body -->
                            </div> <!-- .card -->
                        </div> <!-- .col-md-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    document.getElementById('download-btn').addEventListener('click', function(event) {
        event.preventDefault();
        window.location.href = "{{ asset('vendor/Dedravo express.apk') }}";
    });
</script>


@endsection