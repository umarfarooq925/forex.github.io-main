<div class="row">
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-pancard-input" class="form-label">
                TRADES CURRENCIES</label>
            <input type="text" class="form-control"
                 placeholder="Enter TRADES CURRENCIES" name="comp_trade_currency" value="{{ old('comp_trade_currency') }}">
            @error('comp_trade_currency')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADES COMMODITIES</label>
            <input type="text" class="form-control"
                placeholder="Enter TRADES COMMODITIES." name="comp_trade_commodities" value="{{ old('comp_trade_commodities') }}">
            @error('comp_trade_commodities')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADES INDICES</label>
            <input type="text" class="form-control"
                placeholder="Enter TRADES INDICES." name="comp_trade_indices" value="{{ old('comp_trade_indices') }}">
            @error('comp_trade_indices')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADES STOCKS</label>
            <input type="text" class="form-control"
                placeholder="Enter TRADES STOCKS." name="comp_trade_stocks" value="{{ old('comp_trade_stocks') }}">
            @error('comp_trade_stocks')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADES CRYPTOCURRENCY</label>
            <input type="text" class="form-control"
                placeholder="Enter TRADES CRYPTOCURRENCY." name="comp_crypto_currency" value="{{ old('comp_crypto_currency') }}">
            @error('comp_crypto_currency')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADES ETF'S</label>
            <input type="text" class="form-control"
                placeholder="Enter TRADES ETF'S." name="comp_trade_etfs" value="{{ old('comp_trade_etfs') }}">
            @error('comp_trade_etfs')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADES BONDS</label>
            <input type="text" class="form-control"
                placeholder="Enter TRADES BONDS." name="comp_trade_bonds" value="{{ old('comp_trade_bonds') }}">
            @error('comp_trade_bonds')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADES FUTURES</label>
            <input type="text" class="form-control"
                placeholder="Enter TRADES FUTURES." name="comp_trade_future" value="{{ old('comp_trade_future') }}">
            @error('comp_trade_future')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">TRADES OPTIONS</label>
            <input type="text" class="form-control"
                placeholder="Enter TRADES OPTIONS." name="comp_trade_options" value="{{ old('comp_trade_options') }}">
            @error('comp_trade_options')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">SUPPORTED CRYPTOCOINS</label>
            <input type="text" class="form-control"
                placeholder="Enter SUPPORTED CRYPTOCOINS." name="comp_cryptocoins_support" value="{{ old('comp_cryptocoins_support') }}">
            @error('comp_cryptocoins_support')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NUMBER OF TRADABLE ASSETS</label>
            <input type="text" class="form-control"
                placeholder="Enter NUMBER OF TRADABLE ASSETS." name="comp_tradable_assets" value="{{ old('comp_tradable_assets') }}">
            @error('comp_tradable_assets')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NUMBER OF CURRENCY PAIRS</label>
            <input type="text" class="form-control"
                placeholder="Enter NUMBER OF CURRENCY PAIRS." name="comp_currency_pairs" value="{{ old('comp_currency_pairs') }}">
            @error('comp_currency_pairs')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NUMBER OF CRYPTOCURRENCIES</label>
            <input type="text" class="form-control"
                placeholder="Enter NUMBER OF CRYPTOCURRENCIES." name="comp_crypto_currencies" value="{{ old('comp_crypto_currencies') }}">
            @error('comp_crypto_currencies')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NUMBER OF STOCKS</label>
            <input type="text" class="form-control"
                placeholder="Enter NUMBER OF STOCKS." name="comp_no_stocks" value="{{ old('comp_no_stocks') }}">
            @error('comp_no_stocks')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NUMBER OF INDICES</label>
            <input type="text" class="form-control"
                placeholder="Enter NUMBER OF INDICES." name="comp_no_indices" value="{{ old('comp_no_indices') }}">
            @error('comp_no_indices')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NUMBER OF COMMODITIES</label>
            <input type="text" class="form-control"
                placeholder="Enter NUMBER OF COMMODITIES." name="comp_no_commodities" value="{{ old('comp_no_commodities') }}">
            @error('comp_no_commodities')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NUMBER OF FUTURES</label>
            <input type="text" class="form-control"
                placeholder="Enter NUMBER OF FUTURES." name="comp_no_futures" value="{{ old('comp_no_futures') }}">
            @error('comp_no_futures')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NUMBER OF OPTIONS</label>
            <input type="text" class="form-control"
                placeholder="Enter NUMBER OF OPTIONS." name="comp_no_options" value="{{ old('comp_no_options') }}">
            @error('comp_no_options')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label for="basicpill-vatno-input" class="form-label">NUMBER OF BONDS</label>
            <input type="text" class="form-control"
                placeholder="Enter NUMBER OF BONDS." name="comp_no_bonds" value="{{ old('comp_no_bonds') }}">
            @error('comp_no_bonds')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
