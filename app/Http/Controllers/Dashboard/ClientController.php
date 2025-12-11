<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Client;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $clients=Client::when($request->search, function($q) use ($request){

        return $q->where('name', 'like', '%' . $request->search . '%')
            ->orWhere('phone', 'like', '%' . $request->search . '%')
            ->orWhere('address', 'like', '%' . $request->search . '%');

    })->latest()->paginate(5);
       return view('dashboard.clients.index',compact('clients'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('dashboard.clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
                'name'=>'required',
                'phone'=>'required|array|min:1',
                'phone.0'=>'required',
                'address'=>'required',
        ]);
        $request_date=$request->all();
        $request_date['phone']=array_filter($request->phone);

        Client::create($request_date);
        session()->flash('success', __('site.added_successfully'));
        return redirect()->route('dashboard.clients.index');



    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
       $clients=Client::find($id);
       return view('dashboard.clients.edit',compact('clients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $request->validate([
            'name'=>'required',
            'phone'=>'required|array|min:1',
            'phone.0'=>'required',
            'address'=>'required',
    ]);
    $request_date=$request->all();
    $request_date['phone']=array_filter($request->phone);
    $clients=Client::find($id);
    $clients->update($request_date);

    session()->flash('success', __('site.updated_successfully'));
    return redirect()->route('dashboard.clients.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        $client->delete();
        session()->flash('success', __('site.deleted_successfully'));
    return redirect()->route('dashboard.clients.index');

    }
}
