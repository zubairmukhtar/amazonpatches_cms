@extends('cms.layouts.masterpage')

@section('title', 'Dashboard')

@section('top-styles')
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
   
    <div class="col-lg-3">

      <div class="card">
        <div class="card-body">
          <h4 class="header-title mb-3">Order Details
          </h4>
          <div class="row">
            <div class="col-lg-6">
              <div class="mb-4">
                <h5 class="mt-0">Quote Number
                </h5>
                <p>#{{$patchQuotes->id}}
                </p>
              </div>
            </div>
          </div>
          <div class="track-order-list">
            <ul class="list-unstyled">
              <li class="completed">
                <h5 class="mt-0 mb-1"> Recieved Date
                </h5>
                <p class="text-muted">{{$patchQuotes->created_at}} 
                </p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-9">
      <div class="card">
        <div class="card-body">
         
          <div class="table-responsive">
            <table class="table table-bordered table-centered mb-0">
              <thead class="thead-light">
                <tr>
                  <th>Quote Name
                  </th>
                  <th>Width
                  </th>
                  <th>Height
                  </th>
                  <th>Embroidered
                  </th>
                 
                  <th>Quantity
                </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td >{{$patchQuotes->name}}
                  </td>
                  <td id="width">{{$patchQuotes->width}}
                  </td>
                  <td id="height">{{$patchQuotes->height}}
                  </td>
                  <td id="placment">{{$patchQuotes->embroidered}}
                  <td id="fabric">{{$patchQuotes->quantity}}
                </td>
                </tr>
              </tbody>
            </table>
            <br>
            <table class="table table-bordered table-centered mb-0">
              <thead class="thead-light">
                <tr>
                  <th>Artwork
                  </th>
                  <th>Download
                  </th>
                  <th>Instruction
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                <tr>
                  <td>
                    <a  href="#" class="btn btn-primary text btn-lg text-white" data-toggle="modal" data-target=".send-to-client" >Send To Client
                    </a> 
                  </td>
                  <td>
                    <a href=""  class="btn btn-warning">Download client Files
                  </td>
                  <td id="instruction">{{$patchQuotes->instruction}}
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
  <br>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h4 class="header-title mb-3">Customer Information
          </h4>
          <table class="table table-bordered">
            <tbody>
              <tr>
                <td class="design">Customer Name
                </td>
              
                <td>{{$patchQuotes->users->first_name}} {{$patchQuotes->users->last_name}}
                </td>
              </tr>
              <tr>
                <td class="design">Email
                </td>
                <td>{{$patchQuotes->users->email}}
                </td>
              </tr>
              <tr>
                <td class="design">Phone
                </td>
                <td>{{$patchQuotes->users->phone}}
                </td>
              </tr>
              <tr>
                <td class="design">Company name
                </td>
                <td>{{$patchQuotes->users->company_name}}
                </td>
              </tr>
              <tr>
                <td class="design">Country
                </td>
                <td>{{$patchQuotes->users->country}}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div> 
    <!-- end col -->
  </div>
  <!-- end row --> 

 <!-- end row -->
 {{-- <div class="modal fade compose-message " tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="myLargeModalLabel">Compose Massage
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
        </button>
      </div>
      <div class="modal-body">
        <form  id="demo-form" action="{{route('digitizing.quote.message')}}" method="POST" data-parsley-validate enctype="multipart/form-data" >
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
          <input name="order_id" type="text" readonly  value="{{ $patchQuotes->id }}"  class="form-control" id="order_id" >
        </div>
      
        <div class="col-md-6 mt-4">
          <label>Order Name
          </label>
          <input   name="quote_name"  class="form-control" value="{{ $patchQuotes->quote_name }}" id="order_name" placeholder="Enter Order Name" required>
          @if ($errors->has('quote_name'))
          <span class="error">{{ $errors->first('quote_name') }}
          </span>
          @endif   
        </div>
        <div class="col-md-6 mt-4">
          <label>Width
          </label>
          <input   name="width"  class="form-control" value="{{ $patchQuotes->width }}" id="width" placeholder="Enter Width" required>
          @if ($errors->has('width'))
          <span class="error">{{ $errors->first('width') }}
          </span>
          @endif   
        </div>
        <div class="col-md-6 mt-4">
          <label>height
          </label>
          <input   name="height"  class="form-control" value="{{ $patchQuotes->height }}" id="height" placeholder="Enter Height" required>
          @if ($errors->has('height'))
          <span class="error">{{ $errors->first('height') }}
          </span>
          @endif   
        </div>
        <div class="col-md-6 mt-4">
          <label>Quote Placement
          </label>
          <input   name="quote_placement"  class="form-control" value="{{ $patchQuotes->quote_placement }}" id="placement" placeholder="Enter Placement" required>
          @if ($errors->has('quote_placement'))
          <span class="error">{{ $errors->first('quote_placement') }}
          </span>
          @endif   
        </div>
        <div class="col-md-6 mt-4">
          <label>Order Fabric
          </label>
            <input   name="order_fabric"  class="form-control" id="format" value="{{ $patchQuotes->order_fabric }}"  placeholder="Enter Formate" required>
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
              value="1">Pending
            </option>
            <option  
                value="3">InProgress
            </option>
            <option 
                value="2">Completed
            </option>
            <option 
                value="4">Cenceled
        </option>
          </select>
        </div>
        <div class="col-md-6 mt-4">
        </div>
        <div class="col-lg-12 mt-4">
          <label>Instruction
          </label>
          <textarea  name="instruction"  class="form-control"  id="instruction" placeholder="Enter Instruction" required>{{ $patchQuotes->instruction }}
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
</div> --}}
  <div class="modal fade send-to-client " tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myLargeModalLabel">Patches Quote  => Send To Cliend
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
          </button>
        </div>

        <div class="modal-body">
          <form  id="demo-form" action="{{route('patches.quote.client')}}" method="POST" data-parsley-validate enctype="multipart/form-data" >
            @csrf
            {{-- <div class="col-md-12">
          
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
          </div> --}}
          {{-- <div class="col-md-12 mt-4">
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
          </div> --}}
            <div class="form-row">     
          
          <div class="col-lg-6 mt-4">
            <label>Quote Number
            </label>
            <input name="order_id" type="text" readonly  value="{{ $patchQuotes->id }}"  class="form-control" id="order_id" >
          </div>
        
          <div class="col-md-6 mt-4">
            <label>Quote Name
            </label>
            <input   name="patches_quote"  class="form-control" value="{{ $patchQuotes->patches_quote }}" id="order_name" placeholder="Enter Order Name" required>
            @if ($errors->has('patches_quote'))
            <span class="error">{{ $errors->first('patches_quote') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Width
            </label>
            <input   name="width"  class="form-control" value="{{ $patchQuotes->width }}" id="width" placeholder="Enter Width" required>
            @if ($errors->has('width'))
            <span class="error">{{ $errors->first('width') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>height
            </label>
            <input   name="height"  class="form-control" value="{{ $patchQuotes->height }}" id="height" placeholder="Enter Height" required>
            @if ($errors->has('height'))
            <span class="error">{{ $errors->first('height') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Embroidered
            </label>
            <input   name="embroidered"  class="form-control" value="{{ $patchQuotes->embroidered }}" id="embroidered" placeholder="Enter Embroidered" required>
            @if ($errors->has('embroidered'))
            <span class="error">{{ $errors->first('embroidered') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Iron
            </label>
            <input   name="iron"  class="form-control" value="{{ $patchQuotes->iron }}" id="embroidered" placeholder="Enter Embroidered" required>
            @if ($errors->has('iron'))
            <span class="error">{{ $errors->first('iron') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Quantity
            </label>
              <input   name="quantity"  class="form-control" id="format" value="{{ $patchQuotes->quantity }}"  placeholder="Enter Quantity" required>
            @if ($errors->has('quantity'))
              <span class="error">{{ $errors->first('quantity') }}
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
                value="1">Pending
              </option>
              <option  
                  value="3">InProgress
              </option>
              <option 
                  value="2">Completed
              </option>
              <option 
                  value="4">Cenceled
          </option>
            </select>
            @if ($errors->has('status'))
            <span class="error">{{ $errors->first('status') }}
            </span>
          @endif
          </div>
          <div class="col-md-6 mt-4">
          </div>
          <div class="col-lg-12 mt-4">
            <label>Instruction
            </label>
            <textarea  name="instruction"  class="form-control"  id="instruction" placeholder="Enter Instruction" required>{{ $patchQuotes->instruction }}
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
</div>
<!-- content -->

@endsection

@section('rightsidebar')
@parent
@endsection
@section('bottom-mid-scripts')
<script src="{{ url('') }}/plugins/peity/jquery.peity.min.js"></script>
<!-- jQuery  -->
<script src="{{ url('') }}/plugins/waypoints/lib/jquery.waypoints.min.js"></script>
<script src="{{ url('') }}/plugins/counterup/jquery.counterup.min.js"></script>

<script src="{{ url('') }}/plugins/morris/morris.min.js"></script>
<script src="{{ url('') }}/plugins/raphael/raphael-min.js"></script>

<script src="{{ url('') }}/plugins/jquery-knob/jquery.knob.js"></script>

<script src="{{ url('') }}/assets/pages/jquery.dashboard.js"></script>
@endsection

@section('bottom-bot-scripts')
<script type="text/javascript">
  jQuery(document).ready(function ($) {
    $('.counter').counterUp({
      delay: 100,
      time: 1200
    });

    $(".knob").knob();

  });

</script>
@endsection
