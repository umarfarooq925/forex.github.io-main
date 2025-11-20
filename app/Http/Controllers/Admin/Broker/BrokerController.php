<?php

namespace App\Http\Controllers\Admin\Broker;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Broker\StoreRequest;
use App\Models\Broker;
use App\Models\BrokerCategory;
use Illuminate\Http\Request;

class BrokerController extends Controller
{
    /**  Broker List Function   **/

    public function index()
    {
        $brokers = Broker::all();
        return view('admin.broker.index',get_defined_vars());
    }

    /**   Create Broker Form Function   **/
    public function create()
    {
        $brokerCategory = BrokerCategory::where('status', 1)->get();
        return view('admin.broker.create', get_defined_vars());
    }


    /**  Broker Store Request Function   **/

    public function store(StoreRequest  $request)
    {

        $checkbroker = Broker::where('comp_name', $request->input('comp_name'))->first();

        if ($checkbroker) {
            return back()->wiith('error', 'Broker Already Exists');
        } else {
            $broker = new Broker;
            $broker->broker_category_id = $request->input('broker_category_id');
            $broker->slug = Str::slug($request->input('comp_name'));
            // $tags = $request->input('meta_tags');
            // $broker->meta_tags = implode(",",$tags);
            $broker->meta_description = $request->input('meta_description');
            $broker->comp_name = $request->input('comp_name');
            $broker->comp_logo = $request->hasFile('comp_logo') ? $request->file('comp_logo')->store('Broker', 'public')  : '';
            $broker->comp_regulations = $request->input('comp_regulations');
            $broker->comp_headquaters = $request->input('comp_headquaters');
            $broker->comp_foundation_year = $request->input('comp_foundation_year');
            $broker->comp_traded = $request->input('comp_traded');
            $broker->comp_employees = $request->input('comp_employees');
            $broker->comp_deposit = $request->input('comp_deposit');
            $broker->comp_withdrawal = $request->input('comp_withdrawal');
            $broker->comp_commission = $request->input('comp_commission');
            $broker->comp_spread = $request->input('comp_spread');
            $broker->comp_desk_trade = $request->input('comp_desk_trade');
            $broker->comp_min_deposit = $request->input('comp_min_deposit');
            $broker->comp_max_levarage = $request->input('comp_max_levarage');
            $broker->comp_mini_account = $request->input('comp_mini_account');
            $broker->comp_premium_account = $request->input('comp_premium_account');
            $broker->comp_demo_account = $request->input('comp_demo_account');
            $broker->comp_islamic_account = $request->input('comp_islamic_account');
            $broker->comp_segregated_account = $request->input('comp_segregated_account');
            $broker->comp_managed_account = $request->input('comp_managed_account');
            $broker->comp_beginner_suitable = $request->input('comp_beginner_suitable');
            $broker->comp_professional_suitable = $request->input('comp_professional_suitable');
            $broker->comp_scalping_suitable = $request->input('comp_scalping_suitable');
            $broker->comp_daily_suitable = $request->input('comp_daily_suitable');
            $broker->comp_weekly_suitable = $request->input('comp_weekly_suitable');
            $broker->comp_swing_suitable = $request->input('comp_swing_suitable');
            $broker->comp_trade_currency = $request->input('comp_trade_currency');
            $broker->comp_trade_commodities = $request->input('comp_trade_commodities');
            $broker->comp_trade_indices = $request->input('comp_trade_indices');
            $broker->comp_trade_stocks = $request->input('comp_trade_stocks');
            $broker->comp_crypto_currency = $request->input('comp_crypto_currency');
            $broker->comp_trade_etfs = $request->input('comp_trade_etfs');
            $broker->comp_trade_bonds = $request->input('comp_trade_bonds');
            $broker->comp_trade_future = $request->input('comp_trade_future');
            $broker->comp_trade_options = $request->input('comp_trade_options');
            $broker->comp_cryptocoins_support = $request->input('comp_cryptocoins_support');
            $broker->comp_tradable_assets = $request->input('comp_tradable_assets');
            $broker->comp_currency_pairs = $request->input('comp_currency_pairs');
            $broker->comp_crypto_currencies = $request->input('comp_crypto_currencies');
            $broker->comp_no_stocks = $request->input('comp_no_stocks');
            $broker->comp_no_indices = $request->input('comp_no_indices');
            $broker->comp_no_commodities = $request->input('comp_no_commodities');
            $broker->comp_no_futures = $request->input('comp_no_futures');
            $broker->comp_no_options = $request->input('comp_no_options');
            $broker->comp_no_bonds = $request->input('comp_no_bonds');
            $broker->comp_trade_platform = $request->input('comp_trade_platform');
            $broker->comp_os_compatibility = $request->input('comp_os_compatibility');
            $arr = $request->input('comp_trade_language');
            $broker->comp_trade_language = implode(",", $arr);
            $broker->comp_trade_mobile = $request->input('comp_trade_mobile');
            $broker->comp_education_services = $request->input('comp_education_services');
            $broker->comp_social_trading = $request->input('comp_social_trading');
            $broker->comp_trading_signals = $request->input('comp_trading_signals');
            $broker->comp_email_alerts = $request->input('comp_email_alerts');
            $broker->comp_guranted_stop_loss = $request->input('comp_guranted_stop_loss');
            $broker->comp_guranted_limited_orders = $request->input('comp_guranted_limited_orders');
            $broker->comp_guaranted_liquidity = $request->input('comp_guaranted_liquidity');
            $broker->comp_oco_orders = $request->input('comp_oco_orders');
            $broker->comp_trailings_sp_tp = $request->input('comp_trailings_sp_tp');
            $broker->comp_automated_trading = $request->input('comp_automated_trading');
            $broker->comp_api_trading = $request->input('comp_api_trading');
            $broker->comp_vps_services = $request->input('comp_vps_services');
            $broker->comp_trading_chart = $request->input('comp_trading_chart');
            $broker->comp_interest_margin = $request->input('comp_interest_margin');
            $broker->comp_offer_hedging = $request->input('comp_offer_hedging');
            $broker->comp_promotion = $request->input('comp_promotion');
            $broker->comp_one_click = $request->input('comp_one_click');
            $broker->comp_advisors = $request->input('comp_advisors');
            $broker->comp_other_features = $request->input('comp_other_features');
            $support = $request->input('comp_support_languages');
            $broker->comp_support_languages = implode(",", $support);
            $broker->comp_24_support = $request->input('comp_24_support');
            $broker->comp_support_weekend = $request->input('comp_support_weekend');
            $broker->comp_support_chat = $request->input('comp_support_chat');
            $broker->comp_market_commentary = $request->input('comp_market_commentary');
            $broker->comp_news = $request->input('comp_news');
            $broker->comp_auto_chartist = $request->input('comp_auto_chartist');
            $broker->comp_trading_central = $request->input('comp_trading_central');
            $broker->comp_delkos_research = $request->input('comp_delkos_research');
            $broker->comp_acuity_trading = $request->input('comp_acuity_trading');
            $broker->comp_webinars = $request->input('comp_webinars');
            $broker->comp_education = $request->input('comp_education');
            $broker->comp_economic_calendar = $request->input('comp_economic_calendar');
            $broker->comp_promotions = $request->input('comp_promotions');
            $broker->comp_review = $request->input('comp_review');
            $broker->comp_link = $request->input('comp_link');
            $broker->save();
            return redirect('admin/broker')->with('success', 'Broker Details Has Been Added Successfully');
        }
    }




    public function edit($slug)
    {
        $broker = Broker::where('slug',$slug)->first();
        return view('admin.broker.edit',get_defined_vars());
    }








    /**  Show broker Details Function   **/

    public function show($slug)
    {
        $broker = Broker::where('slug',$slug)->first();
        $brokerCategory = BrokerCategory::where('status', 1)->get();
        return view('admin.broker.show',get_defined_vars());
    }



    /**  Aactive Broker function  **/
    public function active($slug)
    {
        $broker = Broker::where('slug',$slug)->first();

        if($broker->status == 1)
        {
            $broker->status = 0;
        }
        else{
            $broker->status = 1;
        }

        $broker->update();
        return back()->with('error','Broker Status has been Updated Successfully');
    }


    /**  Publish Broker Function **/

    public function publish($slug)
    {
        $broker = Broker::where('slug',$slug)->first();

        if($broker->is_publish == 1)
        {
            $broker->is_publish = 0;
        }
        else{
            $broker->is_publish = 1;
        }

        $broker->update();
        return back()->with('error','Broker Has Been Published Successfully');
    }
}
