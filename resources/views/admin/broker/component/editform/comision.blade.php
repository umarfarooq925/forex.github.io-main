<div class="row">
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-pancard-input" class="form-label">Commisions</label>
            <input type="text" class="form-control"
                 readonly name="comp_commission" value="{{ $broker->comp_commission }}">
            @error('comp_commission')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">Spread</label>
            <input type="text" class="form-control"
                readonly name="comp_spread" value="{{ $broker->comp_spread }}">
            @error('comp_spread')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
