<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Broker extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
            'broker_category_id',
            'slug',
            'meta_tags',
            'meta_description',
            'comp_name' ,
            'comp_logo' ,
            'comp_regulations' ,
            'comp_headquaters' ,
            'comp_foundation_year' ,
            'comp_traded' ,
            'comp_employees' ,
            'comp_deposit' ,
            'comp_withdrawal' ,
            'comp_commission' ,
            'comp_spread' ,
            'comp_desk_trade' ,
            'comp_min_deposit' ,
            'comp_max_levarage' ,
            'comp_mini_account' ,
            'comp_premium_account' ,
            'comp_demo_account' ,
            'comp_islamic_account' ,
            'comp_segregated_account' ,
            'comp_managed_account' ,
            'comp_beginner_suitable' ,
            'comp_professional_suitable' ,
            'comp_scalping_suitable' ,
            'comp_daily_suitable' ,
            'comp_weekly_suitable' ,
            'comp_swing_suitable' ,
            'comp_trade_currency' ,
            'comp_trade_commodities' ,
            'comp_trade_indices' ,
            'comp_trade_stocks' ,
            'comp_crypto_currency' ,
            'comp_trade_etfs' ,
            'comp_trade_bonds' ,
            'comp_trade_future' ,
            'comp_trade_options' ,
            'comp_cryptocoins_support' ,
            'comp_tradable_assets' ,
            'comp_currency_pairs' ,
            'comp_crypto_currencies' ,
            'comp_no_stocks' ,
            'comp_no_indices' ,
            'comp_no_commodities' ,
            'comp_no_futures' ,
            'comp_no_options' ,
            'comp_no_bonds' ,
            'comp_trade_platform' ,
            'comp_os_compatibility' ,
            'comp_trade_mobile' ,
            'comp_trade_language' ,
            'comp_education_services' ,
            'comp_social_trading' ,
            'comp_trading_signals' ,
            'comp_email_alerts' ,
            'comp_guranted_stop_loss' ,
            'comp_guranted_limited_orders' ,
            'comp_guaranted_liquidity' ,
            'comp_oco_orders' ,
            'comp_trailings_sp_tp' ,
            'comp_automated_trading' ,
            'comp_api_trading' ,
            'comp_vps_services' ,
            'comp_trading_chart' ,
            'comp_interest_margin' ,
            'comp_offer_hedging' ,
            'comp_promotion' ,
            'comp_one_click' ,
            'comp_advisors' ,
            'comp_other_features' ,
            'comp_support_languages' ,
            'comp_24_support' ,
            'comp_support_weekend' ,
            'comp_support_chat' ,
            'comp_market_commentary' ,
            'comp_news' ,
            'comp_auto_chartist' ,
            'comp_trading_central' ,
            'comp_delkos_research' ,
            'comp_acuity_trading' ,
            'comp_webinars' ,
            'comp_education' ,
            'comp_economic_calendar' ,
            'comp_promotions' ,
            'comp_review' ,
            'comp_link' ,
            'status',
            'is_publish'
    ];


    /**
     * Get the brokerCategory that owns the Broker
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function brokerCategory()
    {
        return $this->belongsTo(BrokerCategory::class, 'broker_category_id', 'id');
    }



    /**
     * Get all of the reviews for the Broker
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reviews()
    {
        return $this->hasMany(BrokerReview::class, 'broker_id', 'id');
    }
}
