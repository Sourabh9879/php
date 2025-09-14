<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    function ShowUser(){
        return User::all();
    }
    function addUser(Request $request){ 
        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->phone = $request->phone;
        if($user->save()){
        $success = $user->createToken('API Token')->plainTextToken;
        return ["user"=> $user,"token"=>$success , "msg"=>"user registered successfully"];
        }
    }

    function login(Request $request){
        $user = User::where('email',$request->email)->first();
        if($user && Hash::check($request->password, $user->password)){
            $success = $user->createToken('API Token')->plainTextToken;
            return ["user"=> $user,"token"=>$success , "msg"=>"You logged in successfully"];
        }else{
            return ['result'=>"user Not Found"];
        }
    }

    function logout(Request $request){

        $user = $request->user();
        $user->tokens()->delete(); 
        
        return ["user"=>$user, "msg"=>"you logged out successfully"];
    
    }

    function updateUser(Request $data, $id){
        $user = User::find($id);
        $user->name = $data->name;
        $user->email = $data->email;
        $user->password = $data->password;
        $user->phone = $data->phone;
        if($user->save()){
            return ['User updated','result'=>$user];
        }else{
            return "User not updated";
        }
    }

    function delete($id){
        $user = User::destroy($id);
        if($user){
            return ['User Deleted','result'=>$user];
        }else{
            return "User not deleted";
        }
    }
}
