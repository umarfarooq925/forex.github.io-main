<!-- Modal -->
<div class="modal fade" id="md_add_admin" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-orange" id="exampleModalLongTitle">Add Admin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
               
                        <form action="{{route('storeadmin')}}" method="post" id="form_md_add_admin">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-6">
                                    <label class="col-form-label font-weight-bold"> Name: <i style = "color:red;">*</i></label>
                                    <small class="form-errors pull-right req text-danger" value="*">{{ $errors->first('full_name',":message") }}</small>
                                    <div class="input-group">
                                        <input type="text" name="name" class="form-control form-control-sm" value="" placeholder="Full Name">
                             
                                    </div>
                                </div>
                                <!--end::Group-->

                                <div class="col-sm-6 col-md-12 col-lg-6">
                                        <label class="col-form-label font-weight-bold">Contact No. <i style = "color:red;">*</i></label>
                                        <small class="form-errors pull-right req text-danger" value="*">{{ $errors->first('contact',":message") }}</small>

                                        <div class="input-group">
                                         <input name="contact" type="text" class="form-control form-control-sm" value="" placeholder="Contact No">
                                        
                                        </div>
                                </div>

                                <div class="col-sm-12 col-md-12 col-lg-12">
                                        <label class="col-form-label font-weight-bold">Email <i style = "color:red;">*</i></label>
                                        <small class="form-errors pull-right req text-danger" value="*">{{ $errors->first('contact',":message") }}</small>

                                        <div class="input-group">
                                         <input name="email" type="text" class="form-control form-control-sm" value="" placeholder="Email">
                                        
                                        </div>
                                </div>

                            </div>
                        
                        </form>
                    
                   
            </div>
            <div class="modal-footer">
                <button class="float-right btn btn-success" onclick="submitForm(event,this,'#form_md_add_admin')">Submit</button>
            </div>

        </div>
    </div>
</div>

