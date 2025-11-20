<div class="row">
    <div class="col-lg-6">
        <div class="form-group mb-3">
            <label for="">Select Broker</label>
            <select class="form-select" name="broker_category_id"
                aria-label="Default select example">
                <option selected>Select Broker</option>
                @foreach ($brokerCategory as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->broker_category_name }}</option>
                @endforeach
            </select>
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
                value="{{ old('comp_name') }}" name="comp_name"
                id="basicpill-firstname-input" placeholder="Enter Your First Name">
            @error('comp_name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-lastname-input" class="form-label">Company
                Logo</label>
            <input type="file" class="form-control" name="comp_logo"
                id="basicpill-lastname-input" placeholder="Enter Your Company Name">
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
                value="{{ old('comp_regulations') }}" id="basicpill-phoneno-input"
                placeholder="Enter your Company Regulations.">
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
                value="{{ old('comp_headquaters') }}" id="basicpill-email-input"
                placeholder="Enter Company Headquaters">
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
                value="{{ old('comp_foundation_year') }}"
                id="basicpill-email-input"
                placeholder="Enter Company  Foundation Year">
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
                value="{{ old('comp_traded') }}"
                placeholder="Enter Company  Foundation Year">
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
                value="{{ old('comp_employees') }}"
                placeholder="Enter Company  Foundation Year">
            @error('comp_employees')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
