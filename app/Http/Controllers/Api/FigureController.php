<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FigureRequest;
use App\Http\Resources\FigureResource;
use App\Models\Figure;
use Illuminate\Support\Facades\Gate;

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

    public function store(FigureRequest $request)
    {
        Gate::authorize('create', Figure::class);

        $figure = Figure::create($request->validated());

        return (new FigureResource($figure))
            ->response()
            ->setStatusCode(201);
    }

    public function update(FigureRequest $request, Figure $figure)
    {
        Gate::authorize('update', $figure);

        $figure->update($request->validated());

        return new FigureResource($figure);
    }

    public function destroy(Figure $figure)
    {
        Gate::authorize('delete', $figure);

        $figure->delete();

        return response()->noContent();
    }
}