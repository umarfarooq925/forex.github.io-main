<?php

namespace App\Http\Controllers\Admin\Broker;


use Illuminate\Support\Str;
use App\Models\Broker;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BrokerReview\StoreRequest;
use App\Models\BrokerReview;

class BrokerReviewController extends Controller
{
    /**   Broker Review List Function **/

    public function index()
    {
        $brokerReview = BrokerReview::all();
        return view('admin.broker.brokerreview.index',get_defined_vars());
    }


    /**  Create Broker Review Form Function **/
    public function create()
    {
        $broker = Broker::where('status',1)->get();
        return view('admin.broker.brokerreview.create',get_defined_vars());
    }


    /**  Store Broker Review function  **/

    public function store(StoreRequest $request)
    {
        $data = new BrokerReview;
        $data->broker_id = $request->input('broker_id');
        $data->title = $request->input('title');
        $data->thumbnail = $request->hasFile('thumbnail') ? $request->file('thumbnail')->store('Broker', 'public')  : '';
        $data->slug = Str::slug($request->title);
        $tags = $request->input('meta_keywords');
        $data->meta_tags = implode(",",$tags);
        $data->meta_description = $request->input('meta_description');
        $data->body = $request->input('body');

        // dd($data);
        $data->save();
        return back();
    }



    // Edit Broker Review Function

    public function edit($slug)
    {
        $review = BrokerReview::where('slug',$slug)->first();
        return view('admin.broker.brokerreview.edit',get_defined_vars());
    }




    // upload Image in Server

    public function upload(Request $request)
    {
        $imagepath = $request->file('file')->store('Broker','public');
        return response()->json(['location' => "storage/$imagepath"]);

        // $file=$request->file('file');
        //     $path= url('/uploads/').'/'.$file->getClientOriginalName();
        //     $imgpath=$file->move(public_path('/uploads/'),$file->getClientOriginalName());
        //     $fileNameToStore = $path;


        //     return json_encode(['location' => $fileNameToStore]);
    }




}
