<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrdeerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $orders = Order::whereHas('client', function ($q) use ($request) {

            return $q->where('name', 'like', '%' . $request->search . '%');

        })->paginate(5);

        return view('dashboard.ordeers.index', compact('orders'));

    }//end of index


    /**
     * Show the form for creating a new resource.
     */
   
    public function destroy(Order $order)
    {

        foreach ($order->products as $product) {
            $product->update([
            'stock' => $product->stock + $product->pivot->quantity
            ]);//return product again to stock
        }//end for each

        $order->delete();
        session()->flash('success', __('site.deleted_successfully'));
        return redirect()->route('dashboard.orders.index');


    }

    public function products(Order $order)
    {
        $products = $order->products;
        return view('dashboard.ordeers._products', compact('order', 'products'));

    }//end of products
}
