<?php

namespace App\Http\Controllers;

use App\Events\Msgsent;
use App\Models\Chats;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MsgController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => 'required',
            'password' => 'required',
            'name' => 'required',
        ]);

        $data['password'] = Hash::make($data['password']);

        $response = User::create($data);

        return redirect()->back();
    }

    public function loginFunction(Request $request)
    {
        $data = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('email',$data['email'])->first();

        if (!$user || !Hash::check($data['password'],$user->password)) {
            dd($user);
        }

        return redirect()->route('user.msg',['id'=>$user->id]);
    }

    public function index($id){
        $user = User::find($id);
        $allUser = User::where('id','!=',$user->id)->get();
        return view('msg',['user'=>$user,'allUser'=>$allUser]);
    }

    public function msgStore(Request $request){
        $data = $request->validate([
            'from_user_id' => 'required',
            'to_user_id' => 'required',
            'message' => 'required',
        ]);

        $store = Chats::create($data);

//        dd($store);
        broadcast(new Msgsent($data['message'],$data['from_user_id']));
        return redirect()->back();
    }
}
