@extends('cms.layouts.masterpage')
@section('title', 'Dashboard')
@section('top-styles')
<link href="https://parsleyjs.org/src/parsley.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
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
            <a href="#">Message
            </a>
          </li>
          <li class="breadcrumb-item active">inbox    
          </li>
        </ol>
      </div>
    </div>
    <div class="portlet">
      <div class="portlet-heading bg-light-theme">
        <h3 class="portlet-title">
          <i class="ti-sharethis mr-2">
          </i> Add
        </h3>
        <div class="btn-group pull-right">
          <button class="btn btn-dark waves-effect waves-light" type="button" onclick="window.history.back(1)">
            Go back
          </button>
        </div>
        <div class="clearfix">
        </div>
      </div>
      <div id="bg-primary1" class="panel-collapse collapse show">
        <div class="portlet-body">
          <div class="custom_datatable">
          
            <form  id="demo-form" action="{{route('vector.inbox.store')}}" method="POST" data-parsley-validate >
              @csrf
              <br>
              <div class="form-row">
                  <div class="col-lg-6 mt-2">
                    <label>file Upload or multiple
                    </label>
                    <input type="file" class="form-control btn btn-warning"    name="file[]" multiple required>
                    </span>
                  </div>
                  <div class="col-lg-6 mt-2">
                    <label>Users
                    </label>
                    <select class="js-example-basic-multiple" name="users[]" multiple="multiple" required>
                       <option  disabled >please select</option>
                      @foreach($users as $key => $value)
                      <option value="{{$value->id}}">{{$value->name}}</option>
                      @endforeach
                    </select>
                    <span >You can select multiple user</span>
                    </span>    
                  </div>
                  <div class="col-lg-3 mt-2">
                    <label>Vector Name
                    </label>
                      <input   name="vector_name"  class="form-control" placeholder="Enter Order Name" required>
                       @if ($errors->has('vector_name'))
                    <span class="error">{{ $errors->first('vector_name') }}
                    </span>
                    @endif   
                  </div>
                  <div class="col-lg-3 mt-2">
                    <label>Width
                    </label>
                      <input   name="width"  class="form-control" placeholder="Enter Width" required>
                       @if ($errors->has('width'))
                    <span class="error">{{ $errors->first('width') }}
                    </span>
                    @endif   
                  </div>
                  <div class="col-lg-3 mt-2">
                    <label>height
                    </label>
                      <input   name="height"  class="form-control" placeholder="Enter Height" required>
                       @if ($errors->has('height'))
                    <span class="error">{{ $errors->first('height') }}
                    </span>
                    @endif   
                  </div>
                  <div class="col-lg-3 mt-2">
                    <label>Color Type
                    </label>
                      <input   name="color_type"  class="form-control" placeholder="Enter Color Type" required>
                       @if ($errors->has('color_type'))
                    <span class="error">{{ $errors->first('color_type') }}
                    </span>
                    @endif   
                  </div>
                  <div class="col-lg-3 mt-2">
                    <label>Order Type
                    </label>
                    <input   name="order_type"  class="form-control" placeholder="Enter Order Type" required>
                       @if ($errors->has('order_type'))
                    <span class="error">{{ $errors->first('order_type') }}
                    </span>
                    @endif
                  </div>
                  <div class="col-lg-3 mt-2">
                    <label>Order Fabric
                    </label>
                      <input   name="order_fabric"  class="form-control" placeholder="Enter Order Fabric" required>
                       @if ($errors->has('order_fabric'))
                    <span class="error">{{ $errors->first('order_fabric') }}
                    </span>
                    @endif   
                  </div>
                  <div class="col-lg-12 mt-2">
                    <label>Instruction
                    </label>
                      <textarea  name="instruction"  class="form-control" placeholder="Enter Instruction" required></textarea>
                       @if ($errors->has('instruction'))
                    <span class="error">{{ $errors->first('instruction') }}
                    </span>
                    @endif   
                  </div>
              </div>
              <!--form-row-->
              <div class="form-group">
                <input type="submit" name="btnsubmit" class="btn btn-primary  col-md-1 mt-3" id="signup-btn" value="Send Message">
              </div>
            </form>
          </div>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
<script src="https://parsleyjs.org/dist/parsley.min.js"></script>
<script>
  $(document).ready(function() {
  $('.js-example-basic-multiple').select2();
});
  </script>

@parent
@endsection
