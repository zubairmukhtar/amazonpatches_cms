@extends('cms.layouts.masterpage')

@section('title', 'Customer Quote')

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
            <a href="#">Customer Quote
            </a>
          </li>
          <li class="breadcrumb-item active">Digitizing Quote  
          </li>
        </ol>
      </div>
    </div>
    <div class="portlet">
      <div class="portlet-heading bg-light-theme">
        <h3 class="portlet-title">
          <i class="ti-sharethis mr-2">
          </i> Digitizing Quote
        </h3>
       
        <div class="clearfix">
        </div>
      </div>
      <div id="bg-primary1" class="panel-collapse collapse show">
        <div class="portlet-body">
          <div class="custom_datatable">
            <table id="datatable" class="table table-bordered table-striped" width="100%" cellspacing="0" cellpadding="0">
              <thead>
                <tr>
                  
      
                  <th class="no-sort text-center" width="5%">S.No
                  </th>
                  <th >Digitizing Quote
                  </th>
                  @if($count > 0)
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

<script type="text/javascript">
    $(document).ready(function () {
    
        var table = $('#datatable').DataTable({
          processing: true,
          serverSide: true,
          ajax:'{{route("digitizing.quote.datatable")}}',
          "columns": [
            { "data": "id", "defaultContent": "" },
            { "data": "quote_name", "defaultContent": "" },
            @if($count > 0)
            { "data": "id", "defaultContent": "" },
            @endif
                  ],
          "columnDefs": [{
            "targets": 'no-sort',
            "orderable": false,
          },
          {
            "targets": 0,
            "render": function (data, type, row, meta) {
              return meta.row + 1;
            },
          },
          {
            "targets": 1,
            "render": function (data, type, row, meta) {
              return data;
            },
          },
       
                {
            "targets": -1,
            "render": function (data, type, row, meta) {   
              var view = '{{route("digitizing.quote.show",[":id"])}}';
              view = view.replace(':id', data);
              return `
           

              @if ( $permissions == "is_admin" || in_array( 'show', $permissions ) )
              <a href="` + view + `" class="text-info p-1" data-original-title="View"  title="View Order" data-placement="top" data-toggle="tooltip">
              <i class="fa fa-eye"></i></a>
              @endif
              @if ( $permissions == "is_admin" || in_array( 'delete', $permissions ) )
                <a href="javascript:;" class="delete text-danger p-2" data-original-title="Delete" title="" data-placement="top" data-toggle="tooltip" data-id="`+ data + `">
                  <i class="fas fa-trash-alt"></i>
                </a>
              @endif
              `;
            },
          },
                ],
                "drawCallback": function (settings) {
        var elems = Array.prototype.slice.call(document.querySelectorAll('.status'));
        if (elems) {
          elems.forEach(function (html) {
            var switchery = new Switchery(html, {
              color: '#c79b44'
              , secondaryColor: '#dfdfdf'
              , jackColor: '#fff'
              , jackSecondaryColor: null
              , className: 'switchery'
              , disabled: false
              , disabledOpacity: 0.5
              , speed: '0.1s'
              , size: 'small'
            });

          });
        }

       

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
              .post('{{route("digitizing.quote.destroy")}}', {
                _method: 'delete',
                _token: '{{csrf_token()}}',
                deleteId: deleteId,
              })
              .then(function (response) {
                console.log(response);

                swal(
                  'Deleted!',
                  'Digitizing Quote has been deleted.',
                  'success'
                )

                table.draw();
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
      },
      //scrollX:true,
    });
      // Datatable multi checked  sellected
var chekd =true;
$(".multiselect").click(function (e) {  
  $(".multi-checked").prop('checked', chekd);
  chekd =!chekd;
  });


$("#massdelete").click(function (e) {
    var ids=[];
    $('.chedkedId:checked').each(function(i){
    ids[i] = $(this).val();
    });  
    if($('.multi-checked:checked').is(':checked')){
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
        .post('{{route("digitizing.destroyall")}}', {
          _method: 'delete',
          _token: '{{csrf_token()}}',
          ids: ids,
        })
        .then(function (response) {
          console.log(response);

          swal(
            'Deleted!',
            'Digitizing Order has been deleted.',
            'success'
          )

          table.draw();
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
    });                                                                                                                                   
    }
});                                                                                   

    // $('.select-lang').on('change', function() {
    //   var id = $(this).val();
    //   table.column(2).search(id).draw();
    // });

  });
    </script>

@endsection
