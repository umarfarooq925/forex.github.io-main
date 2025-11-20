@extends('layouts.admin_layout')

@section('title', 'Create Broker Review')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Dashboard</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="{{ url('dashboard/broker-reviews') }}">Broker Reviews List</a></li>
                            <li class="breadcrumb-item active"><a href="#">Add Broker Reviews</a></li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        @include('flashmessage')

        <div class="row justify-content-center mt-5">
            <div class="col-md-9 col-sm-12 col-lg-9">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h4 class="card-title">Add New Broker Reviews</h4>
                            {{-- <a href="" class="btn btn-primary waves-effect waves-light">Add New Broker Category</a> --}}
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ url('admin/broker-review-store') }}" class="needs-validation" novalidate="" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3 position-relative">
                                        <label for="">Select Broker</label>
                                        <select class="form-select" name="broker_id" aria-label="Default select example">
                                            <option>Select Broker</option>
                                            {{-- @foreach ($broker as $item )
                                                <option value="{{ $item->id }}">{{ $item->comp_name }}</option>
                                            @endforeach --}}

                                          </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="validationTooltip01">Review Title </label>
                                        <input type="text" class="form-control" id="validationTooltip01" name="title"  required="">
                                        <div class="invalid-tooltip">
                                            Please Add Category Name!
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="validationTooltip02">Review  Thumbnail</label>
                                        <input type="file" name="thumbnail" class="form-control" id="validationTooltip02" required="">
                                        <div class="invalid-tooltip">
                                            Please Add Category Image!
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <div>
                                                <label class="form-label" for="validationTooltip03">Add Tags (Optional)</label>
                                            </div>
                                            <select class="form-control multiOptionstags" name="meta_keywords[]" multiple="multiple">
                                                <option selected="selected">Category</option>
                                            </select>
                                        </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="validationTooltip03">Meta Description (Optional)</label>
                                        <textarea name="meta_description" id="" class="form-control" cols="30" rows="5">

                                        </textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="validationTooltip03">Broker Review Description</label>
                                        <textarea name="body" id="editor" class="form-control" cols="30" rows="5">
                                            @php
                                            $detailDescription = html_entity_decode($review->body);
                                            echo $detailDescription;
                                         @endphp
                                        </textarea>
                                    </div>
                                </div>


                            </div>
                            <div class="text-center">
                                <button class="btn btn-primary" type="submit">Submit form</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <!-- container-fluid -->
</div>




@endsection

@section('scripts')
@include('admin.broker.brokerreview.js.index')
<script>
    $(".multiOptionstags").select2({
    tags: true,
    tokenSeparators: [',', ' ']
})



</script>
@endsection
