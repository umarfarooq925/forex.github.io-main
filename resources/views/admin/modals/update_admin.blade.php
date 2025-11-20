<!-- Modal -->
<div class="modal fade" id="md_update_admin" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
        
        <form action="{{url('admin/updateadmin')}}" method="post" id="form_md_update_admin">
                        @csrf
            <div class="modal-header">
                <h5 class="modal-title text-orange" id="exampleModalLongTitle">Update Admin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
               
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-6">
                                    <label class="col-form-label font-weight-bold"> Name: <i style = "color:red;">*</i></label>
                                    <small class="form-errors pull-right req text-danger" value="*">{{ $errors->first('full_name',":message") }}</small>
                                    <div class="input-group">
                                        <input type="text" name="name" class="form-control form-control-sm" value="{{$user->name}}" placeholder="Full Name">
                             
                                    </div>
                                </div>
                                <!--end::Group-->

                                <div class="col-sm-6 col-md-12 col-lg-6">
                                        <label class="col-form-label font-weight-bold">Contact No. <i style = "color:red;">*</i></label>
                                        <small class="form-errors pull-right req text-danger" value="*">{{ $errors->first('contact',":message") }}</small>

                                        <div class="input-group">
                                         <input name="contact" type="text" class="form-control form-control-sm" value="{{$user->mobile}}" placeholder="Contact No">
                                        
                                        </div>
                                </div>

                                <div class="col-sm-12 col-md-12 col-lg-12">
                                        <label class="col-form-label font-weight-bold">Email <i style = "color:red;">*</i></label>
                                        <small class="form-errors pull-right req text-danger" value="*">{{ $errors->first('contact',":message") }}</small>

                                        <div class="input-group">
                                         <input name="email" type="text" class="form-control form-control-sm" value="{{$user->email}}" placeholder="Email">
                                        
                                        </div>
                                </div>

                            </div>
                        
                    
                   
            </div>
            <div class="modal-footer">
            <input type="hidden" name="user_id" value="{{$user->id}}">
                <button class="float-right btn btn-success" onclick="submitForm(event,this,'#form_md_update_admin')">Update</button>
            </div>
            </form>

        </div>
    </div>
</div>

