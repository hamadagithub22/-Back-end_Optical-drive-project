@extends('layouts.app');


@section('content')
 <div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
              @if (Session::has('fail'))
            <div class="alert alert-danger">{{Session::get('fail')}}</div>

            @endif
            <div class="card">
                <div class="card-header">
                    <h5 class="text-center">
                        wellcome home
                    </h5>
                </div>
                <div class="card-body">
                    <h6>wellcome back,
                        @auth('web')
                            {{auth()->user()->name }}
                        @endauth
                        @guest
                            please  login or Create an Account to join other  users
                        @endguest
                    </h6>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
