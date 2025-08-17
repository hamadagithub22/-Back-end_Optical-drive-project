@extends('layouts.app');


@section('content')
 <div class="container-fluid mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
              @if (Session::has('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>

            @endif
              @if (Session::has('fail'))
            <div class="alert alert-danger">{{Session::get('fail')}}</div>

            @endif
            <div class="card">
                <div class="card-header">
                    <h5 class="text-center">
                        Lis Public Files
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-resposive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <td>#</td>
                                    <th>title</th>
                                    <th>description</th>
                                    <th>file type</th>
                                    <th>uploaded by</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($drives as $index => $drive)
                                <tr>
                                    <td>{{$index+1}}</td>
                                    <td>{{$drive->title}}</td>
                                    <td>{{$drive->description}}</td>
                                    <td>{{$drive->file_type}}</td>
                                    <td>{{$drive->user->name}}</td>
                                    <td>
                                        <a href="{{route('drive.show', $drive)}}" class="btn btn-info">show</a>
                                        @if ($drive->user_id == auth()->user()->id)
                                         <a href="{{route('drive.edit', $drive)}}" class="btn btn-warning">edit</a>
                                        <a href="{{route('drive.destroy', $drive)}}" class="btn btn-danger">delete</a>
                                        @endif

                                    </td>
                                </tr>

                                @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="alert alert-info text-center">
                                            No Files Found..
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
