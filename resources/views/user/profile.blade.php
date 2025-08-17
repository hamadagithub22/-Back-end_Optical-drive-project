@extends('layouts.app')

@section('content')
    <div class="container mt-5 col-lg-8">
        <div class="row">
            <div class="col-md-6 px2 mb-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-center">
                            change name
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{route('profile.updateName', auth()->user())}}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="" class="form-label">name</label>
                                <input type="text" class="form-control" @error('name') is-invalid @enderror
                                    id="name" name="name" value="{{auth()->user()->name}}">
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="text-center">
                                <button class="btn btn-warning">

                                    update
                                </button>
                            </div>
                        </form>
                    </div>
                          @if (Session::has('name'))
                        <div class="card-footer">
                            <span class="text-success">
                                {{ Session::get('name') }}
                            </span>
                        </div>
                    @endif

                </div>
            </div>

            <div class="col-md-6 px2 mb-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-center">
                            change email
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{route('profile.updateEmail',  auth()->user())}}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="" class="form-label">email</label>
                                <input type="text" class="form-control" @error('email') is-invalid @enderror
                                    id="email" name="email" value="{{auth()->user()->email}}">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="text-center">
                                <button class="btn btn-warning">

                                    update
                                </button>
                            </div>
                        </form>
                    </div>
                          @if (Session::has('email'))
                        <div class="card-footer">
                            <span class="text-success">
                                {{ Session::get('email') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-12 px2 mb-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-center">
                            change password
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{route('profile.updatePassword',  auth()->user())}}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="old_password" class="form-label">old password</label>
                                <input type="password" class="form-control" @error('old_password') is-invalid @enderror
                                    id="old_password" name="old_password">
                                @error('old_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">new password</label>
                                <input type="password" class="form-control" @error('password') is-invalid @enderror
                                    id="password" name="password">
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">new password confirmation</label>
                                <input type="password" class="form-control"
                                    @error('password_confirmation') is-invalid @enderror name="password_confirmation">
                                @error('password_confirmation')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="text-center">
                                <button class="btn btn-warning">
                                    update
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
