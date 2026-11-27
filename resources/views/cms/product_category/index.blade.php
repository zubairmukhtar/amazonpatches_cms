@extends('cms.layouts.masterpage')

@section('title', 'Product Category')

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
              <i class="fa fa-home"></i>
            </a>
          </li>
          <li class="breadcrumb-item">
            <a href="#">E-Commerce</a>
          </li>
          <li class="breadcrumb-item active">Product Category</li>
        </ol>
      </div>
    </div>
    <div class="portlet">
      <div class="portlet-heading bg-light-theme">
        <h3 class="portlet-title">
          <i class="ti-sharethis mr-2"></i> Product Category</h3>
        <div class="portlet-widgets">
          @if ( $permissions == "is_admin" || in_array( 'add', $permissions ) )
            <a href="{{route('category.create')}}">
              <button class="btn btn-white btn-custom-white btn-custom btn-rounded waves-effect" type="button">
                <i class="fa fa-plus"></i> Add Category</button>
            </a>
          @endif
        </div>
        <div class="clearfix"></div>
      </div>
      <div id="bg-primary1" class="panel-collapse collapse show">
        <div class="portlet-body">
          <div class="custom_datatable">
            <ul >
              @foreach ($webMenus as $menu)
              @if($menu->parent_id == 0)
              <hr>
              <li><strong>{{ $menu->name }}</strong>
                {{-- @if ( $permissions == "is_admin" || in_array( 'edit', $permissions ) )
                  <a href="{{ route('category.edit',$menu->id) }}" class="text-info p-1" data-original-title="Edit"  title="" data-placement="top" data-toggle="tooltip">
                      <i class="fas fa-edit"></i>
                  </a>
                @endif --}}
                @if ( $permissions == "is_admin" || in_array( 'delete', $permissions ) )
                  <a href="javascript:;" class="delete text-danger p-2" data-original-title="Delete" title="" data-placement="top" data-toggle="tooltip" data-id="{{ $menu->id }}">
                      <i class="fas fa-trash-alt"></i>
                  </a>
                @endif
                @if ( $permissions == "is_admin" || in_array( 'status', $permissions ) )
                <input class="status" type="checkbox" data-plugin="switchery" data-color="#005CA3" data-size="small" {{ $menu->status == 1 ? "checked" : "" }} value="{{$menu->id}}" >
                @endif
                <ul>
                  @foreach ($menu->children as $subMenu)
                  <li>{{ $subMenu->name }}
                    @if ( $permissions == "is_admin" || in_array( 'edit', $permissions ) )
                        <a href="{{ route('category.edit',$subMenu->id) }}" class="text-info p-1" data-original-title="Edit"  title="" data-placement="top" data-toggle="tooltip">
                            <i class="fas fa-edit"></i>
                        </a>
                    @endif
                    @if ( $permissions == "is_admin" || in_array( 'delete', $permissions ) )
                        <a href="javascript:;" class="delete text-danger p-2" data-original-title="Delete" title="" data-placement="top" data-toggle="tooltip" data-id="{{ $subMenu->id }}">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    @endif
                    @if ( $permissions == "is_admin" || in_array( 'status', $permissions ) )
                    <input class="status" type="checkbox" data-plugin="switchery" data-color="#005CA3" data-size="small" {{ $subMenu->status == 1 ? "checked" : "" }} value="{{$subMenu->id}}">
                    @endif
                  </li>
                  @endforeach
                  
                </ul>
              </li>
              @endif
              @endforeach
              </ul>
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
@endsection

@section('bottom-bot-scripts')
<script type="text/javascript">
  $(document).ready(function () {


    $('.status').change(function () {

          var $this = $(this);
          var id = $this.val();
          var status = this.checked;
           
          if (status) {
            status = 1;
          } else {
            status = 0;
          }

          axios
            .post('{{route("category.status")}}', {
              _token: '{{csrf_token()}}',
              _method: 'patch',
              id: id,
              status: status,
            })
            .then(function (responsive) {
              console.log(responsive);
              window.location.reload();

            })
            .catch(function (error) {
              console.log(error);
            });
        });

    $('.delete').click(function () {
          var deleteId = $(this).data('id');
          var $this = $(this);
          swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4fa7f3',
            cancelButtonColor: '#d57171',
            confirmButtonText: 'Yes, delete it!'
          }).then(function (result) {
            if (result.value) {
            axios
              .post('{{route("category.destroy")}}', {
                _method: 'delete',
                _token: '{{csrf_token()}}',
                id: deleteId,
              })
              .then(function (response) {
                console.log(response);

                swal(
                  'Deleted!',
                  'Your Product Category has been deleted.',
                  'success'
                )
                window.location.reload();

              })
              .catch(function (error) {
                console.log(error);
                swal(
                  'Failed!',
                  error.response.data.error,
                  'error'
                )
              });
            }
          })
        });

  });

</script>
@endsection
