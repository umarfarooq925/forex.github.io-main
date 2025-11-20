<div class="row">
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-pancard-input" class="form-label">DEPOSIT OPTIONS</label>
            <input type="text" class="form-control"
                 placeholder="Enter Deposit Option" name="comp_deposit" value="{{ old('comp_deposit') }}">
            @error('comp_deposit')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">WITHDRAWAL OPTIONS</label>
            <input type="text" class="form-control"
                placeholder="Enter WITHDRAWAL OPTIONS." name="comp_withdrawal" value="{{ old('comp_withdrawal') }}">
            @error('comp_withdrawal')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
