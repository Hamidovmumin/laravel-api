<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\News;
use Couchbase\Role;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateNewsRequest, App\Http\Requests\DeleteNewsRequest, App\Http\Requests\StoreNewsRequest;

class NewsApiController extends Controller
{
    public function index(){
//        dd('ok');
        return response()->json(News::latest()->get(),200);
    }

    public function store(StoreNewsRequest $request){
        News::create($request->validated());
        return redirect()->route('news.index')->with('success','News created successfully');
    }

    public function update(UpdateNewsRequest $request, News  $news){
//        dd('ok');
        $news->update($request->validated());
        return redirect()->route('news.index')->with('success','News updated successfully');

    }


    public function destroy(DeleteNewsRequest $request, News  $news){
        $news->delete();
//        dd('ok');
//        $new = News::findOrFail($id)->delete();
//        return response()->json([
//            'message' => 'News deleted successfully',
//            'data' => $new,
//        ],200);
    }
}
