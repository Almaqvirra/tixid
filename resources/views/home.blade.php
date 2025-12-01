{{-- inport templates --}}
@extends('template.app')

{{-- ngisi yield --}}
@section('content')
  @if (Session::get('success'))
  <!-- auth::user() : mengambil data user yang login -->
   <div class="alert alert-success">{{Session::get('success') }} <b>Selamat datang, {{ Auth::user()-> name }}</b></div>
   <!-- auth::user()->name : kata name diambil dari model user - fillable  -->
    @endif
    @if (Session::get('logout'))
    <div class="alert alert-warning">{{Session::get('logout')}}</div>
    @endif
<div class="dropdown">
    <button
      class="btn btn-light w-100 text-start dropdown-toggle"
      type="button"
      id="dropdownMenuButton"
      data-mdb-dropdown-init
      data-mdb-ripple-init
      aria-expanded="false"
    >
      <i class="fa-solid fa-location-dot"></i> Bogor
    </button>
    <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
      <li><a class="dropdown-item" href="#">Jakarta Timur</a></li>
      <li><a class="dropdown-item" href="#">Jakarta Barat</a></li>
      <li><a class="dropdown-item" href="#">Depok</a></li>
    </ul>
  </div>

  {{-- slider --}}
  <!-- Carousel wrapper -->
<div id="carouselBasicExample" class="carousel slide carousel-fade" data-mdb-ride="carousel" data-mdb-carousel-init>
    <!-- Indicators -->
    <div class="carousel-indicators">
      <button
        type="button"
        data-mdb-target="#carouselBasicExample"
        data-mdb-slide-to="0"
        class="active"
        aria-current="true"
        aria-label="Slide 1"
      ></button>
      <button
        type="button"
        data-mdb-target="#carouselBasicExample"
        data-mdb-slide-to="1"
        aria-label="Slide 2"
      ></button>
      <button
        type="button"
        data-mdb-target="#carouselBasicExample"
        data-mdb-slide-to="2"
        aria-label="Slide 3"
      ></button>
    </div>

    <!-- Inner -->
    <div class="carousel-inner">
      <!-- Single item -->
      <div class="carousel-item active">
        <img style="height: 400px" src="https://pbs.twimg.com/media/Fu23rEJacAA0kD4?format=jpg&name=4096x4096" class="d-block w-100" alt="Sunset Over the City"/>
        <div class="carousel-caption d-none d-md-block">
          <h5>First slide label</h5>
          <p>Nulla vitae elit libero, a pharetra augue mollis interdum.</p>
        </div>
      </div>

      <!-- Single item -->
      <div class="carousel-item">
        <img style="height: 400px" src="https://kneelbeforeblog.s3.eu-west-1.amazonaws.com/wp-content/uploads/2021/12/16012701/Spidey-banner-Cropped.jpg" class="d-block w-100" alt="Canyon at Nigh"/>
        <div class="carousel-caption d-none d-md-block">
          <h5>Second slide label</h5>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        </div>
      </div>

      <!-- Single item -->
      <div class="carousel-item">
        <img style="height: 400px" src="https://travelmaker.id/wp-content/uploads/2023/02/IDN_Mechamato_Movie_Web_Banner_1280px-x-720px-Landscape.png" class="d-block w-100" alt="Canyon at Nigh"/>
        <div class="carousel-caption d-none d-md-block">
          <h5>Third slide label</h5>
          <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur.</p>
        </div>
      </div>
    </div>
    <!-- Inner -->

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <!-- Carousel wrapper -->

  <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center">
            {{-- konten kiri --}}
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-clapperboard"></i>
                <h5 class="ms-2 mt-2">Sedang Tayang</h5>
            </div>
            <div>
              <a href="{{ route('home.movies.all') }}" class="btn btn-warning rounded-pill">Semua</a>
            </div>
        </div>
    </div>

    <div class="container d-flex gap-2">
        <button class="btn btn-outline-primary rounded-pill">Semua Film</button>
        <button class="btn btn-outline-secondary rounded-pill">XXI</button>
        <button class="btn btn-outline-secondary rounded-pill">Cinepolis</button>
        <button class="btn btn-outline-secondary rounded-pill">Imax</button>
</div>

<div class="container d-flex gap-2 mt-4 justify-content-center">
  @foreach ($movies as $key => $item)
    <div class="card" style="width: 18rem;">
       <img src="{{ asset('storage/' . $item['poster']) }}" class="card-img-top" alt="Sunset Over the Sea"
                    style="height: 350px; object-fit: cover" />
        <div class="card-body bg-primary text-warning" style="padding: 0 !important; text-align: center">
            <p class="card-text" style="padding: 0 !important; text-align: center; font-weight: bold"><a href="{{ route('schedules.detail', $item['id'] )}}" class= "text-warning">BELI TIKET</a>
          </p>
        </div>
    </div>
  @endforeach
</div>

<footer class="bg-body-tertiary text-center text-lg-start mt-5">
  <!-- Copyright -->
  <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
    © 2025 Copyright:
    <a class="text-body" href="https://mdbootstrap.com/">TIXID.com</a>
  </div>
  <!-- Copyright -->
</footer>
@endsection