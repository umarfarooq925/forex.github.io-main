@extends('layouts.admin_layout')

@section('title', 'Brokers List')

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
                            <li class="breadcrumb-item active">Broker list</li>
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
                            <h4 class="card-title">Broker List</h4>
                            <a href="{{ url('admin/add-broker') }}" class="btn btn-primary waves-effect waves-light">Add New Broker</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Broker Name</th>
                                    {{-- <th>Broker Image</th> --}}
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($brokers as $item)
                                    <tr>
                                        <td>
                                            {{ $item->id }}
                                        </td>
                                        <td>
                                            {{ $item->comp_name }}
                                        </td>
                                        {{-- <td>
                                            <img src="{{ asset('storage/' . $item->comp_logo) }}"
                                            alt="broker Image" class="" style="width:20%">
                                        </td> --}}
                                        <td>
                                            {{ $item->slug }}
                                        </td>
                                        <td>
                                            @if($item->is_publish == 1)
                                                <span class="badge rounded-pill badge-soft-success">Published</span>
                                                @else
                                                <span class="badge rounded-pill badge-soft-danger">Publish</span>
                                            @endif
                                            @if($item->status == 1)
                                            <span class="badge rounded-pill badge-soft-success">Active</span>
                                                @else
                                                <span class="badge rounded-pill badge-soft-danger">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ url('admin/broker-edit') }}/{{ $item->slug }}" class="btn btn-soft-warning waves-effect waves-light">
                                                <i class="bx bx-edit font-size-16 align-middle"></i>
                                            </a>
                                            <a href="{{ url('admin/broker-details') }}/{{ $item->slug }}" class="btn btn-soft-info waves-effect waves-light">
                                                <i class="mdi mdi-eye font-size-16 align-middle"></i>
                                            </a>

                                            @if($item->is_publish == 1 )
                                                <a href="{{ url('admin/broker-publish') }}/{{ $item->slug }}" class="badge rounded-pill badge-soft-danger">
                                                    Banned

                                                </a>
                                                @else
                                                <a href="{{ url('admin/broker-publish') }}/{{ $item->slug }}" class="badge rounded-pill badge-soft-success">
                                                    Publish
                                                </a>
                                            @endif
                                            @if($item->status == 1 )
                                                <a href="{{ url('admin/broker-active') }}/{{ $item->slug }}" class="badge rounded-pill badge-soft-danger">
                                                    Deactive
                                                </a>
                                                @else
                                                <a href="{{ url('admin/broker-active') }}/{{ $item->slug }}" class="badge rounded-pill badge-soft-success">

                                                    Active
                                                </a>
                                            @endif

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
