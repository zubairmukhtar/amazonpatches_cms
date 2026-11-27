@extends('cms.layouts.masterpage')

@section('title', ' Product Category')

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
            <a href="#"> Product Category
            </a>
          </li>
          <li class="breadcrumb-item active">Add</li>
        </ol>
      </div>
    </div>

    <form action="{{$isEdit ? route('category.update',[$webMenu->id]): route('category.store')}}" method="POST" enctype="multipart/form-data">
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
                <div class="col-md-6 mt-2">
                  <label>Parent Category </label>
                  <div class="form-group">
                    <select name="category_id" class="form-control" required>
                      <option selected disabled>please select</option>
                      <option  value="0">No Parent</option>
                      @foreach ($webMenus as $menu)
                        @if($isEdit)
                        <option {{ $isEdit && $menu->id == $webMenu->parent_id ? 'selected' : null }} value="{{ $menu->id }}">{{ $menu->name }}</option>
                        @endif
                        <option {{ $isEdit && $menu->id == $webMenu->id ? 'selected' : null }} value="{{ $menu->id }}">{{ $menu->name }}</option>
                      @endforeach
                    </select>
                  </div>
              </div>
                  <div class="col-md-6 mt-2"></div>
                  <div class="separator"></div>
                  <div class="col-md-6 mt-2">
                    <label>Category</label>
                    <div class="form-group">
                      <input type="text" class="form-control"   value="{{ $webMenu->name ?? null }}" name="name" placeholder="Name..." >
                    </div>
                </div>
                <div class="separator"></div>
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
