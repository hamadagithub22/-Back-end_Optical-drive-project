<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>optical drive</title>
    {{-- <link rel="stylesheet" href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}"> --}}
    {{-- <link rel="stylesheet" href="{{asset('assets/css/bootstrap.css')}}"> --}}
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="padding-bottom: 100px">
<nav class="navbar navbar-expand-sm navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="{{route('home')}}">optical Drive</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSmall" aria-controls="navbarSmall" aria-expanded="false" aria-label="تبديل القائمة">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSmall">
      <ul class="navbar-nav ms-auto mb-2 mb-sm-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{route('home')}}">home</a>
        </li>



         @auth('web')
                 <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           drives
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('drive.index')}}">list</a></li>
            <li><a class="dropdown-item" href="{{route('drive.create')}}">create</a></li>

          </ul>
        </li>

              <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{auth()->user()->name}}
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('profile.show')}}">profile</a></li>
            <li><a class="dropdown-item" href="{{route('drive.personalFiles')}}">Personal Files</a></li>

            <li><form class="dropdown-item" action="{{route('user.logout')}}" method="POST">
                @csrf
                <button class="btn text-danger">logout</button>
            </form></li>

          </ul>
        </li>
         @endauth
         @auth('admin')


              <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{auth('admin')->user()->name}}
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('profile.show')}}">profile</a></li>
            <li><a class="dropdown-item" href="{{route('drive.personalFiles')}}">Personal Files</a></li>

            <li><form class="dropdown-item" action="{{route('admin.logout')}}" method="POST">
                @csrf
                <button class="btn text-danger">logout</button>
            </form></li>

          </ul>
        </li>
         @endauth

       @guest
            <li class="nav-item">
          <a class="nav-link" href="{{route('user.loginPage')}}">login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{route('user.registerPage')}}">register</a>
        </li>
       @endguest


      </ul>

    </div>
  </div>
</nav>



@yield('content')




    {{-- <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script> --}}
    {{-- <script  src="asset('assets/js/bootstrap.js')"></script> --}}
    <!-- Bootstrap JS (Bundle includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
