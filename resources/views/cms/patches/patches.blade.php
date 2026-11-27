@extends('cms.layouts.masterpage')

@section('title', 'Networks')

@section('top-styles')
<!-- Plugins css-->
<link href="{{url('')}}/plugins/switchery/css/switchery.min.css" rel="stylesheet" />

<!-- DataTables -->
<link href="{{url('')}}/plugins/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{url('')}}/plugins/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<!-- Responsive datatable examples -->
<link href="{{url('')}}/plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />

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
            <a href="#">Order Management
            </a>
          </li>
          <li class="breadcrumb-item active">Patches Order
          </li>
        </ol>
      </div>
    </div>
    <div class="portlet">
      <div class="portlet-heading bg-light-theme">
        <h3 class="portlet-title">
          <i class="ti-sharethis mr-2">
          </i> Patches Order
        </h3>
        @if ( $permissions == "is_admin" || in_array( 'delete', $permissions ) )
        <div class="portlet-widgets">
          <button  class="btn btn-white waves-effect btn-rounded" id="massdelete" ><span class="btn-label"><i class="fa fa-trash"></i></span>Delete All 
          </button>
        </div>
        @endif
        <div class="clearfix">
        </div>
      </div>
      <div id="bg-primary1" class="panel-collapse collapse show">
        <div class="portlet-body">
          <div class="custom_datatable">
            <table id="datatable" class="table table-bordered table-striped" width="100%" cellspacing="0" cellpadding="0">
              <thead>
                <tr>
                  <th class="no-sort text-center" width="2%">
                    @if ( $permissions == "is_admin" || in_array( 'delete', $permissions ) )
                    <input type="checkbox" class="multiselect" >
                    @endif
                  </th>
                  <th class="no-sort text-center" width="5%">S.No
                  </th>
                  <th > Order Number
                  </th>
                  <th > Order Price
                  </th>
                  <th >Patches Order
                  </th>
                  <th > Customer Name
                  </th>
                  <th >Order status
                  </th>
                  <th >Payment status
                  </th>
                  @if ($count > 0)
                  <th class="no-sort text-center" width="20%">Actions
                  </th>
                  @endif
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>

    </div>
    <!-- end row -->

 <!-- Modal -->
 <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title " id="exampleModalLongTitle">Patches Order Price</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('patchecs.price')}}" method="POST" >
        @csrf
        <div class="modal-body">
            <input type="hidden" name="order_id" id="order_id" >
          <label>Order Price</label>
            <input type="text" name="order_price" class="form-control"  placeholder="Enter Order Price"  required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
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
  @parent
@endsection

@section('bottom-mid-scripts')
<script src="{{url('')}}/plugins/switchery/js/switchery.min.js"></script>

<!-- Required datatable js -->
<script src="{{url('')}}/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{url('')}}/plugins/datatables/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="{{url('')}}/plugins/datatables/dataTables.buttons.min.js"></script>
<script src="{{url('')}}/plugins/datatables/buttons.bootstrap4.min.js"></script>
<!-- Responsive examples -->
<script src="{{url('')}}/plugins/datatables/dataTables.responsive.min.js"></script>
<script src="{{url('')}}/plugins/datatables/responsive.bootstrap4.min.js"></script>
<script src="{{ url('') }}/plugins/moment/moment.js"></script>
@endsection

@section('bottom-bot-scripts')
@include('cms.patches.includes.patches-js')

@endsection
