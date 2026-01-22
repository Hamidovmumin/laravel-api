<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrivateLink;
use Illuminate\Support\Str;

//
//class PrivateLinkController extends Controller

//    public function generate(Request $request){
//        $userId=auth()->id() ?? 4;
//        $token=Str::random(20);
//        $link=url('private').'/'.$token;
//        $expires_at = now()->addMinutes(30);
//
//        PrivateLink::create([
//            'user_id'=>$userId,
//            'token'=>$token,
//            'expires_at'=>$expires_at,
//        ]);
//
//        return response()->json([
//            'message'=>'Link created',
//            'userId'=>$userId,
//            'link'=>$link,
//            'expires_at'=>$expires_at,
//        ]);
//    }

//    public function show()
//    {
//        return response()->json([
//            'message' => 'Xoş gəlmisiniz! Siz icazəlisiniz.',
//            'data' => ['special_info' => 'Bu gizli link yalnız seçilmiş istifadəçilər üçündür.']
//        ]);
//    }


class PrivateLinkController extends Controller
{
    public function generate()
    {
        $token = Str::random(20);

        $data=PrivateLink::create([
            'token' => $token,
            'access_key' => Str::random(20),
            'allowed_users' => [2,4],
            'expires_at' => now()->addSeconds(10),
        ]);

        return response()->json([
            'data' => $data,
            'link' => url('/api/private/'.$data->token).'?key='.$data->access_key,
        ]);
    }



}



