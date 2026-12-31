<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\StaffResource;
use App\Models\Staff;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StaffApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $staff = Staff::where('is_active', true)->orderBy('name')->get();

        return StaffResource::collection($staff);
    }
}
