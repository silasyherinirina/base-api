<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\ArticleResource;

use App\Models\Article;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     * @return \Illuminate\Http\Response 
     */
    public function index()
    {
        return Article::all();
    }

    /**
     * Store a newly created resource in storage.
     * 
     * @param \Illuminate\http\Request $request
     * @return \illuminate\Http\Respone
     */
    public function store(Request $request)
    {
        return Article::create($request->all());
    }

    /**
     * Display the specified resource.
     * 
     * @param int $id
     * @return \Illuminate\http\Response
     */
    public function show(string $id)
    {
        return Article::find($id);
    }

    /**
     * Update the specified resource in storage.
     * 
     * @param \illuminate\Http\Request $rquest
     * @param int $id
     * @return \Illuminate\http\Response
     */
    public function update(Request $request, $id)
    {
        if(Article::where('id' , $id)->exists()){
            $article = Article::find($id);
            $article->title = $request->title;
            $article->body = $request->body;
            $article->author = $request->author;

            $article->save();
            return response()->json([
                "message" => "record update successfully"
            ], 200);

        }else {
            return response()->json([
                "message" => "Article not found"
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     * 
     * @param int $id
     * @return \illuminate\Http\Response
     */
    public function destroy(string $id)
    {
        if(article::where('id' , $id)->exists()){
            $article = Article::find($id);
            $article->delete();

            return response()->json([
                "message" => "record delete"
            ], 202);
        }else{
            return response()->json([
                "message" => "Article not found"
            ], 404); 
        }
    }
}
