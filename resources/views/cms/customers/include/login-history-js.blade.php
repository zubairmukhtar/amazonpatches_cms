<script type="text/javascript">

    $(document).ready(function () {
    
        var table = $('#datatable').DataTable({
          processing: true,
          serverSide: true,
          ajax: '{{route("customer.datatable")}}',
          "columns": [
            { "data": "id", "defaultContent": "" },
            { "data": "username", "defaultContent": "" },
            { "data": "", "defaultContent": "" },

            { "data": "id", "defaultContent": "" },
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
            "targets": -1,
            "render": function (data, type, row, meta) {
              
              // var checked = row.status == 1 ? 'checked' : null;
             
            },
          },
                ],
             
          //scrollX:true,
        });
      });
    </script>
    