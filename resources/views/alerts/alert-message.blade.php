@if (Session::has('success'))
    <div class="alert alert-success" role="alert">
        <span class="fas fa-check mr-2" style="font-size:16px;"></span>
        {{ Session::get('success') }}
    </div>
@endif

@if (Session::has('error'))

  <div class="alert alert-danger" role="alert">
    <span class="fas fa-circle-minus mr-2" style="font-size:16px;"></span>
    {{ Session::get('error') }}
  </div>

@endif

@if (Session::has('warning'))
    <div class="alert alert-warning " role="alert">
        <span class="fas fa-triangle-exclamation fe-16 mr-2" style="font-size:16px;"></span>
        {{ Session::get('warning') }}
    </div>
@endif
