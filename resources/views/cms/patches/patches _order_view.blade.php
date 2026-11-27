@extends('cms.layouts.masterpage')
@section('title', 'Dashboard')
@section('top-styles')
<!--Morris Chart CSS -->
<link rel="stylesheet" href="{{ url('') }}/plugins/morris/morris.css">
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
  <!-- end page title -->
  <div class="row">
    <div class="col-lg-3">
      <div class="card">
        <div class="card-body">
          <h4 class="header-title mb-3"> Order Details 
          </h4>
          <div class="row">
            <div class="col-lg-6">
              <div class="mb-4">
                <h5 class="mt-0">Order ID:
                </h5>
                <p>#<span id="order_id"> AP_{{$patches->id}}</span>
                </p>
              </div>
            </div>
          </div>
          <div class="track-order-list">
            <ul class="list-unstyled">
              <li class="completed">
                <h5 class="mt-0 mb-1">Order Recieved
                </h5>
                <p class="text-muted">{{$patches->created_at}} 
                </p>
              </li>
              {{-- <li class="completed">
                <h5 class="mt-0 mb-1">Urgent
                </h5>
                <p class="text-muted">{{$patches->urgent ?? 'OFF'}}
                </p>
              </li> --}}
            </ul>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-lg-9">
      <div class="card">
        
        <div class="card-body">
         
          <div class="table-responsive">
            <div class="btn-group pull-right ">
              <button class="btn btn-dark waves-effect waves-light" type="button" onclick="window.history.back(1)">
                Go back
              </button>
            </div>
            <table class="table table-bordered table-centered mt-5">
              <thead class="thead-light">
                <tr>
                  <th>Order Name
                  </th>
                  <th>Width
                  </th>
                  <th>Height
                  </th>
                  <th>Order Type
                  </th>
                 
                  <th>Quantity
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td id="patches_name" >{{$patches->name}}
                  </td>
                  <td id="width">{{$patches->width}}
                  </td>
                  <td id="height">{{$patches->height}}
                  </td>
                  <td id="embroidered">{{$patches->embroidered}}
                  </td>
                
                  <td id="quantity">{{$patches->quantity}}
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
                  <th>Downloads CLient Files 
                  </th>
                  <th>Instruction
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                <tr>
                  <td>
                    <a  href="#" class="btn btn-dark text btn-lg text-white" data-toggle="modal" data-target=".compose-message" >Compose Message
                    </a> 
                  </td>
                  <td>
                    <a href="{{ route('downloads.patch',$patches->id) }}"  class="btn btn-warning">Download client Files
                  </td>
                  <td id="instruction">{{$patches->instruction}}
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

</br>
@if(count($patches->patchesOrderRevision) > 0)
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title mb-3">Patches Order Revisions
        </h4>
        <table class="table table-bordered ">
          <thead class="thead-dark">
            <tr>
              <th scope="col">S No</th>
              <th scope="col">Order Number</th>
              <th scope="col">Name</th>
              <th scope="col">Width</th>
              <th scope="col">Height</th>
              <th scope="col">Recieved Date</th>
              <th scope="col">Embroidered</th>
              <th scope="col">Quantity (Qty)</th>

              <th scope="col">Instruction </th>

              <th scope="col">Downloads Revision Files </th>


            </tr>
          </thead>
          <tbody>
              @php
                $a= 0;
              @endphp
            @foreach ($patches->patchesOrderRevision as $value)
              @php
                $a++;
              @endphp
            <tr>
              <td>{{ $a }}</td>
              <td>{{ $patches->id }}</td>
              <td>{{ $value->name }}</td>

              <td>{{ $value->width }}</td>
              <td>{{ $value->height }}</td>
              @php
              $date=$value->created_at;
              $newDate = date("d-M-Y (H:m A)", strtotime( $date));
              @endphp
              <td>{{ $newDate }}</td>

              <td>{{ $value->embroidered }}</td>
              <td>{{ $value->iron }}</td>
              <td>{{ $value->quantity }}</td>
              <td>{{ $value->instruction	 }}</td>

              {{-- <td><a href="{{ route('patches.downloads.revision',$value->id) }}"  class="btn btn-warning">Downloads</a></td> --}}
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    
  </div> 
  <!-- end col -->
