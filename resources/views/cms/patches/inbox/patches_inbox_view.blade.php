@extends('cms.layouts.masterpage')

@section('title', 'Dashboard')

@section('top-styles')
    <!--Morris Chart CSS -->
    <link rel="stylesheet" href="{{ url('') }}/plugins/morris/morris.css">
    <script src="{{ url('') }}/js/jszip.min.js"></script>
    <script src="{{ url('') }}/js/saveas.js"></script>
    <style>
        .modal-lg {
            max-width: 89%;
        }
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
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <a href="#" class="btn btn-dark text btn-lg text-white" data-toggle="modal"
                            data-target=".compose-message">Compose Message
                        </a>
                        @if (Auth::user()->user_type == 0)
                            <a href="#" class="btn btn-warning text btn-lg text-white" data-toggle="modal"
                                data-target=".send-to-client">Send To Client
                            </a>
                        @endif
                        <h4>Patches inbox details
                        </h4>
                        <div class="btn-group pull-right">
                            <button class="btn btn-dark waves-effect waves-light" type="button"
                                onclick="window.history.back(1)">
                                Go back
                            </button>
                        </div>
                        <div class="table-responsive ">
                            <table class="table table-bordered table-centered mb-0 mt-3">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Patches Name
                                        </th>
                                        <th>Width
                                        </th>
                                        <th>Height
                                        </th>
                                        <th>Order Type
                                        </th>
                                        <th>Quantity
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <td id="patches_name">{{ $patchesInbox->patches_name }}
                                    </td>
                                    <td id="width">{{ $patchesInbox->width }}
                                    </td>
                                    <td id="height">{{ $patchesInbox->height }}
                                    </td>
                                    <td id="embroidered">{{ $patchesInbox->embroidered }}
                                    </td>
                                    <td id="quantity">{{ $patchesInbox->quantity }}
                                    </td>
                                </tbody>
                            </table>
                            <br>
                            <table class="table table-bordered table-centered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Instruction
                                        </th>
                                        <th>Downloads
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                    <tr>
                                        <td id="instruction">{{ $patchesInbox->instruction }}
                                        </td>
                                        <td>
                                            <a href="{{ route('downloads.patches.inbox', $patchesInbox->id) }}"
                                                class="btn btn-warning">Download
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div>
    <!-- content -->
    <div class="modal fade compose-message" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Compose Patches Massage
                    </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
                    </button>
                </div>
                <div class="modal-body">
                    <form id="demo-form" action="{{ route('patches.send') }}" method="POST" data-parsley-validate
                        enctype="multipart/form-data">
                        @csrf

                        <br>
                        <div class="form-row">
                            <label>Multi Gallery
                                <span class="text-danger">*</span>
                            </label>
                            <media-gallery-handeler name="file_upload" :multi="true" :required="true"
                                height="200">
                            </media-gallery-handeler>
                            <div class="col-lg-6 mt-4">
                                <label>Order Number
                                </label>
                                <input name="order_id" type="text" readonly value="{{ $patchesInbox->order_id }}"
                                    class="form-control" id="order_id">
                            </div>

                            <div class="col-md-6 mt-4">
                                <label>Users
                                </label>
                                <select class="form-control" name="users" required>
                                    <option value="" selected>please select
                                    </option>
                                    @foreach ($users as $key => $value)
                                        <option value="{{ $value->id }}">{{ $value->name }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>

                            <input type="hidden" name="compose_images" value="1">
                            <div class="col-md-6 mt-4">
                                <label>Order Name
                                </label>
                                <input name="patches_name" class="form-control" value="{{ $patchesInbox->patches_name }}"
                                    id="vector_name" placeholder="Enter Order Name" required>
                                @if ($errors->has('patches_name'))
                                    <span class="error">{{ $errors->first('patches_name') }}
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-6 mt-4">
                                <label>Width
                                </label>
                                <input name="width" class="form-control" value="{{ $patchesInbox->width }}"
                                    id="width" placeholder="Enter Width" required>
                                @if ($errors->has('width'))
                                    <span class="error">{{ $errors->first('width') }}
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-6 mt-4">
                                <label>height
                                </label>
                                <input name="height" class="form-control" value="{{ $patchesInbox->height }}"
                                    id="height" placeholder="Enter Height" required>
                                @if ($errors->has('height'))
                                    <span class="error">{{ $errors->first('height') }}
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-6 mt-4">
                                <label>Embroidered
                                </label>
                                <input name="embroidered" class="form-control" value="{{ $patchesInbox->embroidered }}"
                                    id="embroidered" placeholder="Enter Embroidered" required>
                                @if ($errors->has('embroidered'))
                                    <span class="error">{{ $errors->first('embroidered') }}
                                    </span>
                                @endif
                            </div>
                            {{-- <div class="col-md-6 mt-4">
            <label>Order Type
            </label>
            <input   name="iron"  class="form-control" id="iron" value="{{ $patchesInbox->iron }}"  placeholder="Enter Iron" required>
            @if ($errors->has('iron'))
            <span class="error">{{ $errors->first('iron') }}
            </span>
            @endif
          </div> --}}
                            {{-- <div class="col-md-6 mt-4">
            <label>Order Fabric
            </label>
            <input   name="quantity"  class="form-control" value="{{ $patchesInbox->quantity }}" id="quantity" placeholder="Enter Quantity" required>
            @if ($errors->has('quantity'))
            <span class="error">{{ $errors->first('quantity') }}
            </span>
            @endif   
          </div> --}}
                            <div class="col-md-6 mt-4">
                                <label>Order Status
                                </label>
                                <select name="status" class="form-control" required>
                                    <option selected disabled>Please Select
                                    </option>
                                    <option value="1">InProgress
                                    </option>
                                    <option value="2">Completed
                                    </option>
                                    <option value="3">Cenceled
                                    </option>
                                    <option value="0">Pending
                                    </option>
                                </select>
                            </div>

                            <div class="col-lg-12 mt-4">
                                <label>Instruction
                                </label>
                                <textarea name="instruction" class="form-control" id="instruction" placeholder="Enter Instruction" required>{{ $patchesInbox->instruction }}
            </textarea>
                                @if ($errors->has('instruction'))
                                    <span class="error">{{ $errors->first('instruction') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <!--form-row-->
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary  col-md-3 mt-3" id="signup-btn"
                                value="Send Message">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade send-to-client" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Send To Client
                    </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×
                    </button>
                </div>
                <div class="modal-body">
                    <form id="demo-form" action="{{ route('patches.inbox.store') }}" method="POST"
                        data-parsley-validate enctype="multipart/form-data">
                        @csrf
                        <div class="form-check ml-3">
                            <input type="checkbox" name="patches_revision_status" class="form-check-input"
                                value="1" id="exampleCheck1">
                            <label class="form-check-label" for="exampleCheck1">For Patches Order Revision</label>
                        </div>
                        <br>
                        <div class="form-row">
                            <label>Multi Gallery
                                <span class="text-danger">*</span>
                            </label>
                            <media-gallery-handeler name="file_upload" :multi="true" :required="true"
                                height="200">
                            </media-gallery-handeler>
                            <div class="col-lg-2 mt-4">
                                <label>Order Number
                                </label>
                                <input name="order_id" type="text" readonly value="{{ $patchesInbox->order_id }}"
                                    class="form-control" id="order_id">
                            </div>
                            <div class="col-lg-6 mt-4">
                            </div>
                            <div class="col-md-6 mt-4">
                                <label>Order Name
                                </label>
                                <input name="patches_name" class="form-control"
                                    value="{{ $patchesInbox->patches_name }}" id="vector_name"
                                    placeholder="Enter Order Name" required>
                                @if($errors->has('patches_name'))
                                    <span class="error">{{ $errors->first('patches_name') }}
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-6 mt-4">
                                <label>Width
                                </label>
                                <input name="width" class="form-control" value="{{ $patchesInbox->width }}"
                                    id="width" placeholder="Enter Width" required>
                                @if ($errors->has('width'))
                                    <span class="error">{{ $errors->first('width') }}
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-6 mt-4">
                                <label>height
                                </label>
                                <input name="height" class="form-control" value="{{ $patchesInbox->height }}"
                                    id="height" placeholder="Enter Height" required>
                                @if ($errors->has('height'))
                                    <span class="error">{{ $errors->first('height') }}
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-6 mt-4">
                                <label>Order Type
                                </label>
                                <input name="embroidered" class="form-control" value="{{ $patchesInbox->embroidered }}"
                                    id="embroidered" placeholder="Enter Embroidered" required>
                                @if ($errors->has('embroidered'))
                                    <span class="error">{{ $errors->first('embroidered') }}
                                    </span>
                                @endif
                            </div>
                            <div class="col-md-6 mt-4">
                                <label>Order Status
                                </label>
                                <select name="status" class="form-control" required>
                                    <option selected disabled>Please Select
                                    </option>
                                    <option value="1">InProgress
                                    </option>
                                    <option value="2">Completed
                                    </option>
                                    <option value="3">Cenceled
                                    </option>
                                    <option value="0">Pending
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6 mt-4">
                            </div>
                                <div class="col-lg-12 mt-4">
                                    <label>Instruction
                                    </label>
                                    <textarea name="instruction" class="form-control" id="instruction" placeholder="Enter Instruction" required>{{ $patchesInbox->instruction }}
                                    </textarea>
                                    @if ($errors->has('instruction'))
                                        <span class="error">{{ $errors->first('instruction') }}
                                        </span>
                                    @endif
                                </div>
                        </div>
                        <!--form-row-->
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary  col-md-3 mt-3" id="signup-btn"
                                value="Send Message">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('rightsidebar')
    @parent
@endsection
@section('bottom-mid-scripts')
    <script src="{{ url('') }}/assets/libs/parsleyjs/parsley.min.js"></script>

    <script src="{{ url('') }}/js/vendor.min.js"></script>

@endsection
@section('bottom-bot-scripts')
@endsection
