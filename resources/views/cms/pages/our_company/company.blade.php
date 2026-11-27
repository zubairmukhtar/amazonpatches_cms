@extends('cms.layouts.masterpage')

@section('title', 'Home')

@section('top-styles')
<!-- Plugins css-->
<link href="{{url('')}}/plugins/switchery/css/switchery.min.css" rel="stylesheet" />

<!-- summernote -->
<link href="{{url('')}}/plugins/summernote/summernote-bs4.css" rel="stylesheet" />

<!-- DataTables -->
<link href="{{url('')}}/plugins/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{url('')}}/plugins/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<!-- Responsive datatable examples -->
<link href="{{url('')}}/plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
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

      <div class="portlet m-b-0">
        <div class="portlet-heading bg-light-theme">
          <h3 class="portlet-title">
            <span class="ti-pencil-alt mr-2"></span>Home</h3>
          <div class="portlet-widgets">
            <br />
          </div>
          <div class="clearfix"></div>
        </div>

              <!-- portlet -->
            <form action="{{route('company.update')}}" method="post">
                @csrf
                <input type="hidden" name="_method" value="put">
                <div class="portlet mt-4">
                  <div class="portlet-heading bg-dark-theme">
                    <a class="link_b toggle" data-toggle="collapse" data-parent="#accordion1" href="#HomeMainTitle"></a>
                    <h3 class="portlet-title">About AP </h3>
                    <div class="portlet-widgets">
                      <button type="submit" class="btn btn-white waves-effect btn-rounded">
                        <span class="btn-label">
                          <i class="fa fa-save"></i>
                        </span> Save
                      </button>
                      <span class="divider"></span>
                      <span class="text-white">
                        <i class="ion-minus-round"></i>
                      </span>
                    </div>
                    <div class="clearfix"></div>
                  </div>

                  <div id="HomeMainTitle" class="panel-collapse collapse ">
                    <div class="portlet-body">

                      <div class="row">
                        <div class="col-md-12">
                         <media-gallery-handeler 
                          name="icon"
                          preload="{{ $comapny->icon ?? 'placeholder.jpg' ?? NULL}}"
                          :required="true"
                          height="300"
                          ></media-gallery-handeler>
                         <span class="text-danger">{{$errors->first('icon') ?? null}}</span>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                              <label for="field-1" class="control-label">Heading</label>
                              <input type="text" id="field-1" name="heading" placeholder="heading" class="form-control" value="{{ $comapny->heading ?? null }}" required>
                            </div>
                        </div>          
                        <div class="col-sm-12">
                          <div class="custom-summernote">
                            <label class="control-label">Description</label>
                            <textarea name="text" class="summernote">
                              {{$comapny->text ?? null}}
                            </textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
              <form action="{{route('company.vision.update')}}" method="post">
                @csrf
                <input type="hidden" name="_method" value="put">
                <div class="portlet mt-4">
                  <div class="portlet-heading bg-dark-theme">
                    <a class="link_b toggle" data-toggle="collapse" data-parent="#accordion1" href="#vision"></a>
                    <h3 class="portlet-title">Our Vision</h3>
                    <div class="portlet-widgets">
                      <button type="submit" class="btn btn-white waves-effect btn-rounded">
                        <span class="btn-label">
                          <i class="fa fa-save"></i>
                        </span> Save
                      </button>
                      <span class="divider"></span>
                      <span class="text-white">
                        <i class="ion-minus-round"></i>
                      </span>
                    </div>
                    <div class="clearfix"></div>
                  </div>

                  <div id="vision" class="panel-collapse collapse ">
                    <div class="portlet-body">

                      <div class="row">
                        <div class="col-md-12">
                         <media-gallery-handeler 
                          name="icon"
                          preload="{{ $cms->icon ?? 'placeholder.jpg' ?? NULL}}"
                          :required="true"
                          height="300"
                          ></media-gallery-handeler>
                         <span class="text-danger">{{$errors->first('icon') ?? null}}</span>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                              <label for="field-1" class="control-label">Heading</label>
                              <input type="text" id="field-1" name="heading" placeholder="heading" class="form-control" value="{{ $cms->heading ?? null }}" required>
                            </div>
                        </div>          
                        <div class="col-sm-12">
                          <div class="custom-summernote">
                            <label class="control-label">Description</label>
                            <textarea name="text" class="summernote">
                              {{ $cms->text ?? null}}
                            </textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>

      


  </div>
  <!-- container -->
</div>
<!-- content -->
@endsection

@section('rightsidebar')
  @parent
@endsection

@section('bottom-mid-scripts')
<script src="{{url('')}}/plugins/switchery/js/switchery.min.js"></script>

<!-- Required datatable js -->
<script src="{{url('')}}/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{url('')}}/plugins/datatables/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="{{url('')}}/plugins/datatables/dataTables.buttons.min.js"></script>
<script src="{{url('')}}/plugins/datatables/buttons.bootstrap4.min.js"></script>
<!-- Responsive examples -->
<script src="{{url('')}}/plugins/datatables/dataTables.responsive.min.js"></script>
<script src="{{url('')}}/plugins/datatables/responsive.bootstrap4.min.js"></script>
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

  });

</script>
@endsection
