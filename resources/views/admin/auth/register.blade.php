@extends('layouts.app');


@section('content')
 <div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h5 class="text-center">
                       Admin Register
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{route('admin.store')}}" method="POST">
                           @csrf
                    <div class="form-group mb-2">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" value="{{old('name')}}" name="name" class="form-control @error('name')is-invalid @enderror " id="name">
                        @error("name")
                       <span class="text-danger"> {{$message}}</span>
                        @enderror

                    </div>
                    <div class="form-group mb-2">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" value="{{old('email')}}" name="email" class="form-control  @error('email')is-invalid @enderror" id="name">
                         @error("email")
                       <span class="text-danger"> {{$message}}</span>
                        @enderror

                    </div>
                    <div class="form-group mb-2">
                        <label for="password" class="form-label ">password</label>
                        <input type="password" name="password" class="form-control  @error('password') is-invalid @enderror" id="name">
                         @error("password")
                       <span class="text-danger"> {{$message}}</span>
                        @enderror

                    </div>
                    <div class="form-group mb-2">
                        <label for="password_confirmation" class="form-label">password confirmation</label>
                        <input type="password" name="password_confirmation" class="form-control " id="name">


                    </div>
                    <div class="text-center">
                        <button class="btn btn-primary">Register</button>


                    </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection



