@extends('cms.layouts.masterpage')

@section('title', 'Dashboard')

@section('top-styles')
<!--Morris Chart CSS -->
<link rel="stylesheet" href="{{ url('') }}/plugins/morris/morris.css">
<script src="{{ url('') }}/js/jszip.min.js"></script>
<script src="{{ url('') }}/js/saveas.js"></script>
<script src="{{ url('') }}/js/vendor.min.js"></script>
<style>
  .modal-lg {
    max-width: 77%;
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
    <!-- start page title -->
    <div class="row">
      <div class="col-12">
        <div class="page-title-box">
          <div class="page-title-right">
            <ol class="breadcrumb m-0">
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- end page title -->
    <div class="row">
      <div class="col-lg-12">
      
        <div class="card">
          <div class="card-body">
            <a  href="#" class="btn btn-dark text btn-lg text-white" data-toggle="modal" data-target=".compose-message" >Compose Message
            </a> 
              @if(Auth::user()->user_type == 0)
                <a  href="#" class="btn btn-warning text btn-lg text-white" data-toggle="modal" data-target=".send-to-client" >Send To Client
                </a>
              @endif
              <div class="btn-group pull-right">
              <button class="btn btn-dark waves-effect waves-light" type="button" onclick="window.history.back(1)">
                Go back
              </button>
            </div>
            <h4>Vector inbox details
            </h4>
            <div class="table-responsive ">
              <table class="table table-bordered table-centered mb-0 mt-3">
                <thead class="thead-light">
                  <tr>
                    <th>Vector Name
                    </th>
                    <th>Width
                    </th>
                    <th>Height
                    </th>
                    <th>Color Type
                    </th>
                    <th>Order Type
                    </th>
                    <th>Order Fabric
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td id="vector_name">{{ $vectorInbox->vector_name }}
                    </td>
                    <td id="width">{{ $vectorInbox->width }}
                    </td>
                    <td id="height">{{ $vectorInbox->height }}
                    </td>
                    <td id="color_type">{{ $vectorInbox->color_type }}
                    </td>
                    <td id="order_type">{{ $vectorInbox->order_type }}
                    </td>
                    <td id="order_fabric">{{ $vectorInbox->order_fabric }}
                    </td>
                  </tr>
                </tbody>
              </table>
              <br>
              <table class="table table-bordered table-centered mb-0">
                <thead class="thead-light">
                  <tr>
                    <th>Instruction
                    </th>
                    <th>Downloads 
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                  <tr>
                    <td id="instruction">{{ $vectorInbox->instruction }}
                    </td>
                    <td> 
                    <a href="{{ route('downloads.vector',$vectorInbox->id) }}"  class="btn btn-warning">Download     
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end row -->
  </div>
  <!-- content -->
  
  <div class="modal fade compose-message" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myLargeModalLabel">Compose Vector Massage
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
          </button>
        </div>
        <div class="modal-body">
          <form  id="demo-form" action="{{route('vector.inbox.store')}}" method="POST" data-parsley-validate  enctype="multipart/form-data">
            @csrf
            <div class="col-md-12">
          
              <label>Multi Gallery
                  <span class="text-danger">*</span>
              </label>
              <media-gallery-handeler
                  name="file" 
                  :multi="true"
                  :required="true"
                  height="200">
              </media-gallery-handeler>
              <span class="text-danger">{{ $errors->first('file') ?? null }}</span>
          </div>
          <div class="col-md-12 mt-4">
            <label>Users
            </label>
            <select class="form-control" name="users"     required>
              <option  value=""  selected >please select
              </option>
              @foreach($users as $key => $value)
              <option value="{{$value->id}}">{{$value->name}}
              </option>
              @endforeach
            </select>
            <span >You can select multiple user
            </span>
            </span>    
          </div>
            <div class="form-row">     
           
          <div class="col-lg-6 mt-4">
            <label>Order Number
            </label>
            <input name="order_id" type="text" readonly  value="{{ $vectorInbox->order_id }}"  class="form-control" id="order_id" >
          </div>
        
          <div class="col-md-6 mt-4">
            <label>Order Name
            </label>
            <input   name="vector_name"  class="form-control" value="{{ $vectorInbox->vector_name }}" id="vector_name" placeholder="Enter Order Name" required>
            @if ($errors->has('vector_name'))
            <span class="error">{{ $errors->first('vector_name') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Width
            </label>
            <input   name="width"  class="form-control" value="{{ $vectorInbox->width }}" id="width" placeholder="Enter Width" required>
            @if ($errors->has('width'))
            <span class="error">{{ $errors->first('width') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>height
            </label>
            <input   name="height"  class="form-control" value="{{ $vectorInbox->height }}" id="height" placeholder="Enter Height" required>
            @if ($errors->has('height'))
            <span class="error">{{ $errors->first('height') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>order
            </label>
            <input   name="order_type"  class="form-control" value="{{ $vectorInbox->order_type }}" id="order_type" placeholder="Enter Order Type" required>
            @if ($errors->has('order_type'))
            <span class="error">{{ $errors->first('order_type') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Format
            </label>
            <input   name="order_fabric"  class="form-control" id="order_fabric" value="{{ $vectorInbox->order_fabric }}"  placeholder="Enter Order Fabric" required>
            @if ($errors->has('order_fabric'))
            <span class="error">{{ $errors->first('order_fabric') }}
            </span>
            @endif
          </div>
          <div class="col-md-6 mt-4">
            <label>Fabric
            </label>
            <input   name="color_type"  class="form-control" value="{{ $vectorInbox->color_type }}" id="color_type" placeholder="Enter Color" required>
            @if ($errors->has('color'))
            <span class="error">{{ $errors->first('color') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Order Status
            </label>
            <select name="status" class="form-control" required>
              <option selected disabled>Please Select
              </option>
              <option  
                      value="1">InProgress
              </option>
              <option 
                      value="2">Completed
              </option>
              <option 
                      value="3">Cenceled
              </option>
              <option value="0">Pending
              </option>
            </select>
          </div>
          <div class="col-md-6 mt-4">
          </div>
          <div class="col-lg-12 mt-4">
            <label>Instruction
            </label>
            <textarea  name="instruction"  class="form-control"  id="instruction" placeholder="Enter Instruction" required>{{ $vectorInbox->instruction }}</textarea>
            @if ($errors->has('instruction'))
            <span class="error">{{ $errors->first('instruction') }}
            </span>
            @endif   
          </div>
        </div>
        <!--form-row-->
        <div class="form-group">
          <input type="submit"  class="btn btn-primary  col-md-3 mt-3" id="signup-btn" value="Send Message">
        </div>
        </form>
      </div>
    </div>
  </div>
  </div>
  
  <div class="modal fade send-to-client" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myLargeModalLabel">Send To Client 
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
          </button>
        </div>
        <div class="modal-body">
          <form  id="demo-form" action="{{route('vector.inbox.send')}}" method="POST" data-parsley-validate enctype="multipart/form-data" >
            @csrf
            <div class="form-check ml-3">
              <input type="checkbox" name="order_status_revision" class="form-check-input" value="1" id="exampleCheck1">
              <label class="form-check-label" for="exampleCheck1">For Vector Order Revision</label>
            </div>
            <br>
            <div class="form-row">     
              <div class="col-md-12">
                <label>Multi Gallery
                    <span class="text-danger">*</span>
                </label>
                <media-gallery-handeler
                    name="file" 
                    :multi="true"
                    :required="true"
                    height="200">
                </media-gallery-handeler>
                <span class="text-danger">{{ $errors->first('file') ?? null }}</span>
            </div>   
            
          <div class="col-lg-6 mt-4">
            <label>Order Number
            </label>
            <input name="order_id" type="text" readonly  value="{{ $vectorInbox->order_id }}"  class="form-control" id="order_id" >
          </div>
        
          <div class="col-md-6 mt-4">
            <label>Order Name
            </label>
            <input  name="vector_name"  class="form-control" value="{{ $vectorInbox->vector_name }}" id="vector_name" placeholder="Enter Order Name" required>
            @if ($errors->has('vector_name'))
            <span class="error">{{ $errors->first('vector_name') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Width
            </label>
            <input   name="width"  class="form-control" value="{{ $vectorInbox->width }}" id="width" placeholder="Enter Width" required>
            @if ($errors->has('width'))
            <span class="error">{{ $errors->first('width') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>height
            </label>
            <input   name="height"  class="form-control" value="{{ $vectorInbox->height }}" id="height" placeholder="Enter Height" required>
            @if ($errors->has('height'))
            <span class="error">{{ $errors->first('height') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Color Type
            </label>
            <input   name="color_type"  class="form-control" value="{{ $vectorInbox->color_type }}" id="placement" placeholder="Enter Color Type" required>
            @if ($errors->has('color_type'))
            <span class="error">{{ $errors->first('color_type') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Order Type
            </label>
            <input   name="order_type"  class="form-control" id="order_type" value="{{ $vectorInbox->order_type }}"  placeholder="Enter Order Type" required>
            @if ($errors->has('order_type'))
            <span class="error">{{ $errors->first('order_type') }}
            </span>
            @endif
          </div>
          <div class="col-md-6 mt-4">
            <label>Order Fabric
            </label>
            <input   name="order_fabric"  class="form-control" value="{{ $vectorInbox->order_fabric }}" id="order_fabric" placeholder="Enter Order Fabric" required>
            @if ($errors->has('order_fabric'))
            <span class="error">{{ $errors->first('order_fabric') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Order Status
            </label>
            <select name="status" class="form-control" required>
              <option selected disabled>Please Select
              </option>
              <option  
                      value="1">InProgress
              </option>
              <option 
                      value="2">Completed
              </option>
              <option 
                      value="3">Cenceled
              </option>
              <option value="0">Pending
              </option>
            </select>
          </div>
          <div class="col-md-6 mt-4">
          </div>
          <div class="col-lg-12 mt-4">
            <label>Instruction
            </label>
            <textarea  name="instruction"  class="form-control"  id="instruction" placeholder="Enter Instruction" required>{{ $vectorInbox->instruction }}
            </textarea>
            @if ($errors->has('instruction'))
            <span class="error">{{ $errors->first('instruction') }}
            </span>
            @endif   
          </div>
        </div>
        <!--form-row-->
        <div class="form-group">
          <input type="submit"  class="btn btn-primary  col-md-3 mt-3" id="signup-btn" value="Send Message">
        </div>
        </form>
      </div>
    </div>
  </div>
  </div>

@endsection
@section('rightsidebar')
    @parent
@endsection
@section('bottom-mid-scripts')
<script src="{{ url('') }}/assets/libs/parsleyjs/parsley.min.js"></script>

@endsection
@section('bottom-bot-scripts')
@endsection
