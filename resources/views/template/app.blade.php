<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TIXID</title>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"rel="stylesheet"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"rel="stylesheet"/>
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css"rel="stylesheet"/>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <!-- Container wrapper -->
    <div class="container">
      <!-- Navbar brand -->
      <a class="navbar-brand me-2" href="https://mdbgo.com/">
        <img src="data:image/jpeg;base64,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" height="16" alt="MDB Logo"
          loading="lazy"
          style="margin-top: -1px;"
        />
      </a>

      <!-- Toggle button -->
      <button
        data-mdb-collapse-init
        class="navbar-toggler"
        type="button"
        data-mdb-target="#navbarButtonsExample"
        aria-controls="navbarButtonsExample"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <i class="fas fa-bars"></i>
      </button>

      <!-- Collapsible wrapper -->
      <div class="collapse navbar-collapse" id="navbarButtonsExample">
        <!-- Left links -->
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <!-- jika sudah login (check) dan role nya admin -->
           @if (Auth::check() && Auth::user()->role == 'admin')
          <li class="nav-item">
            <a class="nav-link" href="#">Dashboard</a>
          </li>
          <li class="nav-item dropdown">
        <a
          data-mdb-dropdown-init
          class="nav-link dropdown-toggle"
          href="#"
          id="navbarDropdownMenuLink"
          role="button"
          aria-expanded="false"
        >
          Data Master
        </a>
        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
          <li>
            <a class="dropdown-item" href="{{ route('admin.cinemas.index') }}">Data Bioskop</a>
          </li>
          <li>
            <a class="dropdown-item" href="{{ route ('admin.movies.index') }}">Data Film</a>
          </li>
          <li>
            <a class="dropdown-item" href="{{ route('admin.users.index') }}">Data Petugas</a>
          </li>
        </ul>
      </li>

          @elseif (Auth::check() && Auth::user()->role == 'staff')
          <li class="nav-item">
            <a class="nav-link" href="{{ route('staff.schedules.index') }}">Jadwal Tiket</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('staff.promos.index')}}">Promo</a>
          </li>
          @else
          <!-- jika bukan admin/belum login, muncul ini -->
           <li class="nav-item">
            <a class="nav-link" href="#">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{  route('cinemas.list') }}">Bioskop</a>
          </li>
          <li class="nav-item">
              <a class="nav-link" href="{{ route('tickets.index') }}">Tiket</a>
          </li>
          @endif
        </ul>
        <!-- Left links -->

        <div class="d-flex align-items-center">
          <!-- (Auth::check() :untuk mengecek sudah login/belum  -->
          @if (Auth::check())
            <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
            @else 
          <a href="{{ route('login') }}" class="btn btn-link px-3 me-2">
            Login
          </a>
           <a href="{{ route('signup') }}" class="btn btn-primary me-3">
            Sign up 
          </a>
          @endif
        </div>   
      </div>
      <!-- Collapsible wrapper -->
    </div>
    <!-- Container wrapper -->
  </nav>
  <!-- Navbar -->

  {{-- wadah konten dinamis --}}
  @yield('content')

  {{-- datatables CDN --}}
  <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js">
  </script>
<!-- bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
<!-- MDB -->
<!-- MDB -->
<script
  type="text/javascript"
  src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.2.0/mdb.umd.min.js"
></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- konten dinamis js -->
 @stack('script')
</body>
</html>