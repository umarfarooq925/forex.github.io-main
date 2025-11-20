<?php

namespace App\Http\Controllers\Admin\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /** Admin Login Function **/

    public function adminLogin(Request $request)
    {
        if($request->isMethod('post')){
            $data = $request->all();

            // dd($data);

            // Validation in AdminLogin Form

            $request->validate([
                'email' => 'required|email|max:255',
                'password' => 'required'
            ]);

            // Auth Admin Condition

            if(Auth::guard('admin')->attempt(['email'=>$data['email'],'password'=>$data['password']])){
                return redirect('/admin/dashboard');
            }
            else{
                Session::flash('message','Invalid User Name & Password');
                return redirect('/admin');
            }
        }

        return view('admin.login.login');
    }

    // logout Admin Panel

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('/admin');
    }
     /**  Dashsboard Function  **/

     public function dashboard()
     {

         return view('admin.dashboard.index',get_defined_vars());
     }


     public function storeAdmin(Request $request)
     {
         try
         {
            if($request->isMethod('post'))
            {
                $form_collect = $request->input();

                $user = new Admin;

                $user->name  = $form_collect['name'];
                $user->mobile  = $form_collect['contact'];
                $user->email  = $form_collect['email'];
                $user->password =  Str::random(8);
                $user->type =  'Admin';
                $user->img =  'null';
            
                $user->save();
                if(isset($user->email))
				{
					\Mail::to($user->email)->send(new \App\Mail\AdminMail($user));
				}

              $data = ['status' => false , 'message' => 'Admin created successfully'];
                
            }
            else
            {
                return view('admin.modals.add_admin')->render();
            }
         }
         catch(DecryptException $e)
         {

         }
         return $data;
     }

     public function updateAdmin(Request $request)
     {
         try
         {
            if($request->isMethod('post'))
            {
                $form_collect = $request->input();
                $user_id = $request->user_id;

                $user = Admin::find($user_id);

                if(isset($user->id))
                {

                    $user->name  = $form_collect['name'];
                    $user->mobile  = $form_collect['contact'];
                    $user->email  = $form_collect['email'];
                    $user->password =  Str::random(8);
                    $user->type =  'Admin';
                    
                    $user->img =  'null';
                
                    $user->update();

    
                    $data = ['status' => true , 'message' => 'Admin updated successfully'];

                }
                else
                {
                  $data = ['status' => false , 'message' => 'Admin not found'];

                }

                
            }
            else
            {
                $user_id = $request->user_id;

                $user = Admin::find($user_id);
                if(isset($user->id))
                {
                    return view('admin.modals.update_admin',[
                        'user'   => $user
                    ])->render();

                }
            }
         }
         catch(DecryptException $e)
         {

         }
         return $data;
     }

     
     public function index()
     {
         try
         {
             $user_list = Admin::get();
             return view('admin.manage_admin',[

                 'user_list'   =>  $user_list

             ]);
         }
         catch(DecryptException $e)
         {

         }
     }

}
