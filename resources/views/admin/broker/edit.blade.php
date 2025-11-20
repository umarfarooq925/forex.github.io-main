@extends('layouts.admin_layout')

@section('title', 'Create Broker Category')

@section('stylefile')

    <!-- twitter-bootstrap-wizard css -->
    <link rel="stylesheet" href="{{ asset('admin-asset') }}/assets/libs/twitter-bootstrap-wizard/prettify.css">
    <style>
        .twitter-bs-wizard .twitter-bs-wizard-nav .nav-link::after {
    content: "";
    position: absolute;
    width: 52%!important;
    height: 2px;
    background-color: var(--bs-border-color);
    left: 73%!important;
    top: 50%;
    -webkit-transform: translateY(-50%);
    transform: translateY(-50%);
}
    </style>
@endsection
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
                                <li class="breadcrumb-item"><a href="{{ url('admin/broker') }}">Broker List</a></li>
                                <li class="breadcrumb-item active"><a href="#">Edit Broker </a></li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            @include('flashmessage')

            <div class="row mt-5">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Edit broker Broker</h4>
                        </div>
                        <div class="card-body">
                            <div id="basic-pills-wizard" class="twitter-bs-wizard">
                                <ul class="twitter-bs-wizard-nav nav nav-pills nav-justified">
                                    <li class="nav-item">
                                        <a href="#company-details" class="nav-link active" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="Company Details">
                                                <i class="bx bx-home-alt"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#company-deposit" class="nav-link" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="Deposit & WithDrawal">
                                                <i class="bx bx-briefcase-alt"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#commisions-fees" class="nav-link" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="COMMISSIONS & FEES ">
                                                <i class="mdi mdi-currency-usd"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#account-info" class="nav-link" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="Account Info ">
                                                <i class="mdi mdi-account-lock-open"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#tradeable-asset" class="nav-link" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="TRADABLE ASSETS ">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#trade-plateform" class="nav-link" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="TRADING PLATFORMS">
                                                <i class="mdi mdi-layers-triple"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#trade-feature" class="nav-link" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="TRADING FEATURES">
                                                <i class="mdi mdi-feature-search"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#support" class="nav-link" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="CUSTOMER SERVICE">
                                                <i class="bx bx-support"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#education" class="nav-link" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="RESEARCH & EDUCATION">
                                                <i class="mdi mdi-book-education-outline"></i>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#promotion" class="nav-link" data-toggle="tab">
                                            <div class="step-icon" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="" data-bs-original-title="PROMOTIONS">
                                                <i class="fas fa-bullhorn"></i>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                                <!-- wizard-nav -->

                                <form action="{{ url('admin/add-broker-store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="tab-content twitter-bs-wizard-tab-content">
                                        {{-- Company detail tab pane --}}
                                        <div class="tab-pane active" id="company-details">
                                            <div class="text-center mb-4">
                                                <h5>Company Details</h5>
                                                <p class="card-title-desc">Fill all information below</p>
                                            </div>
                                            @include('admin.broker.component.editform.comp-detail')
                                            <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                <li class="next"><a href="javascript: void(0);" class="btn btn-primary"
                                                        onclick="nextTab()">Next <i class="bx bx-chevron-right ms-1"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                        <!-- company deposit tab pane -->
                                        <div class="tab-pane" id="company-deposit">
                                            <div>
                                                <div class="text-center mb-4">
                                                    <h5>DEPOSIT & WITHDRAWAL</h5>
                                                    <p class="card-title-desc">Fill all information below</p>
                                                </div>
                                                @include('admin.broker.component.editform.comp-deposit')
                                                <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                    <li class="previous disabled"><a href="javascript: void(0);"
                                                            class="btn btn-primary" onclick="nextTab()"><i
                                                                class="bx bx-chevron-left me-1"></i> Previous</a></li>
                                                    <li class="next"><a href="javascript: void(0);" class="btn btn-primary"
                                                            onclick="nextTab()">Next <i
                                                                class="bx bx-chevron-right ms-1"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- commsions & fees tab pane -->
                                        <div class="tab-pane" id="commisions-fees">
                                            <div>
                                                <div class="text-center mb-4">
                                                    <h5>COMMISSIONS & FEES</h5>
                                                    <p class="card-title-desc">Fill all information below</p>
                                                </div>
                                                @include('admin.broker.component.editform.comision')
                                                <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                    <li class="previous disabled"><a href="javascript: void(0);"
                                                            class="btn btn-primary" onclick="nextTab()"><i
                                                                class="bx bx-chevron-left me-1"></i> Previous</a></li>
                                                    <li class="next"><a href="javascript: void(0);" class="btn btn-primary"
                                                            onclick="nextTab()">Next <i
                                                                class="bx bx-chevron-right ms-1"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- Account Info Tab Pane tab pane -->
                                        <div class="tab-pane" id="account-info">
                                            <div>
                                                <div class="text-center mb-4">
                                                    <h5>ACCOUNT INFORMATION</h5>
                                                    <p class="card-title-desc">Fill all information below</p>
                                                </div>
                                                @include('admin.broker.component.editform.account')
                                                <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                    <li class="previous disabled"><a href="javascript: void(0);"
                                                            class="btn btn-primary" onclick="nextTab()"><i
                                                                class="bx bx-chevron-left me-1"></i> Previous</a></li>
                                                    <li class="next"><a href="javascript: void(0);" class="btn btn-primary"
                                                            onclick="nextTab()">Next <i
                                                                class="bx bx-chevron-right ms-1"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- Tradeable Asset Tab Pane tab pane -->
                                        <div class="tab-pane" id="tradeable-asset">
                                            <div>
                                                <div class="text-center mb-4">
                                                    <h5>TRADABLE ASSETS</h5>
                                                    <p class="card-title-desc">Fill all information below</p>
                                                </div>
                                                @include('admin.broker.component.editform.tradeable-asset')
                                                <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                    <li class="previous disabled"><a href="javascript: void(0);"
                                                            class="btn btn-primary" onclick="nextTab()"><i
                                                                class="bx bx-chevron-left me-1"></i> Previous</a></li>
                                                    <li class="next"><a href="javascript: void(0);" class="btn btn-primary"
                                                            onclick="nextTab()">Next <i
                                                                class="bx bx-chevron-right ms-1"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- trading plateform Tab Pane tab pane -->
                                        <div class="tab-pane" id="trade-plateform">
                                            <div>
                                                <div class="text-center mb-4">
                                                    <h5>TRADING PLATFORMS  </h5>
                                                    <p class="card-title-desc">Fill all information below</p>
                                                </div>
                                                @include('admin.broker.component.editform.trading-plateform')
                                                <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                    <li class="previous disabled"><a href="javascript: void(0);"
                                                            class="btn btn-primary" onclick="nextTab()"><i
                                                                class="bx bx-chevron-left me-1"></i> Previous</a></li>
                                                    <li class="next"><a href="javascript: void(0);" class="btn btn-primary"
                                                            onclick="nextTab()">Next <i
                                                                class="bx bx-chevron-right ms-1"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- trading feature Tab Pane tab pane -->
                                        <div class="tab-pane" id="trade-feature">
                                            <div>
                                                <div class="text-center mb-4">
                                                    <h5>TRADING FEATURES  </h5>
                                                    <p class="card-title-desc">Fill all information below</p>
                                                </div>
                                                @include('admin.broker.component.editform.trading-feature')
                                                <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                    <li class="previous disabled"><a href="javascript: void(0);"
                                                            class="btn btn-primary" onclick="nextTab()"><i
                                                                class="bx bx-chevron-left me-1"></i> Previous</a></li>
                                                    <li class="next"><a href="javascript: void(0);" class="btn btn-primary"
                                                            onclick="nextTab()">Next <i
                                                                class="bx bx-chevron-right ms-1"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- Support Tab Pane tab pane -->
                                        <div class="tab-pane" id="support">
                                            <div>
                                                <div class="text-center mb-4">
                                                    <h5>CUSTOMER SERVICE </h5>
                                                    <p class="card-title-desc">Fill all information below</p>
                                                </div>
                                                @include('admin.broker.component.editform.support')
                                                <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                    <li class="previous disabled"><a href="javascript: void(0);"
                                                            class="btn btn-primary" onclick="nextTab()"><i
                                                                class="bx bx-chevron-left me-1"></i> Previous</a></li>
                                                    <li class="next"><a href="javascript: void(0);" class="btn btn-primary"
                                                            onclick="nextTab()">Next <i
                                                                class="bx bx-chevron-right ms-1"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                         <!-- research and education Tab Pane tab pane -->
                                         <div class="tab-pane" id="education">
                                            <div>
                                                <div class="text-center mb-4">
                                                    <h5>RESEARCH & EDUCATION </h5>
                                                    <p class="card-title-desc">Fill all information below</p>
                                                </div>
                                                @include('admin.broker.component.editform.education')
                                                <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                    <li class="previous disabled"><a href="javascript: void(0);"
                                                            class="btn btn-primary" onclick="nextTab()"><i
                                                                class="bx bx-chevron-left me-1"></i> Previous</a></li>
                                                    <li class="next"><a href="javascript: void(0);" class="btn btn-primary"
                                                            onclick="nextTab()">Next <i
                                                                class="bx bx-chevron-right ms-1"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>

                                        <!-- promotintab pane -->
                                        <div class="tab-pane" id="promotion">
                                            <div>
                                                <div class="text-center mb-4">
                                                    <h5>BPROMOTIONS</h5>
                                                    <p class="card-title-desc">Fill all information below</p>
                                                </div>
                                                    @include('admin.broker.component.editform.promotion')

                                                <ul class="pager wizard twitter-bs-wizard-pager-link">
                                                    <li class="previous disabled"><a href="javascript: void(0);"
                                                            class="btn btn-primary" onclick="nextTab()"><i
                                                                class="bx bx-chevron-left me-1"></i> Previous</a></li>
                                                    <li class="float-end"><a href="javascript: void(0);"
                                                        class="btn btn-primary" data-bs-toggle="modal"
                                                                    data-bs-target=".confirmModal">update Chnages</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- tab pane -->
                                        {{-- Confirm Model --}}
                                        <!-- Modal -->
                                        <div class="modal fade confirmModal" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header border-bottom-0">
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="text-center">
                                                            <div class="mb-3">
                                                                <i class="bx bx-check-circle display-4 text-success"></i>
                                                            </div>
                                                            <h5>Confirm Save Changes</h5>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer justify-content-center">
                                                        <button type="button" class="btn btn-light w-md" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary w-md" data-bs-dismiss="modal"
                                                            onclick="nextTab()">Save changes</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                                <!-- end tab content -->
                            </div>
                        </div>
                        <!-- end card body -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>


        </div>
        <!-- container-fluid -->
    </div>





@endsection

@section('scripts')


    <!-- twitter-bootstrap-wizard js -->
    <script src="{{ asset('admin-asset') }}/assets/libs/twitter-bootstrap-wizard/jquery.bootstrap.wizard.min.js"></script>
    <script src="{{ asset('admin-asset') }}/assets/libs/twitter-bootstrap-wizard/prettify.js"></script>

    <!-- form wizard init -->
    <script src="{{ asset('admin-asset') }}/assets/js/pages/form-wizard.init.js"></script>

    <script>
        $(".multitadeoptions").select2({
            tags: true,
            tokenSeparators: [',', ' ']
        })
    </script>
@endsection
