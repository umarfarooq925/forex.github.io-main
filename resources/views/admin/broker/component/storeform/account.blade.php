<div class="row">
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-pancard-input" class="form-label">
                TRADING DESK TYPE</label>
            <input type="text" class="form-control"
                 placeholder="Enter TRADING DESK TYPE" name="comp_desk_trade" value="{{ old('comp_desk_trade') }}">
            @error('comp_desk_trade')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">MINIMUM DEPOSIT</label>
            <input type="text" class="form-control"
                placeholder="Enter MIN DEPOSIT." name="comp_min_deposit" value="{{ old('comp_min_deposit') }}">
            @error('comp_min_deposit')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">MAX LEVERAGE</label>
            <input type="text" class="form-control"
                placeholder="Enter MAX LEVERAGE." name="comp_max_levarage" value="{{ old('comp_max_levarage') }}">
            @error('comp_max_levarage')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">MINI ACCOUNT</label>
            <input type="text" class="form-control"
                placeholder="Enter MINI ACCOUNT." name="comp_mini_account" value="{{ old('comp_mini_account') }}">
            @error('comp_mini_account')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">PREMIUM ACCOUNT</label>
            <input type="text" class="form-control"
                placeholder="Enter PREMIUM ACCOUNT." name="comp_premium_account" value="{{ old('comp_premium_account') }}">
            @error('comp_premium_account')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">DEMO ACCOUNT</label>
            <input type="text" class="form-control"
                placeholder="Enter DEMO ACCOUNT." name="comp_demo_account" value="{{ old('comp_demo_account') }}">
            @error('comp_demo_account')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">ISLAMIC ACCOUNT</label>
            <input type="text" class="form-control"
                placeholder="Enter ISLAMIC ACCOUNT." name="comp_islamic_account" value="{{ old('comp_islamic_account') }}">
            @error('comp_islamic_account')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SEGREGATED ACCOUNT</label>
            <input type="text" class="form-control"
                placeholder="Enter SEGREGATED ACCOUNT." name="comp_segregated_account" value="{{ old('comp_segregated_account') }}">
            @error('comp_segregated_account')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">MANAGED ACCOUNT</label>
            <input type="text" class="form-control"
                placeholder="Enter MANAGED ACCOUNT." name="comp_managed_account" value="{{ old('comp_managed_account') }}">
            @error('comp_managed_account')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SUITABLE FOR BEGINNERS</label>
            <input type="text" class="form-control"
                placeholder="Enter SUITABLE FOR BEGINNERS." name="comp_beginner_suitable" value="{{ old('comp_beginner_suitable') }}">
            @error('comp_beginner_suitable')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SUITABLE FOR PROFESSIONALS</label>
            <input type="text" class="form-control"
                placeholder="Enter SUITABLE FOR PROFESSIONALS." name="comp_professional_suitable" value="{{ old('comp_professional_suitable') }}">
            @error('comp_professional_suitable')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SUITABLE FOR SCALPING</label>
            <input type="text" class="form-control"
                placeholder="Enter SUITABLE FOR SCALPING." name="comp_scalping_suitable" value="{{ old('comp_scalping_suitable') }}">
            @error('comp_scalping_suitable')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SUITABLE FOR DAILY TRADING</label>
            <input type="text" class="form-control"
                placeholder="Enter SUITABLE FOR DAILY TRADING." name="comp_daily_suitable" value="{{ old('comp_daily_suitable') }}">
            @error('comp_daily_suitable')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SUITABLE FOR WEEKLY TRADING</label>
            <input type="text" class="form-control"
                placeholder="Enter SUITABLE FOR WEEKLY TRADING." name="comp_weekly_suitable" value="{{ old('comp_weekly_suitable') }}">
            @error('comp_weekly_suitable')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SUITABLE FOR SWING TRADING</label>
            <input type="text" class="form-control"
                placeholder="Enter SUITABLE FOR SWING TRADING." name="comp_swing_suitable" value="{{ old('comp_swing_suitable') }}">
            @error('comp_swing_suitable')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
