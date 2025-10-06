<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->role->value == 'admin'){
            return User::all();
        }return ('you are not access to this page');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(Auth::user()->role->value == 'admin'){
            $request->validate([
                'name' => 'required',
                'email' => 'required',
                'password' => 'required',
                'role' => 'required',
            ]);
            User::create([...$request->all(),'email_verified_at'=>now()->addHour()]);
            return response()->json(User::all(),201);
        }return ('you are not access to this page');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        if(auth()->user()->role->value == 'admin'){
            return $user;
        }elseif (auth()->user()->id == $user->id){
            return $user;
        }return ('you are not access to this page');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        if ($user->role->value == 'admin'){
            $request->validate([
                'name' => 'nullable',
                'email' => 'nullable',
                'password' => 'nullable',
                'role' => 'nullable',
            ]);
            $user->update([...$request->all(),'updated_at'=>now()]);
            return response()->json($user);
        }
        elseif (auth()->user()->id == $user->id){
            $request->validate([
                'name' => 'nullable',
                'email' => 'nullable',
                'password' => 'nullable',
            ]);
            $user->update([...$request->all(),'updated_at'=>now()]);
            return response()->json($user);
        }return ('you are not access to this page');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if(auth()->user()->role->value == 'admin'){
            $user->delete();
            return response()->json(['message' => 'user has been deleted']);
        }elseif (auth()->user()->id == $user->id){
            $user->delete();
            return response()->json(['message' => 'user has been deleted']);
        }
    }
}
