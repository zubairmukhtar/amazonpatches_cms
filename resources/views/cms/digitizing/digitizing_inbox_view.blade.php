@extends('cms.layouts.masterpage')
@section('title', 'Dashboard')
@section('top-styles')
<script src="{{ url('') }}/assets/js/jszip.min.js"></script>
<script src="{{ url('') }}/assets/js/saveas.js"></script>
<script src="{{ url('') }}/assets/js/vendor.min.js"></script>
<style>
  .modal-lg {
    max-width: 89%;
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
  <div class="container">
    <div class="row">
      <div class="col-md-3"></div>
      <div class="col-md-6">
        @if(session()->has('message'))
        <div class="alert alert-success text-center">
            {{ session()->get('message') }}
        </div>
        @endif
      </div>
    </div>
</div>
  <!-- end page title -->
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="portlet-widgets">  
            <a class="btn btn-dark waves-effect waves-light pull-right text-white"  onclick="window.history.back(1)">
              Go back
            </a>  
            <a  href="#" class="btn btn-dark text btn-lg text-white" data-toggle="modal" data-target=".compose-message" >Compose Message
            </a> 
             @if(Auth::user()->user_type == 0)
            <a  href="#" class="btn btn-warning text btn-lg text-white" data-toggle="modal" data-target=".send-to-client" >Send To Client
            </a> 
            @endif 
          </div>
          <div class="portlet-widgets mt-5"></div>
          <h5>Ditizing inbox details</h5>
          <div class="btn-group pull-right">
           
          </div>
          <div class="table-responsive ">
            <table class="table table-bordered table-centered mb-0 mt-3">
              <thead class="thead-light">
                <tr>
                  <th>Order Name
                  </th>
                  <th>Width
                  </th>
                  <th>Height
                  </th>
                  <th>Order Placement
                  </th>
                  <th>required format
                  </th>
                  <th>Order fabric
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td id="order_name">{{ $digitizingInbox->order_name }}
                  </td>
                  <td id="width">{{ $digitizingInbox->width }}
                  </td>
                  <td id="height">{{ $digitizingInbox->height }}
                  </td>
                  <td id="placement">{{ $digitizingInbox->placement }}
                  </td>
                  <td id="format">{{ $digitizingInbox->format }}
                  </td>
                  <td id="fabric">{{ $digitizingInbox->fabric }}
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
                  <td id="instruction">{{ $digitizingInbox->instruction }}
                  </td>
                  <td>
                   
                    <a   href="{{ route('downloads.inbox',$digitizingInbox->id) }}"  class="btn btn-warning">Download
                    </a>
                    </a>
                   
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
  <div class="modal fade compose-message " tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myLargeModalLabel">Compose Massage
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
          </button>
        </div>
        <div class="modal-body">
          <form  id="demo-form" action="{{route('inbox.send')}}" method="POST" data-parsley-validate enctype="multipart/form-data" >
            @csrf
            
            <div class="col-md-12">
          
              <label>Multi Gallery
                  <span class="text-danger">*</span>
              </label>
              <media-gallery-handeler
                  name="file_upload" 
                  :multi="true"
                  :required="true"
                  height="200">
              </media-gallery-handeler>
              <span class="text-danger">{{ $errors->first('file_upload') ?? null }}</span>
          </div>
            <div class="form-row">     
            <div class="col-md-7  mt-4">
              <label>Users
              </label>
              <select class="form-control" name="users"     required>
                <option  value="" disabled  selected >please select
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
          <div class="col-lg-6 mt-4">
            <label>Order Number
            </label>
            <input name="order_id" type="text" readonly  value="{{ $digitizingInbox->order_id }}"  class="form-control" id="order_id" >
          </div>
        
          <div class="col-md-6 mt-4">
            <label>Order Name
            </label>
            <input   name="order_name"  class="form-control" value="{{ $digitizingInbox->order_name }}" id="order_name" placeholder="Enter Order Name" required>
            @if ($errors->has('order_name'))
            <span class="error">{{ $errors->first('order_name') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Width
            </label>
            <input   name="width"  class="form-control" value="{{ $digitizingInbox->width }}" id="width" placeholder="Enter Width" required>
            @if ($errors->has('width'))
            <span class="error">{{ $errors->first('width') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>height
            </label>
            <input   name="height"  class="form-control" value="{{ $digitizingInbox->height }}" id="height" placeholder="Enter Height" required>
            @if ($errors->has('height'))
            <span class="error">{{ $errors->first('height') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Placement
            </label>
            <input   name="placement"  class="form-control" value="{{ $digitizingInbox->placement }}" id="placement" placeholder="Enter Placement" required>
            @if ($errors->has('placement'))
            <span class="error">{{ $errors->first('placement') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Format
            </label>
            <input   name="format"  class="form-control" id="format" value="{{ $digitizingInbox->format }}"  placeholder="Enter Formate" required>
            @if ($errors->has('format'))
            <span class="error">{{ $errors->first('format') }}
            </span>
            @endif
          </div>
          <div class="col-md-6 mt-4">
            <label>Fabric
            </label>
            <input   name="fabric"  class="form-control" value="{{ $digitizingInbox->fabric }}" id="fabric" placeholder="Enter Fabric" required>
            @if ($errors->has('fabric'))
            <span class="error">{{ $errors->first('fabric') }}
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
            <textarea  name="instruction"  class="form-control "  id="instruction" placeholder="Enter Instruction" required>{{ $digitizingInbox->instruction }}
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

  
 <!--  Modal content for the above example -->
<div class="modal fade send-to-client" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="myLargeModalLabel">Send To Client Files
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
        </button>
      </div>
      <div class="modal-body">
        <form  id="demo-form" action="{{route('inbox.sendtoclient')}}" method="POST" data-parsley-validate enctype="multipart/form-data" >
          @csrf
          <div class="form-check ml-3">
            <input type="checkbox" name="order_status_revision" class="form-check-input" value="1" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">For Digitizing Order Revision</label>
          </div>
          <div class="col-md-12">
            <br>
              <label>Multi Gallery
                  <span class="text-danger">*</span>
              </label>
              <media-gallery-handeler
                  name="file_upload" 
                  :multi="true"
                  :required="true"
                  height="200">
              </media-gallery-handeler>
              <span class="text-danger">{{ $errors->first('file_upload') ?? null }}</span>
          </div>
          <div class="form-row">         
        <div class="col-lg-6 mt-4">
          <label>Order Number
          </label>
          <input name="order_id" type="text" readonly  value="{{ $digitizingInbox->order_id }}"  class="form-control" id="order_id" >
        </div>
        <div class="col-md-6 mt-4">
          <label>Order Name
          </label>
          <input   name="order_name"  class="form-control" value="{{ $digitizingInbox->order_name }}" id="order_name" placeholder="Enter Order Name" required>
          @if ($errors->has('order_name'))
          <span class="error">{{ $errors->first('order_name') }}
          </span>
          @endif   
        </div>
        <div class="col-md-6 mt-4">
          <label>Width
          </label>
          <input   name="width"  class="form-control" value="{{ $digitizingInbox->width }}" id="width" placeholder="Enter Width" required>
          @if ($errors->has('width'))
          <span class="error">{{ $errors->first('width') }}
          </span>
          @endif   
        </div>
        <div class="col-md-6 mt-4">
          <label>height
          </label>
          <input   name="height"  class="form-control" value="{{ $digitizingInbox->height }}" id="height" placeholder="Enter Height" required>
          @if ($errors->has('height'))
          <span class="error">{{ $errors->first('height') }}
          </span>
          @endif   
        </div>
        <div class="col-md-6 mt-4">
          <label>Placement
          </label>
          <input   name="placement"  class="form-control" value="{{ $digitizingInbox->placement }}" id="placement" placeholder="Enter Placement" required>
          @if ($errors->has('placement'))
          <span class="error">{{ $errors->first('placement') }}
          </span>
          @endif   
        </div>
        <div class="col-md-6 mt-4">
          <label>Format
          </label>
          <input   name="format"  class="form-control" id="format" value="{{ $digitizingInbox->format }}"  placeholder="Enter Formate" required>
          @if ($errors->has('format'))
          <span class="error">{{ $errors->first('format') }}
          </span>
          @endif
        </div>
        <div class="col-md-6 mt-4">
          <label>Fabric
          </label>
          <input   name="fabric"  class="form-control" value="{{ $digitizingInbox->fabric }}" id="fabric" placeholder="Enter Fabric" required>
          @if ($errors->has('fabric'))
          <span class="error">{{ $errors->first('fabric') }}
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
          <textarea  name="instruction"  class="form-control"  id="instruction" placeholder="Enter Instruction" required>{{ $digitizingInbox->instruction }}</textarea>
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
<!-- /.modal-content -->
</div>
@endsection
@section('bottom-mid-scripts')
<script src="{{ url('') }}/assets/libs/parsleyjs/parsley.min.js"></script>

@endsection
@section('bottom-bot-scripts')

@endsection
