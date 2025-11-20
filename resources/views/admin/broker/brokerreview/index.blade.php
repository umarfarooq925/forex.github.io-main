@extends('layouts.admin_layout')

@section('title', 'What Is My IP Address? (IPv4 & IPv6) - IP To Check')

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
                            <li class="breadcrumb-item active">Broker Review List</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        @include('flashmessage')

        <div class="row justify-content-center mt-5">
            <div class="col-md-10 col-sm-12 col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h4 class="card-title">Broker Review List</h4>
                            <a href="{{ url('admin/add-broker-reviews') }}" class="btn btn-primary waves-effect waves-light">Add Broker Review</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Broker Name</th>
                                    <th>Title</th>
                                    <th>Review Thumbnail</th>
                                    <th>Slug</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($brokerReview as $item)
                                    <tr>
                                        <td>
                                            {{ $item->id }}
                                        </td>
                                        <td>
                                            {{ $item->broker->comp_name }}
                                        </td>
                                        <td>
                                            {{ $item->title }}
                                        </td>
                                        <td>
                                            <img src="{{ asset('storage/' . $item->thumbnail) }}"
                                            alt="broker Image" class="" style="width:20%">
                                        </td>
                                        <td>
                                            {{ $item->slug }}
                                        </td>
                                        <td>
                                            <a href="{{ url('admin/broker-review-edit') }}/{{ $item->slug }}">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach



                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <!-- container-fluid -->
</div>




@endsection
