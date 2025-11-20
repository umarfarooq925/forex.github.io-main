<div class="row">
    <div class="col-lg-6">
        <div class="form-group mb-3">
            <label for="">Broker Name</label>

                <input type="text" readonly class="form-control" value="{{ $broker->brokerCategory->broker_category_name }}">

            @error('broker_category_id')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-firstname-input" class="form-label">Company
                Name</label>
            <input type="text" class="form-control"
                value="{{ $broker->comp_name }}" name="comp_name"
                id="basicpill-firstname-input" readonly>
            @error('comp_name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-lastname-input" class="form-label">Company
                Logo</label>
                <img src="{{ asset('storage/' . $broker->comp_logo) }}"
                        alt="broker Image" class="" style="width:20%">
            {{-- <input type="file" class="form-control" name="comp_logo"
                id="basicpill-lastname-input" readonly> --}}
            @error('comp_logo')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-phoneno-input" class="form-label">Company
                Regulations</label>
            <input type="text" class="form-control" name="comp_regulations"
                value="{{ $broker->comp_regulations }}" id="basicpill-phoneno-input"
                readonly>
            @error('comp_regulations')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-email-input" class="form-label">Company
                Headquaters</label>
            <input type="text" class="form-control" name="comp_headquaters"
                value="{{ $broker->comp_headquaters}}" id="basicpill-email-input"
                readonly>
            @error('comp_headquaters')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-address-input" class="form-label">Company
                Foundation
                Year</label>
            <input type="number" class="form-control"
                name="comp_foundation_year"
                value="{{ $broker->comp_foundation_year }}"
                id="basicpill-email-input"
                readonly>
            @error('comp_foundation_year')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-address-input" class="form-label">Company
                Traded</label>
            <input type="text" class="form-control" name="comp_traded"
                value="{{ $broker->comp_traded }}"
                readonly>
            @error('comp_traded')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-address-input" class="form-label">Company
                Employees</label>
            <input type="text" class="form-control" name="comp_employees"
                value="{{ $broker->comp_employees }}"
                readonly>
            @error('comp_employees')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
