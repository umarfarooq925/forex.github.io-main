<?php

namespace App\Http\Requests\Admin\Broker;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'comp_name' => 'required',
            'comp_logo' => 'required',
            'comp_regulations' => 'required',
            'comp_headquaters' => 'required',
            'comp_foundation_year' => 'required',
            'comp_traded' => 'required',
            'comp_employees' => 'required',
            'comp_deposit' => 'required',
            'comp_withdrawal' => 'required',
            'comp_commission' => 'required',
            'comp_spread' => 'required',
            'comp_desk_trade' => 'required',
            'comp_min_deposit' => 'required',
            'comp_max_levarage' => 'required',
            'comp_mini_account' => 'required',
            'comp_premium_account' => 'required',
            'comp_demo_account' => 'required',
            'comp_islamic_account' => 'required',
            'comp_segregated_account' => 'required',
            'comp_managed_account' => 'required',
            'comp_beginner_suitable' => 'required',
            'comp_professional_suitable' => 'required',
            'comp_scalping_suitable' => 'required',
            'comp_daily_suitable' => 'required',
            'comp_weekly_suitable' => 'required',
            'comp_swing_suitable' => 'required',
            'comp_trade_currency' => 'required',
            'comp_trade_commodities' => 'required',
            'comp_trade_indices' => 'required',
            'comp_trade_stocks' => 'required',
            'comp_crypto_currency' => 'required',
            'comp_trade_etfs' => 'required',
            'comp_trade_bonds' => 'required',
            'comp_trade_future' => 'required',
            'comp_trade_options' => 'required',
            'comp_cryptocoins_support' => 'required',
            'comp_tradable_assets' => 'required',
            'comp_currency_pairs' => 'required',
            'comp_crypto_currencies' => 'required',
            'comp_no_stocks' => 'required',
            'comp_no_indices' => 'required',
            'comp_no_commodities' => 'required',
            'comp_no_futures' => 'required',
            'comp_no_options' => 'required',
            'comp_no_bonds' => 'required',
            'comp_trade_platform' => 'required',
            'comp_os_compatibility' => 'required',
            'comp_trade_mobile' => 'required',
            'comp_trade_language' => 'required',
            'comp_education_services' => 'required',
            'comp_social_trading' => 'required',
            'comp_trading_signals' => 'required',
            'comp_email_alerts' => 'required',
            'comp_guranted_stop_loss' => 'required',
            'comp_guranted_limited_orders' => 'required',
            'comp_guaranted_liquidity' => 'required',
            'comp_oco_orders' => 'required',
            'comp_trailings_sp_tp' => 'required',
            'comp_automated_trading' => 'required',
            'comp_api_trading' => 'required',
            'comp_vps_services' => 'required',
            'comp_trading_chart' => 'required',
            'comp_interest_margin' => 'required',
            'comp_offer_hedging' => 'required',
            'comp_promotion' => 'required',
            'comp_one_click' => 'required',
            'comp_advisors' => 'required',
            'comp_other_features' => 'required',
            'comp_support_languages' => 'required',
            'comp_24_support' => 'required',
            'comp_support_weekend' => 'required',
            'comp_support_chat' => 'required',
            'comp_market_commentary' => 'required',
            'comp_news' => 'required',
            'comp_auto_chartist' => 'required',
            'comp_trading_central' => 'required',
            'comp_delkos_research' => 'required',
            'comp_acuity_trading' => 'required',
            'comp_webinars' => 'required',
            'comp_education' => 'required',
            'comp_economic_calendar' => 'required',
            'comp_promotions' => 'required',
            'comp_review' => 'required',
            'comp_link' => 'required',
        ];
    }
}
