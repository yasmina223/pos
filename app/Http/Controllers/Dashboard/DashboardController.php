<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
public function index() {
// $categories_count=Category::count();
// $products_count=Product::count();
// $clients_count=Client::count();
// $users_count=User::whereHasRole('admin')->count();
// $sales_data=Order::select(
//     DB::raw('Year(created_at) as year'),
//     DB::raw('MONTH(created_at) as month'),
//     DB::raw('SUM(total_price) as total_price'),
//          )->groupBy('month')->get();
         // dd($sales_data);


    return view('dashboard.welcome');

   }
}
