
<script type="text/javascript">

    $(document).ready(function () {
    
        var table = $('#datatable').DataTable({
          processing: true,
          serverSide: true,
          ajax: '{{route("message.datatable")}}',
          "columns": [
            { "data": "id", "defaultContent": "" },
            { "data": "order_id", "defaultContent": "" },
            { "data": "from_user.name", "defaultContent": "" },
            { "data": "order_name", "defaultContent": "" },
            { "data": "created_at", "defaultContent": "" },
            { "data": "instruction", "defaultContent": "" },
            { "data": "status", "defaultContent": "" },

            @if ($count > 0)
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
            "targets": 4,
            "render": function (data, type, row, meta) {
              var created_at = data;
              convertDate = moment(created_at).format('DD-MM-YYYY');
              return convertDate;
            },
          },
          {
            "targets": 6,
            "render": function (data, type, row, meta) {

                  if(row.status == 1)
                      return '<span class="label label-info ">InProgress</span>'
                  else if(row.status == 2)
                          return '<span class="label label-success">Completed</span>';
                  else if(row.status ==0)
                         return '<span class="label label-primary">Pending</span>';
                  else if(row.status == 3)
                      return '<span class="label label-danger">Cancled</span>';
              },
          },
                {
            "targets": -1,
            "render": function (data, type, row, meta) {  
              var view = '{{route("message.show",[":id"])}}';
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
          },],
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
              .post('{{route("message.delete")}}', {
                _method: 'delete',
                _token: '{{csrf_token()}}',
                deleteId: deleteId,
              })
              .then(function (response) {
                console.log(response);

                swal(
                  'Deleted!',
                  'Message has been deleted.',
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
    });
</script>

