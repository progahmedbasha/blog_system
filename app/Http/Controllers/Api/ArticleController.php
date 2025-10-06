<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Http\Resources\ArticleResource;
use App\Traits\ApiResponseTrait;

class ArticleController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $articles = Article::latest()->get();
        return $this->successResponse(ArticleResource::collection($articles));
    }

    public function show(Article $article)
    {
        return $this->successResponse(new ArticleResource($article));
    }
}
