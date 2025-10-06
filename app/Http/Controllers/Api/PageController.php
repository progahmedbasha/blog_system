<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Http\Resources\PageResource;
use App\Traits\ApiResponseTrait;

class PageController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $pages = Page::latest()->get();
        return $this->successResponse(PageResource::collection($pages));
    }

    public function show(Page $page)
    {
        return $this->successResponse(new PageResource($page));
    }
}
