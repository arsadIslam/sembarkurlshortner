<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;
use Str;

class UrlController extends Controller
{
    public function urlgen(){
        return view('url.create');
    }
    public function short(Request $request){
        $request->validate([
            'original_url'=>'required|url'
        ]);
        Url::create([
            'user_id'=>auth()->id(),
            'original_url'=>$request->original_url,
            'short_url'=>Str::random(5),

        ]);
        return back()->with('success','Short url created');
    }

    public function showurl(){
        $user = auth()->user();
        if($user->role==='superadmin'){
            $urls = Url::with('user')->get();
        }
        elseif($user->role==='admin'){
            $memberIds=$user->createdUsers()->pluck('id');
            $urls = Url::whereIn('user_id',$memberIds->push($user->id))->with('user')->get();
        }
        else{
            $urls= Url::where('user_id',$user->id)->get();
        }
        return view('url.index',compact('urls'));
    }
}
