<script type="text/javascript">

$(document).ready(function () {

    var table = $('#datatable').DataTable({
      processing: true,
      serverSide: true,
      ajax: '{{route("customer.datatable")}}',
      "columns": [
        { "data": "id", "defaultContent": "" },
        { "data": "id", "defaultContent": "" },
        { "data": "image", "defaultContent": "" },
        { "data": "username", "defaultContent": "" },
        {"data": "created_at", "defaultContent": ""},
        {"data": "last_login_ip", "defaultContent": ""},
        {"data": "status", "defaultContent": ""},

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
            
          return ` <input type="checkbox" name="cheked" class="multi-checked" value="` + row.id + `" >`;
        },
      },
      {
        "targets": 1,
        "render": function (data, type, row, meta) {
          return meta.row + 1;
        },
      },
      {
        "targets": 4,
        "render": function (data, type, row, meta) {
          
           var last_sigin_in_at = data;
           convertDate = moment(last_sigin_in_at).format('MM-DD-YYYY HH:mm:ss');
          return convertDate;
            


        },
      },
      {
        "targets": 6,
        "render": function (data, type, row, meta) {
          
          if(row.status == 1)
                    return '<span class="label label-success">Active</span>'
          else(row.status == 0 )
              return '<span class="label label-danger">inactive</span>';

        },
      },
      {
        "targets": 2,
        "render": function(data,type,row,meta){
           if(data){
            var url = "{{Config('yourstitchart.file_url')}}";
            return `<img style="  border-radius: 50px;width: 60px; height: 60px;" src='`+url+data+`' height="50px" />`;
           }else{
             
             return  `<div style="background-color:#001627;
                      border-radius: 50px;
                      width: 60px;
                      height: 60px;
                      text-align: center;
                      padding-bottom: 0px !important;
                      line-height: 60px;
                      font-weight:800;
                      margin-top: 9px;
                      font-size: 10px;
                      color:#e74c3c;">No Image</div>`
           }
        },
      },
            {
        "targets": -1,
        "render": function (data, type, row, meta) {
          var view = '{{route("customer.show",[":id"])}}';
          view = view.replace(':id', data);
          var edit = '{{route("customer.edit",[":id"])}}';
          edit = edit.replace(':id', data);
          var checked = row.status == 1 ? 'checked' : null;
          return `
          <a href="` + view + `" class="text-info p-1" data-original-title="View"  title="" data-placement="top" data-toggle="tooltip">
              <i class="fa fa-eye"></i></a>
          <a href="` + edit + `" class="text-info p-1" data-original-title="Edit"  title="" data-placement="top" data-toggle="tooltip">
              <i class="fas fa-edit"></i></a> 
          <a href="javascript:;" class="delete text-danger p-2" data-original-title="Delete" title="" data-placement="top" data-toggle="tooltip" data-id="`+ data + `">
                         <i class="fas fa-trash-alt"></i>
           </a>
              <input class="status" type="checkbox" data-plugin="switchery"  data-color="#005CA3" data-size="small" ` + checked + ` value="` + row.id + `">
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
            .post('{{route("customer.status")}}', {
              _token: '{{csrf_token()}}',
              _method: 'patch',
              id: id,
              status: status,
            })
            .then(function (responsive) {
              console.log(responsive);
              table.draw();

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
              .post('{{route("customer.destroy")}}', {
                _method: 'delete',
                _token: '{{csrf_token()}}',
                deleteId: deleteId,
              })
              .then(function (response) {
                console.log(response);

                swal(
                  'Deleted!',
                  'Customer Order has been deleted.',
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
    $(':checkbox:checked').each(function(i){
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
        .post('{{route("customer.destroyall")}}', {
          _method: 'delete',
          _token: '{{csrf_token()}}',
          ids: ids,
        })
        .then(function (response) {
          console.log(response);

          swal(
            'Deleted!',
            'Customer Order has been deleted.',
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
  });
</script>
