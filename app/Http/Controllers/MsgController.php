<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;

class MsgController extends Controller
{
    public function index($rcv){
        $tempUser = User::where('uname', $rcv)->first();
        if (!$tempUser) {
            return back()->with('error', 'User not found');
        }

        $msgs = Message::with('reciver','sender')
            ->where(function($query) use ($tempUser) {
                $query->where('fr_reciver_id', $tempUser->id)
                      ->where('fr_sender_id', session()->get('id'));
            })
            ->orWhere(function($query) use ($tempUser) {
                $query->where('fr_sender_id', $tempUser->id)
                      ->where('fr_reciver_id', session()->get('id'));
            })
            ->orderBy('created_at', 'asc')
            ->get();

        return view('message.index')->with('msgs', $msgs)->with('rcvUser', $tempUser);
    }

    public function send(Request $request)
    {
        $request->validate([
            'msg' => 'required',
            'rcv_id' => 'required'
        ]);

        Message::insert([
            'msg' => $request->msg,
            'fr_sender_id' => session()->get('id'),
            'fr_reciver_id' => $request->rcv_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $rcv = User::find($request->rcv_id);

        return redirect()->route('msg.view', $rcv->uname);
    }
}
