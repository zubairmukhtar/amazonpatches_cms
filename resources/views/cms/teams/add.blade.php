@extends('cms.layouts.masterpage')

@section('title', 'Home')

@section('top-styles')
<!-- summernote -->
<link href="{{url('')}}/plugins/summernote/summernote-bs4.css" rel="stylesheet" />

@endsection

@section('header')
  @parent
@endsection

@section('leftsidebar')
  @parent
@endsection

@section('content')
<!-- Start content -->
<div class="content">
  <div class="container-fluid">

    <div class="row">
      <div class="col-sm-12">
        <div class="btn-group pull-right">
          <button class="btn btn-dark-theme waves-effect waves-light" type="button" onclick="window.history.back(1)"><span class="btn-label"><i class="fa fa-arrow-left"></i></span>Go back</button>
        </div>
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">
              <i class="fa fa-home"></i>
            </a>
          </li>
          <li class="breadcrumb-item">
            <a href="#">Team</a>
          </li>
          <li class="breadcrumb-item active">Add</li>
        </ol>
      </div>
    </div>

    <form action="{{$isEdit ? route('team.update',[$team->id]): route('team.store')}}" method="POST" enctype="multipart/form-data">
      @csrf
      @if ($isEdit)
        <input type="hidden" name="_method" value="put">
      @endif
      <div class="portlet m-b-0">
        <div class="portlet-heading bg-light-theme">
          <h3 class="portlet-title">
            <span class="ti-pencil-alt mr-2"></span>Home</h3>
          <div class="portlet-widgets">
            <button type="submit" class="btn btn-white waves-effect btn-rounded">
              <span class="btn-label">
                <i class="fa fa-save"></i>
              </span> Save
            </button>
            <br />
          </div>
          <div class="clearfix"></div>
        </div>

        <div class="panel-collapse collapse show" style="">
          <div class="portlet-body">

            <div class="card-box m-b-0">
              <div class="row m-b-20">
                <div class="col-md-12">
                   <media-gallery-handeler 
                  name="icon"
                  preload="{{ $team->icon ?? 'placeholder.jpg' ?? NULL}}"
                  :required="false"
                  height="300"
                  ></media-gallery-handeler>
                  <span class="text-danger">{{$errors->first('icon') ?? null}}</span>
                </div>
                <div class="col-md-9">
                  <div class="form-group">
                    <label for="field-1" class="control-label">Heading</label>
                    <input type="text" id="field-1" name="heading" placeholder="heading" class="form-control" value="{{ $team->heading ?? null }}" required>
                  </div>
                  <span class="text-danger">{{$errors->first('heading') ?? null}}</span>

                </div>
                 <div class="col-md-9">
                  <div class="form-group">
                    <label for="field-1" class="control-label">Sub Heading</label>
                    <input type="text" id="field-1" name="second_heading" placeholder="Sub Heading...." class="form-control" value="{{ $team->second_heading ?? null }}" required>
                  </div>
                  <span class="text-danger">{{$errors->first('second_heading') ?? null}}</span>

                </div>
              </div>
              <div class="separator"></div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="field-1" class="control-label">Facebook</label>
                    <input type="text" id="field-1" name="facebook" placeholder="Facebook Link..." class="form-control" value="{{ $team->facebook ?? null }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="field-1" class="control-label">Linkedin</label>
                    <input type="text" id="field-1" name="linkedin" placeholder="Linkedin Link..." class="form-control" value="{{ $team->linkedinn ?? null }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="field-1" class="control-label">Twitter</label>
                    <input type="text" id="field-1" name="twitter" placeholder="Twitter Link..." class="form-control" value="{{ $team->twitter ?? null }}">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="field-1" class="control-label">Instagram</label>
                    <input type="text" id="field-1" name="instagram" placeholder="Instagram Link..." class="form-control" value="{{ $team->instragram ?? null }}">
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="custom-summernote">
                    <label class="control-label">Description</label>
                    <textarea name="text" class="summernote" required>
                      {{ $team->text ?? null }}
                    </textarea>
                    <span class="text-danger">{{$errors->first('text') ?? null}}</span>

                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

    </form>


  </div>
  <!-- container -->
</div>
<!-- content -->
@endsection

@section('rightsidebar')
  @parent
@endsection

@section('bottom-mid-scripts')

@endsection

@section('bottom-bot-scripts')
<script type="text/javascript" src="{{url('')}}/plugins/parsleyjs/parsley.min.js"></script>
<script src="{{url('')}}/plugins/summernote/summernote-bs4.min.js"></script>
<script type="text/javascript">
  $(document).ready(function () {
    $('form').parsley();

    $('.summernote').summernote({
      height: 350,                 // set editor height
      minHeight: null,             // set minimum height of editor
      maxHeight: null,             // set maximum height of editor
      focus: false                 // set focus to editable area after initializing summernote
    });

    $('.inline-editor').summernote({
      airMode: true
    });

    function readURL(input, number) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
          $('#imagePreview' + number).css('background-image', 'url(' + e.target.result + ')');
          $('#imagePreview' + number).hide();
          $('#imagePreview' + number).fadeIn(650);
        }
        reader.readAsDataURL(input.files[0]);
      }
    }

    $("#imageUpload1").change(function () {
      readURL(this, 1);
    });

  });

</script>
@endsection
