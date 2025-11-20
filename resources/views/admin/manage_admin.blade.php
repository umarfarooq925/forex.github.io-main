@extends('layouts.admin_layout')

@section('title', 'Admin Page')

@section('content')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Admin</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->
    <div class="row">

        <div class="col-md-12">
            <a href="" onclick="fetchForm(event,'{{route('storeadmin')}}','#md_add_admin','#bind_md_add_admin')" class="btn btn-sm btn-primary float-right mb-2">Add Admin</a>
        </div>

        <div class="col-md-12">
        
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Contact No</th>
                            <th>Email</th>
                            <th>Action</th>
                      
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    @foreach($user_list as $rows)
                        <tr>
                        
                        <td>{{$loop->iteration}}</td>
                        <td>{{$rows->name}}</td>
                        <td>{{$rows->mobile}}</td>
                        <td>{{$rows->email}}</td>
                        <td> <a href="" class="btn btn-sm btn-info" onclick="fetchForm(event,'{{route('updateadmin' , ['user_id' => $rows->id])}}','#md_update_admin','#bind_md_update_admin')" ><i class="fa fa-edit"></i></a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        
        </div>
    
    </div>

    </div>
    <!-- container-fluid -->
</div>


@endsection

@section('page_modal')

<div id="bind_md_add_admin"></div>
<div id="bind_md_update_admin"></div>

@endsection

@section('page_script')

@include('admin.script.admin_script')

@endsection
