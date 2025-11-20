@extends('layouts.admin_layout')

@section('title', 'Create Broker Category')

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
                            <li class="breadcrumb-item active"><a href="{{ url('dashboard/broker-category-list') }}">Broker Categories List</a></li>
                            <li class="breadcrumb-item active"><a href="#">Edit Broker Categories</a></li>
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
                            <h4 class="card-title">Edit New Broker Categories</h4>
                            {{-- <a href="" class="btn btn-primary waves-effect waves-light">Edit New Broker Category</a> --}}
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ url('admin/broker-category-update') }}/{{ $category->slug }}" class="needs-validation" novalidate="" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="validationTooltip01">Broker Category Name </label>
                                        <input type="text" class="form-control" value="{{ $category->broker_category_name }}" id="validationTooltip01" placeholder="First name" name="broker_category_name"  required="">
                                        <div class="invalid-tooltip">
                                            Please Edit Category Name!
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="validationTooltip02">Category Image</label>
                                        <img src="{{ asset('storage/' . $category->broker_category_image) }}"
                                            alt="brand Image" class="w-50">
                                        <input type="file" name="broker_category_image" class="form-control" >
                                        <div class="invalid-tooltip">
                                            Please Edit Category Image!
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <div>
                                            <label class="form-label" for="validationTooltip03">Edit Tags (Optional)</label>
                                        </div>
                                        <select class="form-control multiOptionstags" name="meta_keywords[]" multiple="multiple">
                                            <option selected="selected">Category</option>
                                          </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="validationTooltip03">Meta Description (Optional)</label>
                                        <textarea name="meta_description" id="" class="form-control" cols="30" rows="5"></textarea>
                                    </div>
                                </div>

                            </div> --}}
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
<script>
    $(".multiOptionstags").select2({
    tags: true,
    tokenSeparators: [',', ' ']
})
</script>
@endsection
