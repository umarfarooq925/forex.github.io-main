<div class="row">
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-pancard-input" class="form-label">
                EDUCATIONAL SERVICES</label>
            <input type="text" class="form-control"
                 readonly  name="comp_education_services" value="{{ $broker->comp_education_services}}">
            @error('comp_education_services')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SOCIAL TRADING / COPY TRADING</label>
            <input type="text" class="form-control"
                readonly  name="comp_social_trading" value="{{ $broker->comp_social_trading}}">
            @error('comp_social_trading')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADING SIGNALS</label>
            <input type="text" class="form-control"
                readonly  name="comp_trading_signals" value="{{ $broker->comp_trading_signals}}">
            @error('comp_trading_signals')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">EMAIL ALERTS</label>
            <input type="text" class="form-control"
                readonly  name="comp_email_alerts" value="{{ $broker->comp_email_alerts}}">
            @error('comp_email_alerts')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">Guaranteed STOP LOSS</label>
            <input type="text" class="form-control"
                readonly  name="comp_guranted_stop_loss" value="{{ $broker->comp_guranted_stop_loss}}">
            @error('comp_guranted_stop_loss')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">Guaranteed LIMIT ORDERS</label>
            <input type="text" class="form-control"
                readonly  name="comp_guranted_limited_orders" value="{{ $broker->comp_guranted_limited_orders}}">
            @error('comp_guranted_limited_orders')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">Guaranteed FILLS/LIQUIDITY</label>
            <input type="text" class="form-control"
                readonly  name="comp_guaranted_liquidity" value="{{ $broker->comp_guaranted_liquidity}}">
            @error('comp_guaranted_liquidity')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">OCO ORDERS</label>
            <input type="text" class="form-control"
                readonly  name="comp_oco_orders" value="{{ $broker->comp_oco_orders}}">
            @error('comp_oco_orders')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRAILING SP/TP</label>
            <input type="text" class="form-control"
                readonly  name="comp_trailings_sp_tp" value="{{ $broker->comp_trailings_sp_tp}}">
            @error('comp_trailings_sp_tp')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">AUTOMATED TRADING</label>
            <input type="text" class="form-control"
                readonly  name="comp_automated_trading" value="{{ $broker->comp_automated_trading}}">
            @error('comp_automated_trading')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">API TRADING</label>
            <input type="text" class="form-control"
                readonly  name="comp_api_trading" value="{{ $broker->comp_api_trading}}">
            @error('comp_api_trading')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">VPS SERVICES</label>
            <input type="text" class="form-control"
                readonly  name="comp_vps_services" value="{{ $broker->comp_vps_services}}">
            @error('comp_vps_services')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADING FROM CHART</label>
            <input type="text" class="form-control"
                readonly  name="comp_trading_chart" value="{{ $broker->comp_trading_chart}}">
            @error('comp_trading_chart')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">INTEREST ON MARGIN</label>
            <input type="text" class="form-control"
                readonly  name="comp_interest_margin" value="{{ $broker->comp_interest_margin}}">
            @error('comp_interest_margin')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">OFFERS HEDGING</label>
            <input type="text" class="form-control"
                readonly  name="comp_offer_hedging" value="{{ $broker->comp_offer_hedging}}">
            @error('comp_offer_hedging')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">OFFERS PROMOTIONS</label>
            <input type="text" class="form-control"
                readonly  name="comp_promotions" value="{{ $broker->comp_promotions}}">
            @error('comp_promotions')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">ONE-CLICK TRADING</label>
            <input type="text" class="form-control"
                readonly  name="comp_one_click" value="{{ $broker->comp_one_click}}">
            @error('comp_one_click')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">EXPERT ADVISORS (EA)</label>
            <input type="text" class="form-control"
                readonly  name="comp_advisors" value="{{ $broker->comp_advisors}}">
            @error('comp_advisors')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">OTHER TRADING FEATURES</label>
            <input type="text" class="form-control"
                readonly  name="comp_other_features" value="{{ $broker->comp_other_features}}">
            @error('comp_other_features')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
