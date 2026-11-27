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

        <div class="panel-collapse collapse show" style="">
          <div class="portlet-body">

            <div class="card-box m-b-0">
              <!-- portlet -->
              {{-- <div class="portlet m-b-0">
                <div class="portlet-heading bg-dark-theme">
                  <a class="link_b toggle" data-toggle="collapse" data-parent="#accordion1" href="#services"></a>
                  <h3 class="portlet-title">Home Services</h3>
                  <div class="portlet-widgets">
                      <a href="{{route('services.create')}}" class="btn btn-white waves-effect btn-rounded">
                        <span class="btn-label">
                          <i class="fa fa-plus"></i>
                        </span> Add
                      </a>
                      <span class="divider"></span>
                      <span class="text-white">
                        <i class="ion-minus-round"></i>
                      </span>
                  </div>
                  <div class="clearfix"></div>
                </div>

                <div id="services" class="panel-collapse collapse ">
                  <div class="portlet-body">
                    <div class="custom_datatable">
                      <table id="datatable" class="table table-bordered table-striped" width="100%" cellspacing="0" cellpadding="0">
                        <thead>
                          <tr>
                            <th>Sr.</th>
                            <th>Icons</th>
                            <th>Headings</th>
                            <th class="no-sort text-center" width="10%">Actions</th>
                          </tr>
                        </thead>
                      </table>
                    </div>

                  </div>
                </div>

              </div> --}}
              
              <!-- portlet -->
            <form action="{{route('home.update')}}" method="post">
                @csrf
                <input type="hidden" name="_method" value="put">
                <div class="portlet mt-4">
                  <div class="portlet-heading bg-dark-theme">
                    <a class="link_b toggle" data-toggle="collapse" data-parent="#accordion1" href="#HomeMainTitle"></a>
                    <h3 class="portlet-title">About Global</h3>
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
                          preload="{{ $home->icon ?? 'placeholder.jpg' ?? NULL}}"
                          :required="true"
                          height="300"
                          ></media-gallery-handeler>
                         <span class="text-danger">{{$errors->first('icon') ?? null}}</span>
                        </div>
                        <div class="col-sm-12">
                          <div class="custom-summernote">
                            <label class="control-label">Description</label>
                            <textarea name="text" class="summernote">
                              {{$home->text ?? null}}
                            </textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </form>

               <!-- portlet -->
              {{-- <div class="portlet m-b-0 mt-4">
                <div class="portlet-heading bg-dark-theme">
                  <a class="link_b toggle" data-toggle="collapse" data-parent="#accordion1" href="#team"></a>
                  <h3 class="portlet-title">Our Team</h3>
                  <div class="portlet-widgets">
                      <a href="{{route('team.create')}}" class="btn btn-white waves-effect btn-rounded">
                        <span class="btn-label">
                          <i class="fa fa-plus"></i>
                        </span> Add
                      </a>
                      <span class="divider"></span>
                      <span class="text-white">
                        <i class="ion-minus-round"></i>
                      </span>
                  </div>
                  <div class="clearfix"></div>
                </div>

                <div id="team" class="panel-collapse collapse ">
                  <div class="portlet-body">
                    <div class="custom_datatable">
                      <table id="teamDatatable" class="table table-bordered table-striped" width="100%" cellspacing="0" cellpadding="0">
                        <thead>
                          <tr>
                            <th>Sr.</th>
                            <th>Icons</th>
                            <th>Headings</th>
                            <th class="no-sort text-center" width="10%">Actions</th>
                          </tr>
                        </thead>
                      </table>
                    </div>

                  </div>
                </div>

              </div> --}}
              <!-- portlet -->

                 <!-- portlet -->
                 <div class="portlet m-b-0 mt-4">
                  <div class="portlet-heading bg-dark-theme">
                    <a class="link_b toggle" data-toggle="collapse" data-parent="#accordion1" href="#client"></a>
                    <h3 class="portlet-title">Inspiration Gallery</h3>
                    <div class="portlet-widgets">
                        <a href="{{route('client.create')}}" class="btn btn-white waves-effect btn-rounded">
                          <span class="btn-label">
                            <i class="fa fa-plus"></i>
                          </span> Add
                        </a>
                        <span class="divider"></span>
                        <span class="text-white">
                          <i class="ion-minus-round"></i>
                        </span>
                    </div>
                    <div class="clearfix"></div>
                  </div>
  
                  <div id="client" class="panel-collapse collapse ">
                    <div class="portlet-body">
                      <div class="custom_datatable">
                        <table id="clientDatatable" class="table table-bordered table-striped" width="100%" cellspacing="0" cellpadding="0">
                          <thead>
                            <tr>
                              <th>Sr.</th>
                              <th>Icons</th>
                              <th class="no-sort text-center" width="10%">Actions</th>
                            </tr>
                          </thead>
                        </table>
                      </div>
  
                    </div>
                  </div>
  
                </div>
                <!-- portlet -->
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
@include('cms.pages.home.includes.home-js');
@endsection
