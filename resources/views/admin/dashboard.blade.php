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
                        wellcome admin pannel
                    </h5>
                </div>
                <div class="card-body">
                    <h6>wellcome back,
                        @auth('admin')
                            {{auth()->user()->name }}
                        @endauth
                        <a href="{{route('admin.userslist')}}">all users</a>

                    </h6>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
