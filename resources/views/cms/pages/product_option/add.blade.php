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
            <a href="#">Content Pages</a>
          </li>
          <li class="breadcrumb-item active">Home</li>
        </ol>
      </div>
    </div>
   
    <form action="{{$isEdit ? route('product.option.update',[$productOption->id]): route('product.option.store')}}" method="POST" enctype="multipart/form-data">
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
            
              <div class="row">
                <div class="col-md-6 mt-4">
                  <div class="form-group">
                    <label for="field-1" class="control-label">Product Backing and Border Option</label>
                  <select class="form-control" name="type" required>
                    <option selected disabled >Please Select </option>
                      <option value="1">Backing Option</option>
                      <option value="2">border Option</option>
                  </select>
                  </div>
                </div>
                <div class="col-md-6 mt-4">
                  <div class="form-group">
                    <label for="field-1" class="control-label">Category</label>
                    <select name="menu_id" class="form-control">
                      @foreach($webMenu as $wm)
                          <option value="{{ $wm->id }}" 
                                  {{ ($isEdit ?? false) && $productOption->menu_id == $wm->id ? 'selected' : '' }}>
                              {{ $wm->name }}
                          </option>
                      @endforeach
                  </select>
                  </div>
                </div>
                <div class="col-md-6 mt-4">
                  <div class="form-group">
                    <label for="field-1" class="control-label">Heading</label>
                    <input type="text" id="field-1" name="name" placeholder="heading" class="form-control" value="{{ $productOption->name ?? null }}" required>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <media-gallery-handeler 
               name="icon"
               preload="{{ $productOption->icon ?? 'placeholder.jpg' ?? NULL}}"
               :required="true"
               height="300"
               ></media-gallery-handeler>
               <span class="text-danger">{{$errors->first('icon') ?? null}}</span>
             </div>
             <div class="row">
              <div class="col-sm-12">
                <div class="custom-summernote">
                  <label class="control-label">Description</label>
                  <textarea name="text" class="summernote" required>
                    {{ $productOption->text ?? null }}
                  </textarea>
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
      height: 200,                 // set editor height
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
