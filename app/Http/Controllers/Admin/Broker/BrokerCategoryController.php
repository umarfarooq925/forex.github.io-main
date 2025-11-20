<?php

namespace App\Http\Controllers\Admin\Broker;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\BrokerCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BrokerCategory\StoreRequest;
use App\Http\Requests\Admin\BrokerCategory\UpdateRequest;

class BrokerCategoryController extends Controller
{

    /**  Broker Category List Function   **/
    public function index()
    {
        $categories = BrokerCategory::all();
        return view('admin.broker.brokercategory.index',get_defined_vars());
    }


    /**  Broker Category Create Form    **/

    public function create()
    {
        return view('admin.broker.brokercategory.create');
    }


    /**  Broker Category Store Function  **/

    public function store(StoreRequest $request)
    {
        $checkcategory = BrokerCategory::where('broker_category_name',$request->broker_category_name)->first();

        if($checkcategory){
            return back()->with('error','Broker Category Already Exists');
        }
        else{
            $data = new BrokerCategory;
            $data->broker_category_name = $request->input('broker_category_name');
            $data->broker_category_image = $request->hasFile('broker_category_image') ? $request->file('broker_category_image')->store('Broker', 'public')  : '';
            $data->slug = Str::slug($request->broker_category_name);
            $arr = $request->input('meta_keywords');
            $data->meta_keywords = implode(",",$arr);
            $data->meta_description = $request->input('meta_description');
            $data->save();
            return redirect('admin/broker-category-list')->with('success','Broker Category has Been Added Successfully');

        }
    }



    /**  Broker Category Edit Function  **/

    public function edit($slug)
    {
        $category = BrokerCategory::where('slug',$slug)->first();
        // dd($categories);
        return view('admin.broker.brokercategory.edit',get_defined_vars());

    }

    /**   Broker Category Update Function   **/

    public function update(UpdateRequest $request,$slug)
    {
        $data = BrokerCategory::where('slug',$slug)->first();
        $data->broker_category_name = $request->input('broker_category_name');
        if($request->hasFile('broker_category_image')){
            $data->broker_category_image = $request->hasFile('broker_category_image') ? $request->file('broker_category_image')->store('Broker', 'public')  : '';
        }
        else{
            unset($data['broker_category_image']);
        }
        $data->slug = Str::slug($request->broker_category_name);
        $data->update();
        return redirect('admin/broker-category-list')->with('success','Broker Category has Been Updated Successfully');

    }



    // Broker Category Active and Deactivate Function
    public function delete($slug)
    {
        $data = BrokerCategory::where('slug',$slug)->first();

        if($data->status == 1){
            $data->status = 0;
        }
        else{
            $data->status = 1;
        }

        $data->update();
        return back()->with('error','Broker Category Status has Been Changed Successfully');
    }

}
