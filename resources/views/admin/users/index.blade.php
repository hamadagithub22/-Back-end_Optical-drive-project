@extends('layouts.app');


@section('content')
 <div class="container-fluid mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
              @if (Session::has('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5 class="text-center">
                        Lis all users
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-resposive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <td>#</td>
                                    <th>name</th>
                                    <th>email</th>
                                    <th>role</th>
                                    <th># drives</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $index => $user)
                                <tr>
                                    <td>{{$index+1}}</td>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->email}}</td>
                                    <td>{{$user->role}}</td>
                                    <td>{{count($user->drives)}}</td>
                                    {{-- <td>
                                        <a href="{{route('drive.show', $drive)}}" class="btn btn-info">show</a>
                                        @if ($drive->user_id == auth()->user()->id)
                                         <a href="{{route('drive.edit', $drive)}}" class="btn btn-warning">edit</a>
                                        <a href="{{route('drive.destroy', $drive)}}" class="btn btn-danger">delete</a>
                                        @endif

                                    </td> --}}
                                </tr>

                                @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="alert alert-info text-center">
                                            No users yet..
                                        </div>

                                    </td>
                                </tr>


                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
