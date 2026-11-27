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
          <h4 class="header-title mb-3">Order Details
          </h4>
          <div class="row">
            <div class="col-lg-6">
              <div class="mb-4">
                <h5 class="mt-0">Order ID:
                </h5>
                <p>#{{$vectors->id}}
                </p>
              </div>
            </div>
          </div>
          <div class="track-order-list">
            <ul class="list-unstyled">
              <li class="completed">
                <h5 class="mt-0 mb-1">Order Recieved
                </h5>
                <p class="text-muted">{{$vectors->created_at}} 
                </p>
              </li>
              <li class="completed">
                <h5 class="mt-0 mb-1">Urgent
                </h5>
                <p class="text-muted">{{$vectors->urgent ?? 'OFF'}}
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
          <h4 class="header-title mb-3">Items from Order #<span id="order_id">{{$vectors->id}}</span>
          </h4>
          <div class="col-md-12">
            <div class="portlet-widgets mt-2">
              <a class="btn btn-dark waves-effect waves-light pull-right text-white"  onclick="window.history.back(1)">
                Go back
              </a>  
              {{-- <a  href="#" class="btn btn-primary text btn-lg text-white mt-5"  data-toggle="modal" data-target=".bs-example-modal-lg" >Send To Client
              </a>          --}}
            </div>
          </div>
          <br>
          <br>
          <div class="table-responsive">
            <table class="table table-bordered table-centered mb-0">
              <thead class="thead-light">
                <tr>
                  <th>Order Name
                  </th>
                  <th>Width
                  </th>
                  <th>Height
                  </th>
                  <th>Color Type
                  </th>
                  <th>Order Type
                  </th>
                  <th>Order fabric
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td id="vector_name" >{{$vectors->vector_name}}
                  </td>
                  <td id="width">{{$vectors->width}}
                  </td>
                  <td id="height">{{$vectors->height}}
                  </td>
                  <td id="color_type">{{$vectors->color}}
                  </td>
                  <td id="order_type">{{$vectors->order}}
                  </td>
                  <td id="order_fabric">{{$vectors->order_fabric}}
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
                  <th>Download client Files
                  </th>
                  <th>Instruction
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                  <a  href="#" class="btn btn-dark text btn-lg text-white" data-toggle="modal" data-target=".compose-message" >Compose Message
                  </a>
                  </td>
                  <td>
                    <a href="{{ route('vector.downloads',$vectors->id) }}"  class="btn btn-warning">Download client Files
                  </td>
                  <td id="instruction">{{$vectors->instruction}}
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
@if(count($vectors->vectorOrderRevision) > 0)
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title mb-3">Digitizing Order Revisions
        </h4>
        <table class="table table-bordered ">
          <thead class="thead-dark">
            <tr>
              <th scope="col">S No</th>
              <th scope="col">Order Number</th>
              <th scope="col">Name</th>
              <th scope="col">Width</th>
              <th scope="col">Height</th>
              <th scope="col">Order Type	</th>
              <th scope="col">Color Type	</th>
              <th scope="col">Order Fabric</th>
              <th scope="col">Urgent</th>

              <th scope="col">Instruction </th>
              <th>Status</th>
              <th scope="col">Downloads Revision Files </th>


            </tr>
          </thead>
          <tbody>
              @php
                $a= 0;
              @endphp
            @foreach ($vectors->vectorOrderRevision as $value)
              @php
                $a++;
              @endphp
            <tr>
              <td>{{ $a }}</td>
              <td>{{ $value->vector_order_id }}</td>
              <td>{{ $value->vector_name }}</td>

              <td>{{ $value->width }}</td>
              <td>{{ $value->height }}</td>
              <td>{{ $value->order }}</td>
              <td>{{ $value->color }}</td>
              <td>{{ $value->order_fabric }}</td>
              <td>{{ $value->urgent }}</td>
              <td>{{ $value->instruction	 }}</td>

              <td class="">   
                @if($vectors->status == 0)
                   <span class="btn btn-info btn-xs text-center">Pending</span>
                @elseif($vectors->status == 1 )
                   <span class="btn btn-primary btn-xs text-center">InProgress</span>
                @elseif($vectors->status == 2 )
                   <span class="btn btn-success btn-xs text-center">Completed</span>
                @elseif($vectors->status == 3 )
                   <span class="btn btn-danger btn-xs text-center">Cancled</span>
                @endif
               </td> 
              <td><a href="{{ route('vector.downloads.revision',$value->id) }}"  class="btn btn-warning">Downloads</a></td>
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
                <td>{{$vectors->users->first_name}} {{$vectors->users->last_name}}
                </td>
              </tr>
              <tr>
                <td class="design">Email
                </td>
                <td>{{$vectors->users->email}}
                </td>
              </tr>
              <tr>
                <td class="design">Phone
                </td>
                <td>{{$vectors->users->phone}}
                </td>
              </tr>
              <tr>
                <td class="design">Company name
                </td>
                <td>{{$vectors->users->company_name}}
                </td>
              </tr>
              <tr>
                <td class="design">Country
                </td>
                <td>{{$vectors->users->Country}}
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
            <select class="form-control" name="users" required>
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
                <input type="hidden" name="compose_images" value="1" >
          <div class="col-lg-6 mt-4">
            <label>Order Number
            </label>
            <input name="order_id" type="text" readonly  value="{{ $vectors->id }}"  class="form-control" id="order_id" >
          </div>
        
          <div class="col-md-6 mt-4">
            <label>Order Name
            </label>
            <input   name="vector_name"  class="form-control" value="{{ $vectors->vector_name }}" id="vector_name" placeholder="Enter Order Name" required>
            @if ($errors->has('vector_name'))
            <span class="error">{{ $errors->first('vector_name') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Width
            </label>
            <input   name="width"  class="form-control" value="{{ $vectors->width }}" id="width" placeholder="Enter Width" required>
            @if ($errors->has('width'))
            <span class="error">{{ $errors->first('width') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>height
            </label>
            <input   name="height"  class="form-control" value="{{ $vectors->height }}" id="height" placeholder="Enter Height" required>
            @if ($errors->has('height'))
            <span class="error">{{ $errors->first('height') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>order
            </label>
            <input   name="order_type"  class="form-control" value="{{ $vectors->order }}" id="order_type" placeholder="Enter Order Type" required>
            @if ($errors->has('order_type'))
            <span class="error">{{ $errors->first('order_type') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Format
            </label>
            <input   name="order_fabric"  class="form-control" id="order_fabric" value="{{ $vectors->order_fabric }}"  placeholder="Enter Order Fabric" required>
            @if ($errors->has('order_fabric'))
            <span class="error">{{ $errors->first('order_fabric') }}
            </span>
            @endif
          </div>
          <div class="col-md-6 mt-4">
            <label>Fabric
            </label>
            <input   name="color_type"  class="form-control" value="{{ $vectors->color }}" id="color_type" placeholder="Enter Color" required>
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
            <textarea  name="instruction"  class="form-control"  id="instruction" placeholder="Enter Instruction" required>{{ $vectors->instruction }}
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
<script src="https://parsleyjs.org/dist/parsley.min.js"></script>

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
