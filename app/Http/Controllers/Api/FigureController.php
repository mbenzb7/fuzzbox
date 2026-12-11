<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FigureResource;
use App\Models\Figure;

class FigureController extends Controller
{
    public function index()
    {
        return FigureResource::collection(Figure::paginate(12));
    }

    public function show(Figure $figure)
    {
        return new FigureResource($figure->load('variations'));
    }
}