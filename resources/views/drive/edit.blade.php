@extends('layouts.app');


@section('content')
 <div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">

            <div class="card">
                <div class="card-header">
                    <h5 class="text-center">
                        upload file
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{route('drive.update', $drive)}}"method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-2">
                            <label for="title" class="form-label">title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{$drive->title}}" @error('error') is-invalid @enderror >
                            @error('title')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-2">
                            <label for="title" class="form-label">description</label>
                            <textarea type="text" class="form-control" id="description" name="description"  @error('error') is-invalid @enderror >{{$drive->description}}</textarea>
                            @error('description')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                         <div class="form-group mb-2">
                            <label for="title" class="form-label">File:</label> <a href="{{asset('drives/'.$drive->file_name)}}" target="_blank">Current File</a>
                            <input type="file" class="form-control" id="file" name="file"  @error('error') is-invalid @enderror >
                            @error('file')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="text-center">
                            <button class="btn btn-warning">update</button>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
