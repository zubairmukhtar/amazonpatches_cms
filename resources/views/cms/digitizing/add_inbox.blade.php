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
          
            <form  id="demo-form" action="{{route('index.send')}}" method="POST" data-parsley-validate >
              @csrf
              <br>
              <div class="form-row">
              
                  <div class="col-lg-6 mt-4">
                    <label>Select Order Name
                    </label>
                    <select  class="form-control orderId" required id="digitizingOrder">
                      <option selected disabled>Please Select</option>
                      @foreach($digitizingInboxs as  $value)
                      <option  value={{$value->id}}> <span>Order N :- #{{$value->order_id}}</span> / {{$value->order_name}}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-6 mt-4">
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
                  <div class="col-lg-1 mt-4">
                    <label>Order Number
                    </label>
                      <input name="order_id" type="text" readonly  value="0"  class="form-control" id="order_id" >
                  </div>
                  <div class="col-lg-6 mt-4"></div>
                  <div class="col-md-6 mt-4">
                    <label>Order Name
                    </label>
                      <input   name="order_name"  class="form-control" id="order_name" placeholder="Enter Order Name" required>
                       @if ($errors->has('order_name'))
                    <span class="error">{{ $errors->first('order_name') }}
                    </span>
                    @endif   
                  </div>
                  <div class="col-md-6 mt-4">
                    <label>Width
                    </label>
                      <input   name="width"  class="form-control" id="width" placeholder="Enter Width" required>
                       @if ($errors->has('width'))
                    <span class="error">{{ $errors->first('width') }}
                    </span>
                    @endif   
                  </div>
                  <div class="col-md-6 mt-4">
                    <label>height
                    </label>
                      <input   name="height"  class="form-control" id="height" placeholder="Enter Height" required>
                       @if ($errors->has('height'))
                    <span class="error">{{ $errors->first('height') }}
                    </span>
                    @endif   
                  </div>
                  <div class="col-md-6 mt-4">
                    <label>Placement
                    </label>
                      <input   name="placement"  class="form-control" id="placement" placeholder="Enter Placement" required>
                       @if ($errors->has('placement'))
                    <span class="error">{{ $errors->first('placement') }}
                    </span>
                    @endif   
                  </div>
                  <div class="col-md-6 mt-4">
                    <label>Format
                    </label>
                    <input   name="format"  class="form-control" id="format"  placeholder="Enter Formate" required>
                       @if ($errors->has('format'))
                    <span class="error">{{ $errors->first('format') }}
                    </span>
                    @endif
                  </div>
                  <div class="col-md-6 mt-4">
                    <label>Fabric
                    </label>
                      <input   name="fabric"  class="form-control" id="fabric" placeholder="Enter Fabric" required>
                       @if ($errors->has('fabric'))
                    <span class="error">{{ $errors->first('fabric') }}
                    </span>
                    @endif   
                  </div>
                 
                  <div class="col-lg-6 mt-4">
                    <label>file Upload or multiple
                    </label>
                    <input type="file" class="form-control btn btn-warning"    name="file[]" multiple required>
                    </span>
                  </div> 
                  <div class="col-md-6 mt-4">
                    <label>Order Status
                    </label>
                    <select name="status" class="form-control" required>
                      <option selected disabled>Please Select</option>
                  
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
                  <div class="col-md-6 mt-4"></div>
                  <div class="col-lg-12 mt-4">
                    <label>Instruction
                    </label>
                      <textarea  name="instruction"  class="form-control" id="instruction" placeholder="Enter Instruction" required></textarea>
                       @if ($errors->has('instruction'))
                    <span class="error">{{ $errors->first('instruction') }}
                    </span>
                    @endif   
                  </div>
              </div>
              <!--form-row-->
              <div class="form-group">
                <input type="submit"  class="btn btn-primary  col-md-1 mt-3" id="signup-btn" value="Send Message">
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

 $("#digitizingOrder").change(function(){
  let orderId = $(".orderId").val();

  let url = '{{route('message.getOrder')}}';
  axios
.post(url, {
    _token: '{{csrf_token()}}',
    orderId: orderId,
})
.then(function (response) {
    console.log(response.data.order_name);
    $('#order_name').val(response.data.order_name);

     $('#order_id').val(response.data.order_id);
     $('#width').val(response.data.width);
     $('#height').val(response.data.height);
     $('#placement').val(response.data.placement);
     $('#format').val(response.data.format);
     $('#fabric').val(response.data.format);
     $('#instruction').val(response.data.instruction);
});


 });
});
</script>
@parent
@endsection
