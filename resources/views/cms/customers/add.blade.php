
  @extends('cms.layouts.masterpage')
  @section('title', 'Dashboard')
  @section('top-styles')
  <!--Morris Chart CSS -->=
  <link rel="stylesheet" href="{{ url('') }}/plugins/morris/morris.css">
  <style>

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
            <li class="breadcrumb-item active">Add Customer
            </li>
          </ol>
        </div>
      </div>
      <div class="portlet">
        <div class="portlet-heading bg-light-theme">
          <h3 class="portlet-title">
            <i class="ti-sharethis mr-2">
            </i>  Customer Add
          </h3>
          <div class="portlet-widgets">
            <div class="portlet-widgets">
              <a href="{{route('customer')}}" class="btn btn-primary">Back
              </a>
              <br>
            </div>
          </div>
          <div class="clearfix">
          </div>
        </div>
        <div id="bg-primary1" class="panel-collapse collapse show">
          <div class="portlet-body">
            <div class="container">
              <div class="row">
                <div class="col-md-12">
                  <div class="panel-group">
                    <div class="panel panel-warning">
                      <div class="panel-body">
                        <form  id="demo-form"  action="{{route('customer.store')}}" method="POST" data-parsley-validate >
                          @csrf
                          <br>
                          <div class="form-row">
                            <div class="col">
                              <label>USERNAME
                              </label>
                              <input type="text" id="username" class="form-control" placeholder="Enter Username" value="{{ old('username') }}" name="username"  required  >
                              @if ($errors->has('username'))
                              <span class="error">{{ $errors->first('username') }}
                              </span>
                              @endif
                            </div>
                            <div class="col">
                              <label>PASSWORD
                              </label>
                              <input type="password"  class="form-control" placeholder="Enter password" value="{{ old('current_password') }}"   name="current_password" required >
                              @if ($errors->has('current_password'))
                              <span class="error">{{ $errors->first('current_password') }}
                              </span>
                              @endif
                            </div>
                          </div>
                          <!--form-row-->
                          <br>
                          <div class="form-row">
                            <div class="col-md-6">
                              <label>Confirm Password
                              </label>
                              <input type="password"  class="form-control" placeholder="Enter confirm password"  value="{{ old('confirm_password') }}" name="confirm_password" required>
                              @if ($errors->has('confirm_password'))
                              <span class="error">{{ $errors->first('confirm_password') }}
                              </span>
                              @endif
                            </div>
                          </div>
                          <!--form-row-->
                          <br>
                          <div class="panel-heading signup-panel" style="color:white;font-size: 20px;margin-left: 0px;"> 
                            <span class="number">2
                            </span> Contact Information
                          </div>
                          <br>
                          <div class="form-row">
                            <div class="col">
                              <label>First Name
                              </label>
                              <input type="text" class="form-control" id="Fname" placeholder="Enter First Name" value="{{ old('first_name') }}"  name="first_name"  required>
                              @if ($errors->has('first_name'))
                              <span class="error">{{ $errors->first('first_name') }}
                              </span>
                              @endif
                            </div>
                            <div class="col">
                              <label>Last Name
                              </label>
                              <input type="text" class="form-control" id="Lname" placeholder="Enter Last Name" value="{{ old('last_name') }}" name="last_name"  required>
                              @if ($errors->has('last_name'))
                              <span class="error">{{ $errors->first('last_name') }}
                              </span>
                              @endif
                            </div>
                          </div>
                          <!--form-row-->
                          <br>
                          <div class="form-row">
                            <div class="col">
                              <label>Company Name
                              </label>
                              <input type="text" class="form-control" id="Cname" placeholder="Enter Company Name" value="{{ old('company_name') }}" name="company_name"  required>
                              @if ($errors->has('company_name'))
                              <span class="error">{{ $errors->first('company_name') }}
                              </span>
                              @endif
                            </div>
                            <div class="col">
                              <label>Phone
                              </label>
                              <input type="text" class="form-control" id="Phone" placeholder="Enter Phone" value="{{ old('phone') }}" name="phone"  required>
                              @if ($errors->has('phone'))
                              <span class="error">{{ $errors->first('phone') }}
                              </span>
                              @endif
                            </div>
                            <br>
                          </div>
                          <!--form-row-->
                          <br>
                          <div class="form-row">
                            <div class="col">
                              <label>Email
                              </label>
                              <input type="email" class="form-control" id="form_email" placeholder="Enter Email" value="{{ old('email') }}" name="email" required>
                              <span class="error_form" id="email_error_message">
                              </span>
                              @if ($errors->has('email'))
                              <span class="error">{{ $errors->first('email') }}</span>
                              @endif
                            </div>
                            <div class="col">
                              <label>Country
                              </label>
                              <select class="form-control" name="Country"  required>
                                <option value="{{ old('Country') }}" >Select Country
                                </option>
                                <option value="UnitedStates">United States
                                </option>
                                <option value="Australia">Australia
                                </option>
                                <option value="Italy">Italy
                                </option>
                                <option value="Puerto Rico">Puerto Rico
                                </option>
                                <option value="Switzerland">Switzerland
                                </option>
                                <option value="United Kingdom">United Kingdom
                                </option>
                                <option value="Zimbabwe">Zimbabwe
                                </option>
                                <option value="Zimbabwe">France
                                </option>
                                <option value="Canada">Canada
                                </option>
                                <option value="Germany">Germany
                                </option>
                                <option value="Jamaica">Jamaica
                                </option>
                                <option value="Bahamas">Bahamas
                                </option>
                                <option value="South Africa">South Africa
                                </option>
                              </select>
                              @if ($errors->has('Country'))
                              <span class="error">{{ $errors->first('Country') }}
                              </span>
                              @endif
                            </div>
                          </div>
                          <!--form-row-->
                          <br>
                          <div class="form-group">
                            <input type="submit" name="btnsubmit" class="btn btn-primary  col-md-2" id="signup-btn" value="Register Now">
                          </div>
                        </form>
                        <br>
                        <br>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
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
