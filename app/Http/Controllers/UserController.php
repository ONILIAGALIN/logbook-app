<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function store (Request $request){
        $validator = Validator::make($request->all(), [
            "username" => "required|string|min:6",
            "email" => "required|email|unique:users,email",
            "password" => "required|string|min:8|confirmed",
            "fname" => "required|string|min:2|max:64",
            "lname" => "required|string|min:2|max:64",
            "profile_path" => "sometimes|string",
            "fd_code" => "required|string",
        ]);
        if($validator->fails()){
            return response()->json([
                "ok" => false,
                "message" => "Request didn't pass the validation",
                "errors" => $validator->errors()
            ],422);
        }

        $validated = $validator->validated();
        $user = User::create([
            "username" => $validated ["username"],
            "email" => $validated ["email"],
            "password" => Hash::make($validated["password"]),
            "fname" => $validated ["fname"],
            "lname" => $validated ["lname"],
            "profile_path" => $validated ["profile_path"] ?? null,
            "fd_code" => $validated ["fd_code"] ?? null,
        ]);
        return response()->json([
            "ok" => true,
            "message" => "User create Successfully!",
            "data" => $user
        ],201);
    }

    public function index (){
        return response()->json([
            "ok" => true,
            "message" => "User has been retrieved successfully",
            "data" => User::paginate(10)
        ],200);
    }

    public function show (User $user){
        $user = User::get();
        return response()->json([
            "ok" => true,
            "message" => "Specific User has been retrieved",
            "data" => $user
        ],200);
    }

    public function update (Request $request, User $user){
        $validator = Validator::make($request->all(), [
            "username" => "sometimes|string|min:6",
            "email" => "sometimes|email|unique:users,email",
            "password" => "sometimes|string|min:8|confirmed",
            "fname" => "sometimes|string|min:2|max:64",
            "lname" => "sometimes|string|min:2|max:64",
            "profile_path" => "sometimes|string",
            "fd_code" => "sometimes|string",
        ]);
        if($validator->fails()){
            return response()->json([
                "ok" => false,
                "message" => "Request to Update User didn't pass the validation",
                "errors" => $validator->errors()
            ],403);
        }

        $validated = $validator->validated();
        $user->update([
            "username" => $validated ["username"],
            "email" => $validated ["email"],
            "password" => Hash::make($validated["password"]),
            "fname" => $validated ["fname"],
            "lname" => $validated ["lname"],
            "profile_path" => $validated ["profile_path"] ?? null,
            "fd_code" => $validated ["fd_code"] ?? null,
        ]);

        return response()->json([
            "ok" => true,
            "message" => "User data has been Update Successfully",
            "data" => $user
        ],200);
    }

     public function softDeleteUser($userId){
        $user = User::findOrFail($userId);
        $user->delete();
        return response()->json([
            "ok" => true,
            "message" => "User Delete Successfully",
            "data" => $user
        ]);
    }
}
