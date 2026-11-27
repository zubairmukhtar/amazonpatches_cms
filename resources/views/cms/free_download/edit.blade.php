
@extends('cms.layouts.masterpage')
@section('title', 'Dashboard')
@section('top-styles')
<!--Morris Chart CSS -->
<link href="https://parsleyjs.org/src/parsley.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="{{ url('') }}/plugins/morris/morris.css">
@endsection
@section('header')
@parent
@endsection
@section('leftsidebar')
@parent
@endsection
@section('content')
<
<!-- Start content -->
<div class="content">
  <div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
      <div class="col-sm-12">
        <!-- <h4 class="page-title">Portlets</h4> -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="#">
              <i class="fa fa-home">
              </i>
            </a>
          </li>
          <li class="breadcrumb-item">
            <a href="#">Free Download Section
            </a>
          </li>
          <li class="breadcrumb-item active">Edit Free Download 
          </li>
        </ol>
        <div class="btn-group pull-right">
          <button class="btn btn-dark-theme waves-effect waves-light" type="button" onclick="window.history.back(1)">
            <span class="btn-label">
            </span>Go back
          </button>
        </div>
      </div>
    </div>
    <form action="{{route('freedownload.update',[$freedownloads->id])}}" method="post" enctype="multipart/form-data" >
      @csrf
      <div class="portlet">
        <div class="portlet-heading bg-light-theme">
          <h3 class="portlet-title">
            <i class="ti-sharethis mr-2">
            </i> Edit Free Download 
          </h3>
          <div class="portlet-widgets">
            <button  class="btn btn-white waves-effect btn-rounded">
              <span class="btn-label">
                <i class="fa fa-plus">
                </i>
              </span> Update
            </button>
          </div>
          <div class="clearfix">
          </div>
        </div>
        <div id="bg-primary1" class="panel-collapse collapse show">
          <div class="portlet-body">
            <div class="container-fluid">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Name
                    </label>
                    <input type="text" name="name" value="{{$freedownloads->name}}" class="form-control"  >
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Image
                    </label>
				            	<input type="file" name="icon"   class="form-control btn btn-default"  >
				        	<input type="hidden" name="icon"  value="{{$freedownloads->icon}}"  >

					<span>File Preview
                    </span>
                    <br>
                    <a class="btn btn-primary" target="_blank" href="{{config('yourstitchart.file_url').$freedownloads->icon}}">{{$freedownloads->name}}
                    </a>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>width
                    </label>
                    <input type="text" name="width" value="{{$freedownloads->width}}" class="form-control"  >
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>height
                    </label>
                    <input type="text" name="height"  value="{{$freedownloads->height}}"  class="form-control"   >
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Stiches
                    </label>
                    <input type="text" name="stiches"   value="{{$freedownloads->stiches}}"  class="form-control"   >
                  </div>
                </div>
              </div>
              <div class="mt12 pull-right mt-3">
                <button type="button" title="Add More" class="btn btn-primary waves-effect waves-light btn-sm add_more" data-key="">
                  <i class="fa fa-plus">
                  </i>
                </button>
              </div>
              <div class="row addmore_issues">
                @if($freedownloads->freeDownloadFiles )
                @foreach ($freedownloads->freeDownloadFiles as $key => $value)     
                <div class="col-md-12 ">
                  <div class="row ">
                    <div class="col-md-5">
                      <div class="form-group">
                        <label for="">File Name
                        </label>
                        <br>
                        <input  type="text"  value="{{$value->file_name}}"  name="file_name" class="form-control "
                               placeholder="File name...">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group custom_upload ">
                        <label class="control-label">Files
                          <span class="text-danger">*
                          </span>
                        </label>
                        <input type="file" name="file_upload[]" value="{{$value->files}}"  class="form-control btn btn-default" >
                        <input type="hidden" name="file_upload[]" value="{{$value->files}}"  >
                        </span>
                      <br>
                    </div>
                    <span>File Preview
                    </span>
                    <br>
                    <a class="btn btn-primary" target="_blank" href="{{config('yourstitchart.file_url').$value->files}}">{{$value->file_name}}
                    </a>
                    <hr>
                  </div>
                  @if($key)
                  <div class="col-md-1 mt-4">
                    <button type="button" style="margin-top: 1px;" class="btn btn-danger waves-effect waves-light btn-sm delete">
                      <i class="fa fa-times">
                      </i>
                    </button>
                  </div>
                  @endif
                </div>
                @endforeach 
              </div> 
              @else
              <div class="col-md-12">
                <div class="row ">
                   <div class="col-md-5">
                 <div class="form-group">
                 <label for="">File name</label>
                   <br>
                <input required type="text"  value=""  name="file_name" class="form-control"
                aria-describedby="emailHelp" placeholder="File name...">
                  </div>
                </div>
                <div class="col-md-6">
                <div class="form-group custom_upload">
                  <label class="control-label">Files 
                    <span class="text-danger">*
                    </span>
                  </label>
                  <input type="file" name="file_upload[]"  value="" class="form-control btn btn-default"  >
                  <div id="error-file">
                  </div>
                  </span>
                  <br>
          
                </div>
              </div>
              <div class="col-md-1 mt-4">
                <button type="button" style="margin-top: 1px;" class="btn btn-danger waves-effect waves-light btn-sm delete">
                  <i class="fa fa-times">
                  </i>
                </button>
              </div>
            </div>
          </div>
             @endif
          </div>
        </div>
      </div>
      </div>
    </form>
</div>
</div>
<!-- end row -->
</div>
</div>
<!-- container -->
</div>
<!-- content -->

@endsection

@section('rightsidebar')
<script src="{{url('')}}/js/sweetalert2.min.js"></script>
<script src="{{url('')}}/js/jquery.min.js"></script>
<!-- Required datatable js -->
<script src="{{url('')}}/js/jquery.dataTables.min.js"></script>
<script src="{{url('')}}/js/dataTables.bootstrap4.min.js"></script>

<script src="https://parsleyjs.org/dist/parsley.min.js"></script>
<script class="example">
  
$(document).ready(function(){
  
$(".add_more").click(function(){
$('.addmore_issues').append(`
    <div class="col-md-12">
      <div class="row ">
         <div class="col-md-5">
       <div class="form-group">
       <label for="">File name</label>
         <br>
      <input required type="text"  value=""  name="file_name" class="form-control"
      aria-describedby="emailHelp" placeholder="File name...">
        </div>
      </div>
      <div class="col-md-6">
      <div class="form-group custom_upload">
        <label class="control-label">Files 
          <span class="text-danger">*
          </span>
        </label>
        <input type="file" name="file_upload[]"  value="" class="form-control btn btn-default"  >
        <div id="error-file">
        </div>
        </span>
        <br>

      </div>
    </div>
    <div class="col-md-1 mt-4">
      <button type="button" style="margin-top: 1px;" class="btn btn-danger waves-effect waves-light btn-sm delete">
        <i class="fa fa-times">
        </i>
      </button>
    </div>
  </div>
</div>`);

$(document).on('click','.delete',function(e) {
  e.preventDefault();
  $(this).parent().parent().remove();
  });
});
});
</script>
@endsection
