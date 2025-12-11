<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Laratrust\Traits\HasRolesAndPermissions;
use Intervention\Image\Facades\Image;
use App\Models\Role;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;



class UserController extends Controller
{
    use HasRolesAndPermissions;
    /**
     * Display a listing of the resource.
     */

     public function __construct()
     {
        //  create read update delete
         $this->middleware(['permission:users-read'])->only('index');
         $this->middleware(['permission:users-create'])->only('create');
         $this->middleware(['permission:users-update'])->only('edit');
         $this->middleware(['permission:users-delete'])->only('destroy');

     }//end of constructor



     public function index(Request $request)
     {
         // $users=User::whereRoleIs('admin')->get();
         $users = User::whereHas('roles', function ($query) use ($request) {
             $query->where('name', 'admin')->where(function ($q) use ($request) {

                 return $q->when($request->search, function ($query) use ($request) {

                     return $query->where('first_name', 'like', '%' . $request->search . '%')
                         ->orWhere('last_name', 'like', '%' . $request->search . '%');

                 });
             });
         })->latest()->paginate(2);

         return view('dashboard.users.index',compact('users'));
     }


    public function create()
    {
        return view('dashboard.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request->all());
        // try{
            $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|unique:users',
                'image' => 'image',
                'password' => 'required|confirmed',
                'permissions' =>'required|min:1'
            ]
        );
            $request_data = $request->except(['password', 'password_confirmation', 'permissions','image']);
            $request_data['password'] = bcrypt($request->password);

            $filePath = "";
        if ($request->has('image')) {

            $filePath =uploadImage('user_images', $request->image);
        }
        $request_data['image']=($request->image) ? $filePath : 'images/user_image/default.png';
    //SAVE IMAGE IN DATABASE

            $user = User::create($request_data);
            $user->addRole('admin');
            $user->syncPermissions($request->permissions);
            session()->flash('success', __('site.added_successfully'));
            return redirect()->route('dashboard.users.index');
        // }catch(\Exception $ex){
        //         // return $ex;
        //         return redirect()->route('dashboard.users.index')->with(['error' => 'حدث خطا ما برجاء المحاوله لاحقا']);
        // }



    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $users=User::find($id);
       return view('dashboard.users.edit',compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request ,$id,User $users)
    {
       //dd($request->all());
        try{
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' =>'nullable|email',
            // 'email' => ['required', Rule::unique('users')->ignore($users->id),],
            'image' => 'image',

        ]);
        $users=User::find($id);
        $request_data = $request->except(['permissions','image']);

       if ($request->has('image')) {
            $filePath = uploadImage('user_images', $request->image);
       User::where('id', $id)
        ->update([
            'image'=>$filePath,
        ]);
    }//end of image
        $users->update($request_data);
        $users->syncPermissions($request->permissions);

        session()->flash('success', __('site.updated_successfully'));
        return redirect()->route('dashboard.users.index');
    }catch(\Exception $ex){
        return $ex;
        return redirect()->route('dashboard.users.index')->with(['error' => 'حدث خطا ما برجاء المحاوله لاحقا']);;
}
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $users, $id)
    {

        $users=User::find($id);
    //
        // if ($users->image != 'default.png') {
        // Storage::disk('user_images')->delete( 'user_images/' .$users->image);
        // }//end of if

        $users->delete();
        session()->flash('success', __('site.deleted_successfully'));
        return redirect()->route('dashboard.users.index');
    }
}
