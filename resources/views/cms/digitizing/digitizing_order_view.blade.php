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
                <p>#{{$digitizings->id}}
                </p>
              </div>
            </div>
          </div>
          <div class="track-order-list">
            <ul class="list-unstyled">
              <li class="completed">
                <h5 class="mt-0 mb-1">Order Recieved
                </h5>
                <p class="text-muted">{{$digitizings->created_at}} 
                </p>
              </li>
              <li class="completed">
                <h5 class="mt-0 mb-1">Urgent
                </h5>
                <p class="text-muted">{{$digitizings->urgent ?? 'OFF'}}
                </p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-9">
      <div class="card">
        <div class="col-md-12">
          <div class="portlet-widgets mt-2">
            <a class="btn btn-dark waves-effect waves-light pull-right text-white"  onclick="window.history.back(1)">
              Go back
            </a>  
            {{-- <a  href="#" class="btn btn-primary text btn-lg text-white mt-5"  data-toggle="modal" data-target=".bs-example-modal-lg" >Send To Client
            </a>          --}}
          </div>
        </div>
        <div class="card-body">
          <h4 class="header-title mb-3" >Items from Order #<span id="order_id">{{$digitizings->id}}</span>
          </h4>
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
                  <td  id="order_name">{{$digitizings->order_name}}
                  </td>
                  <td id="width">{{$digitizings->width}}
                  </td>
                  <td id="height">{{$digitizings->height}}
                  </td>
                  <td id="placement">{{$digitizings->order_placement}}
                  </td>
                  <td id="format">{{$digitizings->required_format}}
                  </td>
                  <td id="fabric">{{$digitizings->order_fabric}}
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
                <tr>
                  <td>
                    <a  href="#" class="btn btn-dark text btn-lg text-white" data-toggle="modal" data-target=".compose-message" >Compose Message
                    </a> 
                  </td>
                  <td>
                    <a href="{{ route('digitizing.downloads',$digitizings->id) }}"  class="btn btn-warning">Download client Files</a>
                  </td>
                  <td id="instruction">{{$digitizings->instruction}}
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
  @if(count($digitizings->digitizingOrderRivising) > 0)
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
                <th scope="col">Order Placement</th>
                <th scope="col">Required Format</th>
                <th scope="col">Order Fabric</th>
                <th scope="col">Urgent</th>

                <th scope="col">Instruction </th>
                <th scope="col">Downloads Revision Files </th>


              </tr>
            </thead>
            <tbody>
                @php
                  $a= 0;
                @endphp
              @foreach ($digitizings->digitizingOrderRivising as $value)
                @php
                  $a++;
                @endphp
              <tr>
                <td>{{ $a }}</td>
                <td>{{ $digitizings->id }}</td>
                <td>{{ $value->order_name }}</td>

                <td>{{ $value->width }}</td>
                <td>{{ $value->height }}</td>
                <td>{{ $value->order_placement }}</td>
                <td>{{ $value->required_format }}</td>
                <td>{{ $value->order_fabric }}</td>
                <td>{{ $value->urgent }}</td>

                <td>{{ $value->instruction	 }}</td>
                <td><a href="{{ route('digitizing.revising.downloads',$value->id) }}"  class="btn btn-warning">Downloads</a></td>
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
                <td>{{optional($digitizings->users)->first_name}} {{optional($digitizings->users)->last_name}}
                </td>
              </tr>
              <tr>
                <td class="design">Email
                </td>
                <td>{{optional($digitizings->users)->email}}
                </td>
              </tr>
              <tr>
                <td class="design">Phone
                </td>
                <td>{{optional($digitizings->users)->phone}}
                </td>
              </tr>
              <tr>
                <td class="design">Company name
                </td>
                <td>{{optional($digitizings->users)->company_name}}
                </td>
              </tr>
              <tr>
                <td class="design">Country
                </td>
                <td>{{optional($digitizings->users)->country}}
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
          <form  id="demo-form" action="{{route('digitizing.send')}}" method="POST" data-parsley-validate enctype="multipart/form-data" >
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
            <input name="order_id" type="text" readonly  value="{{ $digitizings->id }}"  class="form-control" id="order_id" >
          </div>
        
          <div class="col-md-6 mt-4">
            <label>Order Name
            </label>
            <input   name="order_name"  class="form-control" value="{{ $digitizings->order_name }}" id="order_name" placeholder="Enter Order Name" required>
            @if ($errors->has('order_name'))
            <span class="error">{{ $errors->first('order_name') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Width
            </label>
            <input   name="width"  class="form-control" value="{{ $digitizings->width }}" id="width" placeholder="Enter Width" required>
            @if ($errors->has('width'))
            <span class="error">{{ $errors->first('width') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>height
            </label>
            <input   name="height"  class="form-control" value="{{ $digitizings->height }}" id="height" placeholder="Enter Height" required>
            @if ($errors->has('height'))
            <span class="error">{{ $errors->first('height') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Placement
            </label>
            <input   name="placement"  class="form-control" value="{{ $digitizings->order_placement }}" id="placement" placeholder="Enter Placement" required>
            @if ($errors->has('placement'))
            <span class="error">{{ $errors->first('placement') }}
            </span>
            @endif   
          </div>
          <div class="col-md-6 mt-4">
            <label>Format
            </label>
            <input   name="format"  class="form-control" id="format" value="{{ $digitizings->required_format }}"  placeholder="Enter Formate" required>
            @if ($errors->has('format'))
            <span class="error">{{ $errors->first('format') }}
            </span>
            @endif
          </div>
          <div class="col-md-6 mt-4">
            <label>Fabric
            </label>
            <input   name="fabric"  class="form-control" value="{{ $digitizings->order_fabric }}" id="fabric" placeholder="Enter Fabric" required>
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
            <textarea  name="instruction"  class="form-control"  id="instruction" placeholder="Enter Instruction" required>{{ $digitizings->instruction }}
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
<script src="{{ url('') }}/js/vendor.min.js"></script>
@endsection
@section('bottom-bot-scripts')
<script src="https://parsleyjs.org/dist/parsley.min.js"></script>
<script>

</script>
@endsection
