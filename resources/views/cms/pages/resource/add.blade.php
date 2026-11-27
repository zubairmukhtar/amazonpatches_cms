@extends('cms.layouts.masterpage')

@section('title', 'Home')

@section('top-styles')
    <!-- summernote -->
    <link href="{{ url('') }}/plugins/summernote/summernote-bs4.css" rel="stylesheet" />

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

            <div class="row">
                <div class="col-sm-12">
                    <div class="btn-group pull-right">
                        <button class="btn btn-dark-theme waves-effect waves-light" type="button"
                            onclick="window.history.back(1)"><span class="btn-label"><i
                                    class="fa fa-arrow-left"></i></span>Go back</button>
                    </div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">
                                <i class="fa fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="#">Content Pages</a>
                        </li>
                        <li class="breadcrumb-item active">Home</li>
                    </ol>
                </div>
            </div>

            <form action="{{ $isEdit ? route('resource.update', [$resource->id]) : route('resource.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if ($isEdit)
                    <input type="hidden" name="_method" value="put">
                @endif
                <div class="portlet m-b-0">
                    <div class="portlet-heading bg-light-theme">
                        <h3 class="portlet-title">
                            <span class="ti-pencil-alt mr-2"></span>Home
                        </h3>
                        <div class="portlet-widgets">
                            <button type="submit" class="btn btn-white waves-effect btn-rounded">
                                <span class="btn-label">
                                    <i class="fa fa-save"></i>
                                </span> Save
                            </button>
                            <br />
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="panel-collapse collapse show" style="">
                        <div class="portlet-body">
                            <div class="card-box m-b-0">
                                <div class="row m-b-20">
                                    <div class="col-md-6 mt-4">
                                        <div class="form-group">
                                            <label for="field-1" class="control-label">Heading</label>
                                            <input type="text" id="field-1" name="heading" placeholder="heading"
                                                class="form-control" value="{{ $resource->heading ?? null }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <media-gallery-handeler name="image"
                                            preload="{{ $resource->image ?? ('placeholder.jpg' ?? null) }}"
                                            height="300"></media-gallery-handeler>
                                    </div>
                                </div>
                                <div class="separator"></div>
                                <div class="separator"></div>

                                <div id="dynamicFieldsContainer">
                                    <div class="mt-4">
                                        <button type="button" class="btn btn-success addMoreFields">Add More</button>
                                    </div>

                                    <div class="row dynamic-field">

                                        @if ($isEdit)
                                            @foreach ($resource->resource_media as $item)
                                                <div class="col-md-12 mt-4">
                                                    <div class="form-group">
                                                        <label class="d-block">Choose Type:</label>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input input-type-radio" type="radio"
                                                                id="textInput_{{ $item->id }}"
                                                                name="inputType[{{ $item->id }}]" value="text"
                                                                {{ $item->type === 'link' ? 'checked' : '' }}>
                                                            <label class="form-check-label"
                                                                for="textInput_{{ $item->id }}">YouTube link</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input input-type-radio" type="radio"
                                                                id="fileInput_{{ $item->id }}"
                                                                name="inputType[{{ $item->id }}]" value="file"
                                                                {{ $item->type === 'image' ? 'checked' : '' }}>
                                                            <label class="form-check-label"
                                                                for="fileInput_{{ $item->id }}">Image Upload</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-5">
                                                    <div class="form-group">
                                                        <label for="field-1" class="control-label">Category</label>
                                                        <select class="form-control"
                                                            name="category_ids[{{ $item->id }}]" required>
                                                            <option selected disabled>Please Select</option>
                                                            @foreach ($mf_category as $mf_cate)
                                                                <option value="{{ $mf_cate->id }}"
                                                                    {{ $mf_cate->id == $item->category_id ? 'selected' : '' }}>
                                                                    {{ $mf_cate->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Text Input -->
                                                <div class="col-md-6 mt-4  {{ $item->type === 'link' ? '' : 'd-none' }}"
                                                    id="input-field">
                                                    <input type="text" name="text_input[{{ $item->id }}]"
                                                        value="{{ $item->link }}" class="form-control text-input"
                                                        placeholder="Please enter a valid YouTube link">
                                                    <small class="text-muted">Example:
                                                        https://www.youtube.com/watch?v=example</small>
                                                </div>

                                                <!-- File Uploader -->
                                                <div class="col-md-6 mt-4  {{ $item->type === 'image' ? '' : 'd-none' }}"
                                                    id="input-field">
                                                    <a href="{{ env('CMS_FETCH_URL') . $item->icon }}" target="_blank">View
                                                        Uploaded Image</a>
                                                    <input type="file" name="file_input[{{ $item->id }}]"
                                                        class="form-control file-input">
                                                </div>
                                            @endforeach
                                        @else
                                        @endif

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </form>


        </div>
        <!-- container -->
    </div>
    <!-- content -->
@endsection

@section('rightsidebar')
    @parent
@endsection

@section('bottom-mid-scripts')

@endsection

@section('bottom-bot-scripts')
    <script type="text/javascript" src="{{ url('') }}/plugins/parsleyjs/parsley.min.js"></script>
    <script src="{{ url('') }}/plugins/summernote/summernote-bs4.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            
            $(document).on('change', '.input-type-radio', function() {
                const parentRow = $(this).closest('.dynamic-field'); // Find the closest dynamic field row
                if ($(this).val() === 'text') {
                    parentRow.find('.text-field').removeClass('d-none');
                    parentRow.find('.file-field').addClass('d-none');
                } else {
                    parentRow.find('.file-field').removeClass('d-none');
                    parentRow.find('.text-field').addClass('d-none');
                }
            });

            // Toggle Input Fields Based on Selected Radio Button
            $(document).on('change', '.input-type-radio', function() {
                const parentField = $(this).closest('.dynamic-field'); // Get the closest dynamic field
                const inputType = $(this).val(); // Get selected value (text or file)

                // Show or hide the fields within the same dynamic field
                if (inputType === 'text') {
                    parentField.find('.text-input').closest('#input-field').removeClass(
                        'd-none'); // Show text input
                    parentField.find('.file-input').closest('#input-field').addClass(
                        'd-none'); // Hide file input
                } else if (inputType === 'file') {
                    parentField.find('.file-input').closest('#input-field').removeClass(
                        'd-none'); // Show file input
                    parentField.find('.text-input').closest('#input-field').addClass(
                        'd-none'); // Hide text input
                }
            });

            // Add New Dynamic Field
            $('.addMoreFields').on('click', function() {
                const fieldCount = $('.dynamic-field').length; // Count existing fields
                const uniqueName = `inputType_${fieldCount}`; // Generate unique name for radio group
                const newField = `
                    <div class="row dynamic-field mt-4">
                        <!-- Radio Buttons -->
                        <div class="col-md-8 mt-4">
                            <div class="form-group">
                                <label class="d-block">Choose Type:</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input input-type-radio" type="radio" name="${uniqueName}" id="textInput_${fieldCount}" value="text" checked>
                                    <label class="form-check-label" for="textInput_${fieldCount}">YouTube link</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input input-type-radio" type="radio" name="${uniqueName}" id="fileInput_${fieldCount}" value="file">
                                    <label class="form-check-label" for="fileInput_${fieldCount}">Image Upload</label>
                                </div>
                            </div>
                        </div>
    
                        <!-- Category -->
                        <div class="col-md-6 mb-5">
                            <div class="form-group">
                                <label for="field-1" class="control-label">Category</label>
                                <select class="form-control" name="category_ids[]" required>
                                    <option selected disabled>Please Select</option>
                                    @foreach ($mf_category as $mf_cate)
                                        <option value="{{ $mf_cate->id }}">{{ $mf_cate->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
    
                        <!-- File Uploader -->
                        <div class="col-md-4 mt-4 input-field file-field d-none">
                            <input type="file" name="file_input[]" class="form-control file-input">
                        </div>
    
                        <!-- Text Input -->
                        <div class="col-md-4 mt-4 input-field text-field">
                            <input type="text" name="text_input[]" class="form-control text-input" placeholder="Please enter a valid YouTube link">
                            <small class="text-muted">Example: https://www.youtube.com/watch?v=example</small>
                        </div>
    
                        <!-- Remove Button -->
                        <div class="col-md-2 mt-4">
                            <button type="button" class="btn btn-danger removeField">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                `;
                $('#dynamicFieldsContainer').append(newField); // Append new field
            });

            // Remove Dynamic Field
            $(document).on('click', '.removeField', function() {
                $(this).closest('.dynamic-field').remove(); // Remove closest dynamic-field group
            });
        });
    </script>



@endsection