</div>
@endif
<br>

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
                <td>{{$patches->users->first_name}} {{$patches->users->last_name}}
                </td>
              </tr>
              <tr>
                <td class="design">Email
                </td>
                <td>{{$patches->users->email}}
                </td>
              </tr>
              <tr>
                <td class="design">Phone
                </td>
                <td>{{$patches->users->phone}}
                </td>
              </tr>
              {{-- <tr>
                <td class="design">Company name
                </td>
                <td>{{$patches->users->company_name}}
                </td>
              </tr>
              <tr>
                <td class="design">Country
                </td>
                <td>{{$patches->users->Country}}
                </td>     
              </tr> --}}
            </tbody>
          </table>
        </div>
      </div>
    </div> 
    <!-- end col -->
  </div>
  <!-- end row -->

  <div class="modal fade compose-message" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myLargeModalLabel">Compose Patches Massage
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
          </button>
        </div>
        <div class="modal-body">
          <form  id="demo-form" action="{{route('patches.send')}}" method="POST" data-parsley-validate  enctype="multipart/form-data">
            @csrf
            <br>
            <div class="form-row"> 
              <label>Multi Gallery
                <span class="text-danger">*</span>
            </label>    
              <media-gallery-handeler
                  name="file_upload" 
                  :multi="true"
                  :required="true"
                  height="200">
              </media-gallery-handeler>
            <div class="col-md-6 mt-4">
              <label>Users
              </label>
              <select class="form-control" name="users"      required>
                <option  value=""  selected >please select
                </option>
                @foreach($users as $key => $value)
                <option value="{{$value->id}}">{{$value->name}}
                </option>
                @endforeach
              </select>
              <span >
              </span>
              </span>    
            </div>
          <div class="col-lg-6 mt-4">
            <label>Order Number
            </label>
            <input name="order_id" type="text" readonly  value="{{ $patches->id }}"  class="form-control" id="order_id" >
          </div>
       
          <input type="hidden" name="compose_images" value="1" >
          <div class="col-md-6 mt-4">
            <label>Order Name
            </label>
            <input  name="patches_name"  class="form-control" value="{{ $patches->name }}" id="vector_name" placeholder="Enter Order Name" required>
            @if ($errors->has('patches_name'))
            <span class="error">{{ $errors->first('patches_name') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Width
            </label>
            <input   name="width"  class="form-control" value="{{ $patches->width }}" id="width" placeholder="Enter Width" required>
            @if ($errors->has('width'))
            <span class="error">{{ $errors->first('width') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>height
            </label>
            <input   name="height"  class="form-control" value="{{ $patches->height }}" id="height" placeholder="Enter Height" required>
            @if ($errors->has('height'))
            <span class="error">{{ $errors->first('height') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Order Type
            </label>
            <input   name="embroidered"  class="form-control" value="{{ $patches->embroidered }}" id="embroidered" placeholder="Enter Embroidered" required>
            @if ($errors->has('embroidered'))
            <span class="error">{{ $errors->first('embroidered') }}
            </span>
            @endif   
          </div>
          {{-- <div class="col-md-6 mt-4">
            <label>Order Type
            </label>
            <input   name="iron"  class="form-control" id="iron" value="{{ $patches->iron }}"  placeholder="Enter Iron" required>
            @if ($errors->has('iron'))
            <span class="error">{{ $errors->first('iron') }}
            </span>
            @endif
          </div> --}}
          {{-- <div class="col-md-6 mt-4">
            <label>Order Fabric
            </label>
            <input   name="quantity"  class="form-control" value="{{ $patches->quantity }}" id="quantity" placeholder="Enter Quantity" required>
            @if ($errors->has('quantity'))
            <span class="error">{{ $errors->first('quantity') }}
            </span>
            @endif   
          </div> --}}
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
            <textarea  name="instruction"  class="form-control"  id="instruction" placeholder="Enter Instruction" required>{{ $patches->instruction }}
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
<script src="{{ url('') }}/plugins/peity/jquery.peity.min.js">
</script>
<script src="https://parsleyjs.org/dist/parsley.min.js"></script>

<!-- jQuery  -->
<script src="{{ url('') }}/plugins/waypoints/lib/jquery.waypoints.min.js">
</script>
<script src="{{ url('') }}/plugins/counterup/jquery.counterup.min.js">
</script>
<script src="{{ url('') }}/plugins/morris/morris.min.js">
</script>
<script src="{{ url('') }}/plugins/raphael/raphael-min.js">
</script>
<script src="{{ url('') }}/plugins/jquery-knob/jquery.knob.js">
</script>
<script src="{{ url('') }}/assets/pages/jquery.dashboard.js">
</script>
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
