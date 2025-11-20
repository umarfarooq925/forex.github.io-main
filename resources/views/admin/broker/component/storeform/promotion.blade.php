<div class="row">
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-namecard-input" class="form-label">PROMOTIONS</label>
            <input type="text" class="form-control"
                placeholder="Enter your PROMOTIONS" name="comp_promotion" value="{{ old('comp_promotions') }}">
                @error('comp_promotion')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-namecard-input" class="form-label">READ REVIEW</label>
            <input type="text" class="form-control"
                placeholder="Enter your READ REVIEW" name="comp_review" value="{{ old('comp_review') }}">
                @error('comp_review')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-namecard-input" class="form-label">Referal Link</label>
            <input type="text" class="form-control"
                placeholder="Enter your Referal Link" name="comp_link" value="{{ old('comp_link') }}">
                @error('comp_link')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
        </div>
    </div>


</div>


