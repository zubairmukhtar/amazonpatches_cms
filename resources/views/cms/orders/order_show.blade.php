@extends('cms.layouts.masterpage')

@section('title', 'Order')

@section('top-styles')
    <!-- Plugins css-->
    <link href="{{ url('') }}/plugins/switchery/css/switchery.min.css" rel="stylesheet" />

    <!-- DataTables -->
    <link href="{{ url('') }}/plugins/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ url('') }}/plugins/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <!-- Responsive datatable examples -->
    <link href="{{ url('') }}/plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />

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
                            <a href="#">Order Management</a>
                        </li>
                        <li class="breadcrumb-item active">Orders</li>
                    </ol>
                </div>
            </div>

            <div class="portlet">
                <div class="portlet-heading bg-light-theme">
                    <h3 class="portlet-title">
                        Order Details ID : {{ $orderId->id }}</h3>
                    <div class="portlet-widgets">
                        <div class="btn-group pull-right">
                            <button class="btn btn-white btn-custom-white btn-custom btn-rounded waves-effect"
                                type="button" onclick="window.history.back(1)"><span class="btn-label"><i
                                        class="fa fa-arrow-left"></i></span>Go back</button>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div id="bg-primary1" class="panel-collapse collapse show">
                    <div class="portlet-body">
                        <div class="custom_datatable">
                            <table class="table table-bordered table-striped" cellspacing="0" cellpadding="0">
                                <thead>
                                    <tr>
                                        <th>S No</th>
                                        <th>Image</th>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Subtotal
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $grandTotal = 0;
                                        $unitPrice = 0;
                                    @endphp
                                    @foreach ($orderItems as $key => $order)
                                        @foreach ($order->products as $productItems)
                                            <tr>
                                                <td>1</td>
                                                <td><img width="80px"
                                                        src="{{ config('codusk.cms_file_url') . $productItems->productDetails[0]->image }}" />
                                                </td>
                                                <td>{{ $productItems->product_name }}
                                                    @if ($order->color)
                                                        <br> <strong> Color</strong> : {{ $order->color }}
                                                    @endif
                                                    @if ($order->size)
                                                        <br> <strong> Size</strong> : {{ $order->size }}
                                                </td>
                                        @endif
                                        <td>{{ $order->quantity }}</td>
                                        <td>{{ $order->price }}</td>
                                        @php
                                            $subtotal = $order->price * $order->quantity;
                                            $grandTotal += $subtotal;
                                            $unitPrice += $order->price;
                                        @endphp
                                        <td>{{ $subtotal }}</td>
                                        </tr>
                                    @endforeach
                                    @endforeach

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Price : Rs {{ $unitPrice }}</td>
                                        <td>Grand Total : Rs {{ $grandTotal }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                            <hr>
                            <h3>Customer Billing Details</h3>
                            <hr>
                            <table class="table table-bordered table-striped" cellspacing="0" cellpadding="0">
                                <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Email Address</th>
                                        <th>Phone Number</th>
                                        <th>Country</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>state</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $customerDetail->first_name }} {{ $customerDetail->last_name }}</td>
                                        <td>{{ $customerDetail->email_address }}</td>
                                        <td>{{ $customerDetail->phone_number }}</td>
                                        <td>{{ $customerDetail->country }}</td>
                                        <td>{{ $customerDetail->address }}</td>
                                        <td>{{ $customerDetail->city }}</td>
                                        <td>{{ $customerDetail->state }}</td>
                                    </tr>
                                </tbody>
                                <tfoot>

                                </tfoot>
                            </table>
                        </div>
                        <!-- custom_datatable -->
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
    <script src="{{ url('') }}/plugins/switchery/js/switchery.min.js"></script>
    <script src="{{ url('') }}/plugins/moment/moment.js"></script>


@endsection

@section('bottom-bot-scripts')

@endsection
