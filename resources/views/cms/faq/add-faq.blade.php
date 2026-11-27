@extends('cms.layouts.masterpage')

@section('title', 'Add FAQ')

@section('top-styles')
<link href="{{url('')}}/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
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
          <button class="btn btn-dark-theme waves-effect waves-light" type="button" onclick="window.history.back(1)"><span
              class="btn-label"><i class="fa fa-arrow-left"></i></span>Go back</button>
        </div>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#"><i class="fa fa-home"></i></a></li>
          <li class="breadcrumb-item"><a href="#">FAQ</a></li>
          <li class="breadcrumb-item active">Add FAQ</li>
        </ol>

      </div>
    </div>

    <form action="{{$isEdit ? route('faq.update', [$faq->id]) : route('faq.store')}}" method="post" enctype="multipart/form-data">
      @csrf
      @if ($isEdit)
      <input type="hidden" name="_method" value="put">
      @endif
      <div class="portlet">
        <div class="portlet-heading bg-light-theme">
          <h3 class="portlet-title"><span class="ti-user mr-2"></span>Add FAQ</h3>
          <div class="portlet-widgets">
            <span class="divider"></span>
            <button type="submit" class="btn btn-white waves-effect btn-rounded">
              <span class="btn-label"><i class="fa fa-save"></i></span> Save
            </button>
          </div>
          <div class="clearfix"></div>
        </div>

        <div id="bg-inverse" class="panel-collapse collapse show" style="">
          <div class="portlet-body">

            <div class="card-box">
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Category <span class="text-danger">*</span></label>
                    <select parsley-trigger="change" required="" data-style="btn-white" name="sm_faq_category_id" class="form-control">
                      <option selected="" disabled="" value="null">Please Select a Category</option>
                      @foreach ($faqCategory as $item)
                      <option value="{{$item->id}}"
                        {{$isEdit && $faq->sm_faq_category_id == $item->id ? 'selected' : null}}>{{
                        $item->name }}</option>
                      @endforeach
                    </select>
                  </div>
                  <span class="text-danger">{{ $errors->first('sm_faq_category_id') ?? null }}</span>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Heading <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="heading" id="heading">{{$faq->heading ?? null}}</textarea>
                  </div>
                  <span class="text-danger">{{ $errors->first('heading') ?? null }}</span>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Text <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="text" id="text">{{$faq->text ?? null}}</textarea>
                  </div>
                  <span class="text-danger">{{ $errors->first('text') ?? null }}</span>
                </div>

              </div>
            </div>

          </div>
        </div>

      </div>

    </form>

  </div><!-- container -->
</div>
<!-- content -->
@endsection

@section('rightsidebar')
    @parent
@endsection

@section('bottom-mid-scripts')
<script src="{{url('')}}/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
@endsection

@section('bottom-bot-scripts')
<script type="text/javascript" src="{{url('')}}/plugins/parsleyjs/parsley.min.js"></script>
<script>
  jQuery(document).ready(function() {
        // Date Picker
    jQuery('#dob').datepicker({
        format: 'yyyy-mm-dd',
    });

    $('form').parsley();


  });
</script>
@endsection
