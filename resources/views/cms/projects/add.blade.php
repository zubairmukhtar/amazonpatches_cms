@extends('cms.layouts.masterpage')

@section('title', 'Add Product')

@section('top-styles')
    <link href="{{ url('') }}/plugins/summernote/summernote-bs4.css" rel="stylesheet" />
    <link href="{{ url('') }}/plugins/select2/css/select2.min.css" rel="stylesheet" />
    <style>
        .list-unstyled {
            list-style: none;
            padding-left: 0;
            margin-left: 12px;
        }
        .scrolls {
            overflow-y: scroll;
            height: 80%;
        }
        .sub_category {
            display: flex;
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
                            <a href="#">Ecommerce</a>
                        </li>
                        <li class="breadcrumb-item active">Add Product</li>
                    </ol>

                </div>
            </div>

            <form action="{{ $isEdit ? route('project.update', [$project->id]) : route('project.store') }}" method="POST">
                @csrf
                @if ($isEdit)
                    <input type="hidden" name="_method" value="put">
                @endif
                <div class="portlet">
                    <div class="portlet-heading bg-light-theme">
                        <h3 class="portlet-title">
                            <span class="ti-user mr-2"></span>Add Product
                        </h3>
                        <div class="portlet-widgets">
                            <span class="divider"></span>
                            <button type="submit" class="btn btn-white waves-effect btn-rounded">
                                <span class="btn-label">
                                    <i class="fa fa-save"></i>
                                </span> Save
                            </button>
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div id="bg-inverse" class="panel-collapse collapse show" style="">
                        <div class="portlet-body">

                            <div class="card-box ">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Product Image
                                            <span class="text-danger">*</span>
                                        </label>
                                        <media-gallery-handeler name="image"
                                            preload="{{ $project->productDetails->image ?? ('placeholder.jpg' ?? null) }}" 
                                            :required="true"
                                            height="200"
                                            :file-size="200">
                                        </media-gallery-handeler>
                                        <span class="text-danger">{{ $errors->first('image') ?? null }}</span>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <div class="form-group">
                                            <label>Product Name
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="name" parsley-trigger="change" required
                                                placeholder="Product Name..." class="form-control" id="userName"
                                                value="{{ $project->product_name ?? null }}">
                                            <span class="text-danger">{{ $errors->first('name') ?? null }}</span>
                                        </div>
                                        <div class="form-group">
                                            <label>Price
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="price" parsley-trigger="change" required
                                                placeholder="Price..." class="form-control" id="userName"
                                                value="{{ $project->price ?? null }}">
                                            <span class="text-danger">{{ $errors->first('price') ?? null }}</span>
                                        </div>
                                        <div class="form-group">
                                            <label>Code
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="code" parsley-trigger="change" placeholder="Code..."
                                                class="form-control" id="userName" value="{{ $project->code ?? null }}">
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3 ml-3 ">
                                        <label>Category</label>
                                        <ul class="list-group list-group-root scrolls">
                                            @foreach ($webMenus as $menu)
                                            @if ($menu->parent_id == 0)
                                            <li href="#" class="list-group-item ">
                                                <label style="width:100%">
                                                    <input type="checkbox"
                                                        class="categories required_one parent_categories-{{ $menu->id }}"
                                                        name="product_category_id[]"
                                                        {{ $isEdit && in_array($menu->id,$productCategorIds) ? "checked" : "" }}
                                                        value="{{ $menu->id }}" required>
                                                        {{ $menu->name }}
                                                </label>
                                                <ul class="sub_category">
                                                    @foreach ($menu->children as $submenu)
                                                    <li href="#" class=" list-unstyled">
                                                        <input  type="checkbox"
                                                            class="required_one sub_categories"
                                                            name="product_category_id[]"
                                                            {{ $isEdit && in_array($submenu->id,$productCategorIds) ? "checked" : "" }}
                                                            value="{{ $submenu->id }}" required>
                                                            {{ $submenu->name }}
                                                      </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                            @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Colors
                                                <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-control" name="color_id[]" multiple="multiple" required>
                                                @foreach ($colors as $color)
                                                    <option {{ $isEdit && in_array($color->id ,$colorIds) ? "selected" : "" }}  value="{{ $color->id }}">{{ $color->name }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('color_id') ?? null }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 ">
                                        <div class="form-group">
                                            <label>Sizes
                                                <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-control" name="size_id[]" multiple="multiple" required>
                                                @foreach ($sizes as $size)
                                                    <option {{ $isEdit && in_array($size->id ,$sizeIds) ? "selected" : "" }} value="{{ $size->id }}">{{ $size->name }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('size_id') ?? null }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-5">
                                        <div class="form-group">
                                            <label for="field-1" class="control-label">Product Description</label>
                                            <textarea  name="description" 
                                                class="form-control summernote">{{ old('description') ?? ($project->description ?? null) }}</textarea>
                                        </div>
                                        <span class="text-danger">{{ $errors->first('description') ?? null }}</span>
                                    </div>
                                    <div class="col-md-12">
                                        <label>Multi Gallery
                                            <span class="text-danger">*</span>
                                        </label>
                                        <media-gallery-handeler
                                            name="gallery_image" 
                                            :multi="true"
                                            preload="{{ json_encode($project->gallery ??  null) }}"
                                            height="300">
                                        </media-gallery-handeler>
                                        <span class="text-danger">{{ $errors->first('gallery') ?? null }}</span>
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
<script src="{{ url('') }}/plugins/summernote/summernote-bs4.min.js"></script>
<script src="{{ url('') }}/plugins/select2/js/select2.min.js"></script>

<script type="text/javascript" src="{{ url('') }}/plugins/parsleyjs/parsley.min.js"></script>
    <script>
    jQuery(document).ready(function() {
        $('select').select2({
            placeholder: ' Please Select',

        });
        $('form').parsley();
        $('.summernote').summernote({
            height: 350, // set editor height
            minHeight: null, // set minimum height of editor
            maxHeight: null, // set maximum height of editor
            focus: false // set focus to editable area after initializing summernote
        });

        $(".sub_categories").click(function() {
            if ($(this).is(':checked')) {
            // first, iterate DOM up to parent
            // then, iterate DOM down to find the list-group-item checkbox
            $(this).parents(".list-group-item")
            .find(".categories")
            .prop('checked', true)
            }
            });
    });

    </script>
@endsection
