<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brokers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('broker_category_id')->constrained();
            $table->string('slug',255);
            $table->text('meta_tags')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('comp_name');
            $table->string('comp_logo');
            $table->string('comp_regulations');
            $table->string('comp_headquaters');
            $table->string('comp_foundation_year');
            $table->string('comp_traded');
            $table->string('comp_employees');
            $table->string('comp_deposit');
            $table->string('comp_withdrawal');
            $table->string('comp_commission');
            $table->string('comp_spread');
            $table->string('comp_desk_trade');
            $table->string('comp_min_deposit');
            $table->string('comp_max_levarage');
            $table->string('comp_mini_account');
            $table->string('comp_premium_account');
            $table->string('comp_demo_account');
            $table->string('comp_islamic_account');
            $table->string('comp_segregated_account');
            $table->string('comp_managed_account');
            $table->string('comp_beginner_suitable');
            $table->string('comp_professional_suitable');
            $table->string('comp_scalping_suitable');
            $table->string('comp_daily_suitable');
            $table->string('comp_weekly_suitable');
            $table->string('comp_swing_suitable');
            $table->string('comp_trade_currency');
            $table->string('comp_trade_commodities');
            $table->string('comp_trade_indices');
            $table->string('comp_trade_stocks');
            $table->string('comp_crypto_currency');
            $table->string('comp_trade_etfs');
            $table->string('comp_trade_bonds');
            $table->string('comp_trade_future');
            $table->string('comp_trade_options');
            $table->string('comp_cryptocoins_support');
            $table->string('comp_tradable_assets');
            $table->string('comp_currency_pairs');
            $table->string('comp_crypto_currencies');
            $table->string('comp_no_stocks');
            $table->string('comp_no_indices');
            $table->string('comp_no_commodities');
            $table->string('comp_no_futures');
            $table->string('comp_no_options');
            $table->string('comp_no_bonds');
            $table->string('comp_trade_platform');
            $table->string('comp_os_compatibility');
            $table->string('comp_trade_mobile');
            $table->text('comp_trade_language');
            $table->text('comp_education_services');
            $table->text('comp_social_trading');
            $table->text('comp_trading_signals');
            $table->text('comp_email_alerts');
            $table->text('comp_guranted_stop_loss');
            $table->text('comp_guranted_limited_orders');
            $table->text('comp_guaranted_liquidity');
            $table->text('comp_oco_orders');
            $table->text('comp_trailings_sp_tp');
            $table->text('comp_automated_trading');
            $table->text('comp_api_trading');
            $table->text('comp_vps_services');
            $table->text('comp_trading_chart');
            $table->text('comp_interest_margin');
            $table->text('comp_offer_hedging');
            $table->text('comp_promotion');
            $table->text('comp_one_click');
            $table->text('comp_advisors');
            $table->text('comp_other_features');
            $table->text('comp_support_languages');
            $table->text('comp_24_support');
            $table->text('comp_support_weekend');
            $table->text('comp_support_chat');
            $table->text('comp_market_commentary');
            $table->text('comp_news');
            $table->text('comp_auto_chartist');
            $table->text('comp_trading_central');
            $table->text('comp_delkos_research');
            $table->text('comp_acuity_trading');
            $table->text('comp_webinars');
            $table->text('comp_education');
            $table->text('comp_economic_calendar');
            $table->text('comp_promotions');
            $table->text('comp_review');
            $table->text('comp_link');
            $table->integer('is_publish')->comment('1=Published, 0=NotPublish')->default(0);
            $table->integer('status')->comment('1=Active, 0=Pending')->default(0);
            $table->softDeletes();
            $table->unique(['comp_name', 'slug' ,'deleted_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('brokers');
    }
};
