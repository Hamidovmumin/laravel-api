<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\News;

class NewsController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'string',
        ]);

        $imagePath = null;
        if($request->image){
            // prefiksi silmek -> data:image/jpeg;base64
            $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $request->image);
        }

        // decode
        $imageData = base64_decode($base64);

        if($imageData===false){
            return response()->json(['error'=>'invalid base64'],422);
        }

        // file adi
        $fileName = 'news/'. Str::random(20) . '.png';

        // storage-a yaz
        Storage::disk('public')->put($fileName, $imageData);
        $imagePath = $fileName;

        $news = News::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return response()->json($news,201);
    }
}
