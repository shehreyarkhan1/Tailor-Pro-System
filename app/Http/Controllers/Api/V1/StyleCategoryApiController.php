<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\StyleCategoryResource;
use App\Models\StyleCategory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StyleCategoryApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $categories = StyleCategory::where('is_active', true)
            ->with('activeOptions')
            ->orderBy('sort_order')
            ->get();

        return StyleCategoryResource::collection($categories);
    }
}
