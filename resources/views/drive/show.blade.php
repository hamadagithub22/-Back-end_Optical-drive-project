@extends('layouts.app');


@section('content')
 <div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h5 class="text-center">
                        Lis Files
                    </h5>
                </div>
                    @if ($drive->file_type == 'jpg' || $drive->file_type = 'png')
                   <img src="{{asset('drives/'. $drive->file_name)}}" alt="" class="card-img-top w-100" style="height: 100%; width:100%">
                   @elseif ($drive->file_type == 'mp4')
                   <video src="{{asset('drives/'.$drive->file_name)}}"></video>
                   @else
                   <iframe src="{{asset('drives/'.$drive->file_name)}}" width="100%" height="500px" frameborder="0"></iframe>

                   @endif
                <div class="card-body">
                    <h5 class="card-title text-center">
                        {{$drive->title}}
                    </h5>
                    <p class="card-text">Description: <br>
                    {{$drive->description}}</p>

                </div>
                <div class="card-footer">
                  <a href="{{route('drive.download', $drive)}}" class="btn btn-success">Download</a>
                   <p> uploaded by: {{$drive->user->name}}</p>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
