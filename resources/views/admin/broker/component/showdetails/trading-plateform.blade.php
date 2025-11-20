<style>
    .select2-selection{
        width: 564px!important
    }
</style>

<div class="row">
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-pancard-input" class="form-label">TRADING PLATFORMS</label>
            <input type="text" class="form-control"
                 readonly  name="comp_trade_platform" value="{{ $broker->comp_trade_platform}}">
            @error('comp_trade_platform')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">OS COMPATIBILITY</label>
            <input type="text" class="form-control"
                readonly  name="comp_os_compatibility" value="{{ $broker->comp_os_compatibility}}">
            @error('comp_os_compatibility')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">MOBILE TRADING</label>
            <input type="text" class="form-control"
                readonly  name="comp_trade_mobile" value="{{ $broker->comp_trade_mobile}}">
            @error('comp_trade_mobile')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="form-group mb-3">
            <div>
                <label for="basicpill-vatno-input" class="form-label">TRADING PLATFORM SUPPORTED LANGUAGES</label>
            </div>
                    {{-- <select class="form-control multitadeoptions" name="comp_trade_language[]" multiple="multiple">
                        @foreach ($broker as $item)
                        <option selected="selected">{{ $item->comp_trade_language }}</option>
                        @endforeach

                    </select> --}}

            @error('comp_trade_language')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>



