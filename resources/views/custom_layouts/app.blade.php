<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
          <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}">

    <title>@yield('title', 'Digital Shop Accounting System')</title>

    <link href="{{ asset('css/style.css') }}" rel="stylesheet" type="text/css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    <div class="app">
        @include('custom_layouts.headers')
        <div class="form-box">
            @yield('content')

          
        </div>
        @include('custom_layouts.footer')

    </div>


    {{-- @include('partials.footer') --}}

    <!--Back to top-->
    {{-- <a id="back-top" href="#" data-action="backtop" class="vd_back-top visible"> <i class="fa  fa-angle-up"> </i>
    </a> --}}

    <!-- Javascript -->
    {{-- <script type="text/javascript" src="{{ asset('js/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/breakpoints.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/theme.js') }}"></script> --}}


    <script>
        function toggleProfileMenu() {
      const menu = document.getElementById('profileMenu');
      menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    document.addEventListener('click', function (e) {
      const box = document.querySelector('.profile-box');
      if (!box.contains(e.target)) {
        document.getElementById('profileMenu').style.display = 'none';
      }
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script>
        toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right", 
        "timeOut": "3000" 
    };
    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @elseif(session('error'))
        toastr.error("{{ session('error') }}");
    @elseif(session('info'))
        toastr.info("{{ session('info') }}");
    @elseif(session('warning'))
        toastr.warning("{{ session('warning') }}");
    @endif
    </script>
</body>

</html>