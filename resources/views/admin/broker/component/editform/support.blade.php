<style>
    .select2-selection{
        width: 564px!important
    }
</style>

<div class="row">
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-pancard-input" class="form-label">24H SUPPORT</label>
            <input type="text" class="form-control"
                 readonly  name="comp_24_support" value="{{ $broker->comp_24_support}}">
            @error('comp_24_support')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SUPPORT DURING WEEKENDS</label>
            <input type="text" class="form-control"
                readonly  name="comp_support_weekend" value="{{ $broker->comp_support_weekend}}">
            @error('comp_support_weekend')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">LIVE CHAT</label>
            <input type="text" class="form-control"
                readonly  name="comp_support_chat" value="{{ $broker->comp_support_chat}}">
            @error('comp_support_chat')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="form-group mb-3">
            <div>
                <label for="basicpill-vatno-input" class="form-label">CUSTOMER SUPPORT LANGUAGES    </label>
            </div>
                <select class="form-control multitadeoptions" readonly name="comp_support_languages[]" multiple="multiple">
                    {{-- @foreach ($broker-> as $item)
                    <option selected="selected">{{ $item->comp_support_languages }}</option>
                    @endforeach --}}

                </select>
            @error('comp_support_languages')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>



