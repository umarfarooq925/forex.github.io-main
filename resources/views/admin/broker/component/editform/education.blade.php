<div class="row">
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-pancard-input" class="form-label">DAILY MARKET COMMENTARY</label>
            <input type="text" class="form-control"
                 readonly  name="comp_market_commentary" value="{{ $broker->comp_market_commentary}}">
            @error('comp_market_commentary')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NEWS (TOP-TIER SOURCES)</label>
            <input type="text" class="form-control"
                readonly  name="comp_news" value="{{ $broker->comp_news}}">
            @error('comp_news')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">AUTOCHARTIST</label>
            <input type="text" class="form-control"
                readonly  name="comp_auto_chartist" value="{{ $broker->comp_auto_chartist}}">
            @error('comp_auto_chartist')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADING CENTRAL (RECOGNIA)</label>
            <input type="text" class="form-control"
                readonly  name="comp_trading_central" value="{{ $broker->comp_trading_central}}">
            @error('comp_trading_central')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">DELKOS RESEARCH</label>
            <input type="text" class="form-control"
                readonly  name="comp_delkos_research" value="{{ $broker->comp_delkos_research}}">
            @error('comp_delkos_research')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">ACUITY TRADING</label>
            <input type="text" class="form-control"
                readonly  name="comp_acuity_trading" value="{{ $broker->comp_acuity_trading}}">
            @error('comp_acuity_trading')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">WEBINARS</label>
            <input type="text" class="form-control"
                readonly  name="comp_webinars" value="{{ $broker->comp_webinars}}">
            @error('comp_webinars')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">VIDEO EDUCATION</label>
            <input type="text" class="form-control"
                readonly  name="comp_education" value="{{ $broker->comp_education}}">
            @error('comp_education')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-6">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">ECONOMIC CALENDAR</label>
            <input type="text" class="form-control"
                readonly  name="comp_economic_calendar" value="{{ $broker->comp_economic_calendar}}">
            @error('comp_economic_calendar')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

</div>



