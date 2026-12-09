@extends('layouts.app')
@push('before-css')
  <link rel="stylesheet" href="{{asset('plugins/vendors/dropify/dist/css/dropify.min.css')}}">
@endpush
@section('content')

<div class="content-header row">
    <div class="content-header-left col-md-12 col-12 mb-2 breadcrumb-new">
        <h3 class="content-header-title mb-0 d-inline-block">Edit Banner</h3>
        <div class="row breadcrumbs-top d-inline-block">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item" href="{{url('admin/dashboard')}}">Home</li>
                    <li class="breadcrumb-item"><a href="{{url('admin/banner')}}">Banner Management</a></li>
                    <li class="breadcrumb-item active">Edit Banner</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
  <section id="basic-form-layouts">
      <div class="row match-height">
          <div class="col-md-7">
              <div class="card">
                  <div class="card-header">
                      <h4 class="card-title" id="basic-layout-form">Edit Banner Info</h4>
                      <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
                      <div class="heading-elements">
                          <ul class="list-inline mb-0">
                              <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                              <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                              <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                              <li><a data-action="close"><i class="ft-x"></i></a></li>
                          </ul>
                      </div>
                  </div>
                  <div class="card-content collapse show">
                      <div class="card-body">
                          <form class="form" enctype="multipart/form-data" method="post" action="{{route('admin.banner.update', $banner->id)}}">
                              @csrf
                              @method('PATCH')
                              <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="title">Title</label>
                                                <input class="form-control" required="required" name="title" type="text" id="title" value="{{$banner->title}}">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="summary-ckeditor">Description</label>
                                                <textarea name="description" id="summary-ckeditor" cols="30" rows="10" class="form-control" required>{{$banner->description}}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="video-input">Video 1</label>

                                                @if($banner->video)
                                                    <video width="100%" controls class="d-block mb-2">
                                                        <source src="{{ asset($banner->video) }}" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                @elseif($banner->image)
                                                    {{-- purana data agar image hai to dikhado --}}
                                                    <img src="{{ asset($banner->image) }}" class="d-block mb-2" alt="" width="100%">
                                                @endif

                                                <br>
                                                <div class="upload-photo">
                                                    <input type="file" name="video" id="video-input" class="dropify" accept="video/*"/>
                                                </div>
                                                <small class="text-muted">Leave empty to keep existing video. Supported formats: MP4, WebM, OGG, AVI, MOV, MKV, M4V</small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="video2-input">Video 2</label>
                                                @if($banner->video2)
                                                    <video width="100%" controls class="d-block mb-2">
                                                        <source src="{{ asset($banner->video2) }}" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                @endif
                                                <div class="upload-photo">
                                                    <input type="file" name="video2" id="video2-input" class="dropify" accept="video/*"/>
                                                </div>
                                                <small class="text-muted">Leave empty to keep existing video. Supported formats: MP4, WebM, OGG, AVI, MOV, MKV, M4V</small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="video-poster-input">Video 1 Poster Image</label>
                                                @if($banner->video_poster)
                                                    <img src="{{ asset($banner->video_poster) }}" class="d-block mb-2" alt="Video 1 poster" width="100%">
                                                @endif
                                                <div class="upload-photo">
                                                    <input type="file" name="video_poster" id="video-poster-input" class="dropify" accept="image/jpeg,image/png,image/webp" />
                                                </div>
                                                <small class="text-muted">Leave empty to keep the current poster.</small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="video2-poster-input">Video 2 Poster Image</label>
                                                @if($banner->video2_poster)
                                                    <img src="{{ asset($banner->video2_poster) }}" class="d-block mb-2" alt="Video 2 poster" width="100%">
                                                @endif
                                                <div class="upload-photo">
                                                    <input type="file" name="video2_poster" id="video2-poster-input" class="dropify" accept="image/jpeg,image/png,image/webp" />
                                                </div>
                                                <small class="text-muted">Leave empty to keep the current poster.</small>
                                            </div>
                                        </div>
                                    </div>
                              </div>
                              <div class="form-actions text-right pb-0">
                                  <button type="submit" class="btn btn-primary">
                                  <i class="la la-check-square-o"></i> Update
                                  </button>
                              </div>
                          </form>
                      </div>
                  </div>
              </div>
          </div>
          <div class="col-md-5">
              <div class="card">
                  <div class="card-header">
                      <h4 class="card-title" id="basic-layout-colored-form-control">Information</h4>
                      <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
                      <div class="heading-elements">
                          <ul class="list-inline mb-0">
                              <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                              <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                              <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                              <li><a data-action="close"><i class="ft-x"></i></a></li>
                          </ul>
                      </div>
                  </div>
                  <div class="card-content collapse show">
                      <div class="card-body">
                          <div class="card-text">
                              @if ($errors->any())
                              <ul>
                                @foreach ($errors->all() as $error)
                                  <li class="alert alert-danger">
                                      {{ $error }}
                                  </li>
                                @endforeach
                              </ul>
                              @endif
                              @if(Session::has('message'))
                              <ul>
                                  <li class="alert alert-success">
                                      {{ Session::get('message') }}
                                  </li>
                              </ul>
                              @endif
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>
</div>
@push('js')
  <script src="{{asset('plugins/vendors/dropify/dist/js/dropify.min.js')}}"></script>
  <script>
      $(function() {
          $('.dropify').dropify();
      });
  </script>
@endpush
@endsection
