<?php

namespace App\Http\Controllers\Traits;

use Illuminate\Http\Request;

trait HandlesMediaAndSeo
{
    protected function handleMedia($model, Request $request, $collection = 'images')
    {
        if ($request->hasFile('image')) {
            $model->clearMediaCollection($collection);
            $model->addMediaFromRequest('image')->toMediaCollection($collection);
        }
    }

    protected function seoFields(Request $request): array
    {
        return [
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
        ];
    }
}
