<script type="text/javascript">
    $(document).ready(function() {

        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('patches.datatable') }}',
            "columns": [{
                    "data": "id",
                    "defaultContent": ""
                },
                {
                    "data": "id",
                    "defaultContent": ""
                },
                {
                    "data": "id",
                    "defaultContent": ""
                },
                {
                    "data": "order_price",
                    "defaultContent": ""
                },

                {
                    "data": "embroidered",
                    "defaultContent": ""
                },
                {
                    "data": "users.name",
                    "defaultContent": ""
                },
                {
                    "data": "status",
                    "defaultContent": ""
                },
                {
                    "data": "payment_status",
                    "defaultContent": ""
                },


                @if ($count > 0)
                    {
                        "data": "id",
                        "defaultContent": ""
                    },
                @endif
            ],
            "columnDefs": [{
                    "targets": 'no-sort',
                    "orderable": false,
                },
                {
                    "targets": 1,
                    "render": function(data, type, row, meta) {
                        return meta.row + 1;
                    },
                },
                {
                    "targets": 2,
                    "render": function(data, type, row, meta) {
                        return `# AP_` + data;
                    },

                },
                {
                    "targets": 3,
                    "render": function(data, type, row, meta) {
                        return `$ ` + data;
                    },

                },
                {
                    "targets": 0,
                    "render": function(data, type, row, meta) {
                        @if ($permissions == 'is_admin' || in_array('delete', $permissions))
                            return `<input type="checkbox"  name="cheked" class="multi-checked chedkedId" value="` +
                                row.id + `" >`;
                        @endif

                    },
                },
                {
                    "targets": 5,
                    "render": function(data, type, row, meta) {
                        
                        return row.users?.first_name;
                    },
                },
                {
                    "targets": 6,
                    "render": function(data, type, row, meta) {
                        if (row.status == "pending")
                            return '<span class="label label-info ">Pending</span>'
                        else if (row.status == "completed")
                            return '<span class="label label-success">Completed</span>';
                        else if (row.status == "in_progress")
                            return '<span class="label label-primary">InProgress</span>';
                        else if (row.status == "canceled")
                            return '<span class="label label-danger">Canceled</span>';
                    },
                },
                {
                    "targets": 7,
                    "render": function(data, type, row, meta) {
                        console.log(row.payment_status);
                        if (row.payment_status == "unpaid")
                            return '<span class="label label-danger">Un paid</span>'
                        else if (row.payment_status == "paid")
                            return '<span class="label label-success">Paid</span>';
                        else if (row.payment_status == "pay_leter")
                            return '<span class="label label-warning">Pay Later</span>';
                        else if (row.payment_status == "refunded")
                            return '<span class="label label-danger">Canceled</span>';
                    },
                },
                {
                    "targets": -1,
                    "render": function(data, type, row, meta) {
                        var view = '{{ route('patches.show', [':id']) }}';
                        view = view.replace(':id', data);
                        var edit = '{{ route('patches.edit', [':id']) }}';
                        edit = edit.replace(':id', data);

                        return `

              <a href="#" class="text-danger p-2 patchesPrice" data-id="` + data + `"  data-toggle="modal" data-target="#exampleModalCenter">
                 
                 <i class="fas fa-money"></i></a>

              @if ($permissions == 'is_admin' || in_array('show', $permissions))
                <a href="` + view + `" class="text-info p-1" data-original-title="View"  title="View Order" data-placement="top" data-toggle="tooltip">
                <i class="fas fa-eye"></i></a>
             @endif

             @if ($permissions == 'is_admin' || in_array('edit', $permissions))
              <a href="` + edit + `" class="text-info p-1" data-original-title="Edit"  title="Edit" data-placement="top" data-toggle="tooltip">
                <i class="fas fa-edit"></i></a>
             @endif
             @if ($permissions == 'is_admin' || in_array('delete', $permissions))
              <a href="javascript:;" class="delete text-danger p-2" data-original-title="Delete" title="" data-placement="top" data-toggle="tooltip" data-id="` +
                            data + `">
                 <i class="fas fa-trash-alt"></i>
              </a>
            @endif    
              `;
                    },
                },
            ],
            "drawCallback": function(settings) {
                var elems = Array.prototype.slice.call(document.querySelectorAll('.status'));
                if (elems) {
                    elems.forEach(function(html) {
                        var switchery = new Switchery(html, {
                            color: '#c79b44',
                            secondaryColor: '#dfdfdf',
                            jackColor: '#fff',
                            jackSecondaryColor: null,
                            className: 'switchery',
                            disabled: false,
                            disabledOpacity: 0.5,
                            speed: '0.1s',
                            size: 'small'
                        });

                    });
                }

                $('.status').change(function() {
                    var $this = $(this);
                    var id = $this.val();
                    var status = this.checked;

                    if (status) {
                        status = 1;
                    } else {
                        status = 0;
                    }

                    axios
                        .post('{{ route('patches.status') }}', {
                            _token: '{{ csrf_token() }}',
                            _method: 'patch',
                            id: id,
                            status: status,
                        })
                        .then(function(responsive) {
                            console.log(responsive);
                        })
                        .catch(function(error) {
                            console.log(error);
                        });
                });

                $('.delete').click(function() {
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
                    }).then(function(result) {
                        if (result.value) {
                            axios
                                .post('{{ route('patches.destroy') }}', {
                                    _method: 'delete',
                                    _token: '{{ csrf_token() }}',
                                    deleteId: deleteId,
                                })
                                .then(function(response) {
                                    console.log(response);

                                    swal(
                                        'Deleted!',
                                        'Patches Order has been deleted.',
                                        'success'
                                    )

                                    table.draw();
                                })
                                .catch(function(error) {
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

                $('.patchesPrice').click(function() {
                    var orderId = $(this).data('id');
                    var $this = $(this);
                    $order_id = $("#order_id").val(orderId);
                });

            },
            //scrollX:true,
        });
        // Datatable multi checked  sellected
        var chekd = true;
        $(".multiselect").click(function(e) {
            $(".multi-checked").prop('checked', chekd);
            chekd = !chekd;
        });


        $("#massdelete").click(function(e) {
            var ids = [];
            $('.chedkedId:checked').each(function(i) {
                ids[i] = $(this).val();
            });
            if ($('.multi-checked:checked').is(':checked')) {
                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#4fa7f3',
                    cancelButtonColor: '#d57171',
                    confirmButtonText: 'Yes, delete it!'
                }).then(function(result) {
                    if (result.value) {
                        axios
                            .post('{{ route('patches.destroyall') }}', {
                                _method: 'delete',
                                _token: '{{ csrf_token() }}',
                                ids: ids,
                            })
                            .then(function(response) {
                                console.log(response);

                                swal(
                                    'Deleted!',
                                    'Patches Order has been deleted.',
                                    'success'
                                )

                                table.draw();
                            })
                            .catch(function(error) {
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
