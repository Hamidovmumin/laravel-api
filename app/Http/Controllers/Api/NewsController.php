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
            'image' => 'file|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        $file = $request->file('image');
        $fileName = time() . uniqid() . "-" . $file->getClientOriginalName();
        $path = Storage::disk('public')->putFileAs("news", $file, $fileName);

        $news = News::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $path,
        ]);

        return response()->json([
            'id' => $news->id,
            'title' => $news->title,
            'description' => $news->description,
            'image' => $news->image,
            'image_url' => asset('storage/'.$news->image), // burda link yaradılır
        ],201);
    }
}
