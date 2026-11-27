<script type="text/javascript">
    $(document).ready(function () {
      // var table = $('#datatable').DataTable({
      //   processing: true,
      //   serverSide: true,
      //   ajax: '{{ route("services.datatable") }}',
      //   "columns": [
      //     { "data": "id", "defaultContent": "" },
      //     { "data": "icon", "defaultContent": "" },
      //     { "data": "heading", "defaultContent": "" },
      //     { "data": "id", "defaultContent": "" },
      //   ],
      //   "columnDefs": [{
      //     "targets": 'no-sort',
      //     "orderable": false,
      //   },
      //   {
      //     "targets": 0,
      //     "render": function (data, type, row, meta) {
      //       return meta.row + 1;
      //     },
      //   },
      //   {
      //     "targets": 1,
      //     "render": function (data, type, row, meta) {
      //        var url = "{{ config('compliance.cms_file_url') }}";
      //       return `
      //       <img src='`+url+data+`' height="50px" />
      //       `;
      //     },
      //   },
      //   {
      //     "targets": -1,
      //     "render": function (data, type, row, meta) {
      //       var edit = '{{route("team.edit",[":id"])}}';
      //       edit = edit.replace(':id', data);
      //       var checked = row.status == 1 ? 'checked' : null;
      //       return `
      //       <a href="` + edit + `" class="text-info p-1" data-original-title="Edit"                  title="" data-placement="top" data-toggle="tooltip">
      //           <i class="fas fa-edit"></i>
      //       </a>
      //       <a href="javascript:;" class="deleteHighlight  text-danger p-2" data-original-title="Delete" title="" data-placement="top" data-toggle="tooltip" data-id="`+ data + `">
      //           <i class="fas fa-trash-alt"></i>
      //       </a>
      //       <input class="statusHighlight" type="checkbox" data-plugin="switchery"                           data-color="#005CA3" data-size="small" ` + checked + ` value="` + row.id + `">
      //       `;
      //     },
      //   },
      //   ],
      //   "drawCallback": function (settings) {
      //     var elems = Array.prototype.slice.call(document.querySelectorAll('.statusHighlight'));
      //     if (elems) {
      //       elems.forEach(function (html) {
      //         var switchery = new Switchery(html, {
      //           color: '#005CA3'
      //           , secondaryColor: '#dfdfdf'
      //           , jackColor: '#fff'
      //           , jackSecondaryColor: null
      //           , className: 'switchery'
      //           , disabled: false
      //           , disabledOpacity: 0.5
      //           , speed: '0.1s'
      //           , size: 'small'
      //         });
  
      //       });
      //     }
  
      //     $('.statusHighlight').change(function () {
      //       var $this = $(this);
      //       var id = $this.val();
      //       var status = this.checked;
  
      //       if (status) {
      //         status = 1;
      //       } else {
      //         status = 0;
      //       }
  
      //       axios
      //         .post('{{route("team.status")}}', {
      //           _token: '{{csrf_token()}}',
      //           _method: 'patch',
      //           id: id,
      //           status: status,
      //         })
      //         .then(function (responsive) {
      //           console.log(responsive);
      //         })
      //         .catch(function (error) {
      //           console.log(error);
      //         });
      //     });
  
      //     $('.deleteHighlight').click(function () {
      //       var deleteId = $(this).data('id');
      //       var $this = $(this);
  
      //       swal({
      //         title: 'Are you sure?',
      //         text: "You won't be able to revert this!",
      //         type: 'warning',
      //         showCancelButton: true,
      //         confirmButtonColor: '#4fa7f3',
      //         cancelButtonColor: '#d57171',
      //         confirmButtonText: 'Yes, delete it!'
      //       }).then(function (result) {
      //         if (result.value) {
      //         axios
      //           .post('{{route("team.destroy")}}', {
      //             _method: 'delete',
      //             _token: '{{csrf_token()}}',
      //             id: deleteId,
      //           })
      //           .then(function (response) {
      //             console.log(response);
  
      //             swal(
      //               'Deleted!',
      //               'Your team has been deleted.',
      //               'success'
      //             )
  
      //             table
      //               .row($this.parents('tr'))
      //               .remove()
      //               .draw();
      //           })
      //           .catch(function (error) {
      //             console.log(error);
      //             swal(
      //               'Failed!',
      //               error.message,
      //               'error'
      //             )
      //           });
      //         }
      //       })
      //     });
      //   },
      //   //scrollX:true,
      // });
  
    // our team  datatable 
    // var table = $('#teamDatatable').DataTable({
    //     processing: true,
    //     serverSide: true,
    //     ajax: '{{ route("team.datatable") }}',
    //     "columns": [
    //       { "data": "id", "defaultContent": "" },
    //       { "data": "icon", "defaultContent": "" },
    //       { "data": "heading", "defaultContent": "" },
    //       { "data": "id", "defaultContent": "" },
    //     ],
    //     "columnDefs": [{
    //       "targets": 'no-sort',
    //       "orderable": false,
    //     },
    //     {
    //       "targets": 0,
    //       "render": function (data, type, row, meta) {
    //         return meta.row + 1;
    //       },
    //     },
    //     {
    //       "targets": 1,
    //       "render": function (data, type, row, meta) {
    //          var url = "{{ config('compliance.cms_file_url') }}";
    //         return `
    //         <img src='`+url+data+`' height="50px" />
    //         `;
    //       },
    //     },
    //     {
    //       "targets": -1,
    //       "render": function (data, type, row, meta) {
    //         var edit = '{{route("team.edit",[":id"])}}';
    //         edit = edit.replace(':id', data);
    //         var checked = row.status == 1 ? 'checked' : null;
    //         return `
    //         <a href="` + edit + `" class="text-info p-1" data-original-title="Edit"                  title="" data-placement="top" data-toggle="tooltip">
    //             <i class="fas fa-edit"></i>
    //         </a>
    //         <a href="javascript:;" class="deleteHighlight  text-danger p-2" data-original-title="Delete" title="" data-placement="top" data-toggle="tooltip" data-id="`+ data + `">
    //             <i class="fas fa-trash-alt"></i>
    //         </a>
    //         <input class="statusTeam" type="checkbox" data-plugin="switchery"                           data-color="#005CA3" data-size="small" ` + checked + ` value="` + row.id + `">
    //         `;
    //       },
    //     },
    //     ],
    //     "drawCallback": function (settings) {
    //       var elems = Array.prototype.slice.call(document.querySelectorAll('.statusTeam'));
    //       if (elems) {
    //         elems.forEach(function (html) {
    //           var switchery = new Switchery(html, {
    //             color: '#005CA3'
    //             , secondaryColor: '#dfdfdf'
    //             , jackColor: '#fff'
    //             , jackSecondaryColor: null
    //             , className: 'switchery'
    //             , disabled: false
    //             , disabledOpacity: 0.5
    //             , speed: '0.1s'
    //             , size: 'small'
    //           });
  
    //         });
    //       }
  
    //       $('.statusTeam').change(function () {
    //         var $this = $(this);
    //         var id = $this.val();
    //         var status = this.checked;
  
    //         if (status) {
    //           status = 1;
    //         } else {
    //           status = 0;
    //         }
  
    //         axios
    //           .post('{{route("team.status")}}', {
    //             _token: '{{csrf_token()}}',
    //             _method: 'patch',
    //             id: id,
    //             status: status,
    //           })
    //           .then(function (responsive) {
    //             console.log(responsive);
    //           })
    //           .catch(function (error) {
    //             console.log(error);
    //           });
    //       });
  
    //       $('.deleteHighlight').click(function () {
    //         var deleteId = $(this).data('id');
    //         var $this = $(this);
  
    //         swal({
    //           title: 'Are you sure?',
    //           text: "You won't be able to revert this!",
    //           type: 'warning',
    //           showCancelButton: true,
    //           confirmButtonColor: '#4fa7f3',
    //           cancelButtonColor: '#d57171',
    //           confirmButtonText: 'Yes, delete it!'
    //         }).then(function (result) {
    //           if (result.value) {
    //           axios
    //             .post('{{route("team.destroy")}}', {
    //               _method: 'delete',
    //               _token: '{{csrf_token()}}',
    //               id: deleteId,
    //             })
    //             .then(function (response) {
    //               console.log(response);
  
    //               swal(
    //                 'Deleted!',
    //                 'Your team has been deleted.',
    //                 'success'
    //               )
  
    //               table
    //                 .row($this.parents('tr'))
    //                 .remove()
    //                 .draw();
    //             })
    //             .catch(function (error) {
    //               console.log(error);
    //               swal(
    //                 'Failed!',
    //                 error.message,
    //                 'error'
    //               )
    //             });
    //           }
    //         })
    //       });
    //     },
    //     //scrollX:true,
    //   });
      var table = $('#clientDatatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("resource.datatable") }}',
        "columns": [
          { "data": "id", "defaultContent": "" },
          { "data": "heading", "defaultContent": "" },
          { "data": "image", "defaultContent": "" },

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
          "targets": 2,
          "render": function (data, type, row, meta) {
             var url = "{{ env('MEDIA_FETCH_URL') }}";
            return `
            <img src='`+url+data+`' height="50px" />
            `;
          },
        },
        {
          "targets": -1,
          "render": function (data, type, row, meta) {
            var edit = '{{route("resource.edit",[":id"])}}';
            edit = edit.replace(':id', data);
            var checked = row.status == 1 ? 'checked' : null;
            return `
            <a href="` + edit + `" class="text-info p-1" data-original-title="Edit"                  title="" data-placement="top" data-toggle="tooltip">
                <i class="fas fa-edit"></i>
            </a>
            <a href="javascript:;" class="deleteHighlight  text-danger p-2" data-original-title="Delete" title="" data-placement="top" data-toggle="tooltip" data-id="`+ data + `">
                <i class="fas fa-trash-alt"></i>
            </a>
            <input class="statusClient" type="checkbox" data-plugin="switchery"                           data-color="#005CA3" data-size="small" ` + checked + ` value="` + row.id + `">
            `;
          },
        },
        ],
        "drawCallback": function (settings) {
          var elems = Array.prototype.slice.call(document.querySelectorAll('.statusClient'));
          if (elems) {
            elems.forEach(function (html) {
              var switchery = new Switchery(html, {
                color: '#005CA3'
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
  
          $('.statusClient').change(function () {
            var $this = $(this);
            var id = $this.val();
            var status = this.checked;
  
            if (status) {
              status = 1;
            } else {
              status = 0;
            }
  
            axios
              .post('{{route("resource.status")}}', {
                _token: '{{csrf_token()}}',
                _method: 'patch',
                id: id,
                status: status,
              })
              .then(function (responsive) {
                console.log(responsive);
              })
              .catch(function (error) {
                console.log(error);
              });
          });
  
          $('.deleteHighlight').click(function () {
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
                .post('{{route("resource.destroy")}}', {
                  _method: 'delete',
                  _token: '{{csrf_token()}}',
                  id: deleteId,
                })
                .then(function (response) {
                  console.log(response);
  
                  swal(
                    'Deleted!',
                    'Your resource has been deleted.',
                    'success'
                  )
  
                  table
                    .row($this.parents('tr'))
                    .remove()
                    .draw();
                })
                .catch(function (error) {
                  console.log(error);
                  swal(
                    'Failed!',
                    error.message,
                    'error'
                  )
                });
              }
            })
          });
        },
        //scrollX:true,
      });
      $(".custom_datatable #datatable_wrapper .row:nth-child(2) .col-sm-12").niceScroll();
    });
  
  </script>