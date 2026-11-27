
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
              <a href="#">Manage Customer
              </a>
            </li>
            <li class="breadcrumb-item active">Edit Customer
            </li>
          </ol>
          
        </div>
        
      </div>
      <div class="portlet">
        <div class="portlet-heading bg-light-theme">
          <h3 class="portlet-title">
            <i class="ti-sharethis mr-2">
            </i> Edit Customer Order
          </h3>
         
          <div class="portlet-widgets">
            <div class="portlet-widgets">
              <a href="{{route('customer')}}" class="btn btn-primary">Back</a>
                <br></div>
             </div>
               <div class="clearfix">
          </div>
        </div>
        <div id="bg-primary1" class="panel-collapse collapse show">
          <div class="portlet-body">
            <form method="POST" action="{{route('customer.update',[$webcustomers->id])}}" > 
              @csrf
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>First Name</label>
                      <input type="text" name="first_name" value="{{$webcustomers->first_name}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Last name</label>
                      <input type="text" name="last_name" value="{{$webcustomers->last_name}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>User name	</label>
                      <input type="text" name="username" readonly value="{{$webcustomers->username}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Email</label>
                      <input type="text" name="email" class="form-control" readonly value="{{$webcustomers->email}}" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Phone</label>
                      <input type="text" name="phone" value="{{$webcustomers->phone}}"  class="form-control" >
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Country</label>
                      <input type="text" name="Country" value="{{$webcustomers->Country}}"  class="form-control" >
                    </div>
                  </div>
                 
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Company Name</label>
                      <input type="text" name="company_name" value="{{$webcustomers->company_name}}" class="form-control" >
                    </div>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary  btn-rounded waves-effect col-md-2">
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
  <script src="{{url('')}}/js/sweetalert2.min.js"></script>
  <script src="{{url('')}}/js/jquery.min.js"></script>
  <!-- Required datatable js -->
  <script src="{{url('')}}/js/jquery.dataTables.min.js"></script>
  <script src="{{url('')}}/js/dataTables.bootstrap4.min.js"></script>
  <!-- Buttons examples -->
  <script src="https://cms.horizontech.biz/foap.com.pk/assets/js/axios.min.js"></script>

  @parent
  @endsection
