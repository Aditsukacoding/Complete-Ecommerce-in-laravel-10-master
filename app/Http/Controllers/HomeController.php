<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Update namespace
use App\Models\Order; // Update namespace
use App\Models\ProductReview; // Update namespace
use App\Models\PostComment; // Update namespace
use App\Rules\MatchOldPassword;
use Hash;
use Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(){
        $user = Auth::user();
        
        // Eager load orders untuk menghindari N+1 query
        $user->load(['orders' => function($query) {
            $query->latest()->take(5);
        }]);
        
        return view('user.index', compact('user'));
    }

    public function profile(){
        $profile = Auth::user();
        return view('user.users.profile')->with('profile', $profile);
    }

    public function profileUpdate(Request $request, $id){
        $user = User::findOrFail($id);
        $data = $request->all();
        $status = $user->fill($data)->save();
        
        if($status){
            request()->session()->flash('success','Successfully updated your profile');
        }
        else{
            request()->session()->flash('error','Please try again!');
        }
        return redirect()->back();
    }

    // Order
    public function orderIndex(){
        $orders = Order::with(['shipping'])
                    ->orderBy('id', 'DESC')
                    ->where('user_id', Auth::id())
                    ->paginate(10);
        
        return view('user.order.index')->with('orders', $orders);
    }
    
    public function userOrderDelete($id)
    {
        $order = Order::find($id);
        if($order){
           if($order->status == "process" || $order->status == 'delivered' || $order->status == 'cancel'){
                return redirect()->back()->with('error','You can not delete this order now');
           }
           else{
                $status = $order->delete();
                if($status){
                    request()->session()->flash('success','Order Successfully deleted');
                }
                else{
                    request()->session()->flash('error','Order can not deleted');
                }
                return redirect()->route('user.order.index');
           }
        }
        else{
            request()->session()->flash('error','Order can not found');
            return redirect()->back();
        }
    }

    public function orderShow($id)
    {
        $order = Order::with(['cartItems.product', 'shipping'])
                    ->where('id', $id)
                    ->where('user_id', Auth::id())
                    ->first();
        
        if (!$order) {
            abort(404, 'Order not found');
        }
        
        return view('user.order.show')->with('order', $order);
    }
    
    // ... sisa kode tetap sama ...
}