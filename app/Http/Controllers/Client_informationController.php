<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client_information;
use Illuminate\Support\Facades\Validator;
class Client_informationController extends Controller
{
    public function store (Request $request){
        $validator = Validator::make($request->all(), [
            "fname" => "required|string|min:2",
            "mname" => "sometimes|string|min:2",
            "lname" => "required|string|min:2",
            "email_address" => "required|email|unique:users,email",
            "gender_id' => 'required|exists:gender_options,id",
            "region_address" => "required|string",
            "province_address" => "required|string",
            "municipality_address" => "required|string",
            "barangay_address" => "required|string",
            "birth_date" => "required|date",
            "contact_number" => "required|string",
            "client_type_id' => 'required|exists:client_type_options,id",
        ]);
        if($validator->fails()){
            return response()->json([
                "ok" => false,
                "message" => "Request didn't pass the validation",
                "errors" => $validator->errors()
            ]);
        }

        $validated = $validator->validated();
        $client_information = Client_information::create([
            "fname" => $validated ["fname"],
            "mname" => $validated ["mname"],
            "lname" =>  $validated ["lname"],
            "email_address" =>  $validated ["email_address"],
            "gender_id" =>  $validated ["gender_id"],
            "region_address" =>  $validated ["region_address"],
            "province_address" =>  $validated ["province_address"],
            "municipality_address" =>  $validated ["municipality_address"],
            "barangay_address" =>  $validated ["barangay_address"],
            "birth_date" =>  $validated ["birth_date"],
            "contact_number" =>  $validated ["contact_number"],
            "client_type_id" =>  $validated ["client_type_id"],
        ]);
        return response()->json([
            "ok" =>true,
            "message" => "Success",
            "data" => $client_information
        ],201);
    }
}
