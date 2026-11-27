
@extends('cms.layouts.masterpage')
@section('title', 'Dashboard')
@section('top-styles')
<!--Morris Chart CSS -->
<link rel="stylesheet" href="{{ url('') }}/plugins/morris/morris.css">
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
          <li class="breadcrumb-item active">Add Free Download 
          </li>
        </ol>
        <div  class="btn-group pull-right">
			<button class="btn btn-dark-theme waves-effect waves-light" type="button" onclick="window.history.back(1)">
			  <span class="btn-label">
			  </span>Go back
			</button>
		  </div>
      </div>
    </div>
    <form  action="{{$isEdit ? route('freedownload.update',[$freedownloads->id]) : route('freedownload.store')}}"  method="post" enctype="multipart/form-data" >
      @csrf
      @if ($isEdit)
      <input type="hidden" name="_method" value="put">
    @endif
  <div class="portlet">
      <div class="portlet-heading bg-light-theme">
        <h3 class="portlet-title">
          <i class="ti-sharethis mr-2">
          </i>{{$isEdit ? 'Edit Free Download' : 'Add FreeDownload'}}
        </h3>
        <div class="portlet-widgets">
          <button  class="btn btn-white waves-effect btn-rounded"><span class="btn-label"><i class="fa fa-plus"></i></span> {{$isEdit ? 'Update' : 'Add'}}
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
                  <label> Image
                      <span class="text-danger">*</span>
                  </label>
                  <media-gallery-handeler name="icon"
                      preload="{{ $freedownloads->icon ?? ('placeholder.png' ?? null) }}" 
                      :required="true"
                      height="200"
                     >
                  </media-gallery-handeler>
                  <span class="text-danger">{{ $errors->first('image') ?? null }}</span>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" value="{{$isEdit ? $freedownloads->name : null}}"  placeholder="Enter Name" class="form-control" required>
                  </div>
                    <div class="form-group">
                      <label>width</label>
                      <input type="text" name="width" value="{{$isEdit ? $freedownloads->width : null}}"  placeholder="Enter Width" class="form-control" required >
                    </div>
                    <div class="form-group">
                      <label>height</label>
                      <input type="text" name="height" value="{{$isEdit ? $freedownloads->height : null}}"  placeholder="Enter height" class="form-control"  required >
                    </div>
                    <div class="form-group">
                      <label>Stiches</label>
                      <input type="text" name="stiches" value="{{$isEdit ? $freedownloads->stiches : null}}"   placeholder="Enter stiches"   class="form-control"  required >
                    </div>
                </div>
             
                <div class="col-md-6">
                  
                </div>
              </div>
              <div class="col-md-12">
                <label>Multi Gallery
                    <span class="text-danger">*</span>
                </label>
                <media-gallery-handeler
                    name="file_upload" 
                    :multi="true"
                    preload="{{ $isEdit ??  json_encode($freedownloads->freeDownloadFiles[0]->files  ?? null) }}"

                    height="300">
                </media-gallery-handeler>
                <span class="text-danger">{{ $errors->first('files') ?? null }}</span>
            </div>
              <!--end row-->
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
<!-- Buttons examples -->

@parent
<script>
$(document).ready(function(){
$(".add_more").click(function(){
$('.addmore_issues').append(`
    <div class="col-md-12">
      <div class="row">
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
  
  $(this).parent().parent().remove();
  });
});

});
</script>
@endsection
