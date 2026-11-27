
  @extends('cms.layouts.masterpage')
  @section('title', 'Dashboard')
  @section('top-styles')
  <!--Morris Chart CSS -->=
  <link rel="stylesheet" href="{{ url('') }}/plugins/morris/morris.css">
  <style>
  .label {
    color:white;
    display:inline-bolck;
    paddign:3px;
    text-align: center;
    line-height:25px;
    min-width: 100%;
  }
  .label-info{
      background:blue;
  }
  .label-danger{
      background:red;
  }
    </style>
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
              <a href="#">Order Management
              </a>
            </li>
            <li class="breadcrumb-item active">Edit Vector
            </li>
          </ol>
          
        </div>
        
      </div>
      <div class="portlet">
        <div class="portlet-heading bg-light-theme">
          <h3 class="portlet-title">
            <i class="ti-sharethis mr-2">
            </i> Edit Vector Order
          </h3>
         
          <div class="portlet-widgets">
            <div class="portlet-widgets">
              <a href="{{route('vector')}}" class="btn btn-primary">Back</a>
                <br></div>
             </div>
               <div class="clearfix">
          </div>
        </div>
        <div id="bg-primary1" class="panel-collapse collapse show">
          <div class="portlet-body">
            <form method="POST" action="{{route('vector.update',[$vectors->id])}}" > 
              @csrf
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Vector Name	</label>
                      <input type="text" name="vector_name" value="{{$vectors->vector_name}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Width</label>
                      <input type="text" name="width" value="{{$vectors->width}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Height	</label>
                      <input type="text" name="height" value="{{$vectors->height}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Color Type</label>
                      <input type="text" name="color_type" value="{{$vectors->color}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Order Type</label>
                      <input type="text" name="order_type" value="{{$vectors->order}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>required format</label>
                      <input type="text" name="order_fabric" value="{{$vectors->order_fabric}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Instruction</label>
                      <textarea rows="" cols="4" class="form-control"  name="instruction">{{$vectors->instruction}}</textarea>
                    </div>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary  btn-rounded waves-effect col-md-1">
                 SAVE </button>
              </form>
          </div>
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
  @parent
  @endsection
