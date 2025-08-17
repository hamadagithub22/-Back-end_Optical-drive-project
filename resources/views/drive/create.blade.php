@extends('layouts.app');


@section('content')
 <div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            @if (Session::has('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>

            @endif
            <div class="card">
                <div class="card-header">
                    <h5 class="text-center">
                        upload new  file
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{route('drive.store')}}"method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-2">
                            <label for="title" class="form-label">title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}" @error('error') is-invalid @enderror >
                            @error('title')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-2">
                            <label for="title" class="form-label">description</label>
                            <input type="text" class="form-control" name="description" value="{{old('description')}}" @error('error') is-invalid @enderror >
                            @error('description')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                         <div class="form-group mb-2">
                            <label for="title" class="form-label">File</label>
                            <input type="file" class="form-control" id="file" name="file" value="{{old('file')}}" @error('error') is-invalid @enderror >
                            @error('file')
                            <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="text-center">
                            <button class="btn btn-outline-primary">Upload</button>
                        </div>

                    </form>

                </div>
                <div class="card-footer">
                    *All uploaded files are private by default but you may change it latter..
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
