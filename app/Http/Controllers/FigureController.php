<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Figure;
use Inertia\Inertia;
use App\Http\Requests\FigureRequest;
use Illuminate\Support\Facades\Gate;

class FigureController extends Controller
{
    public function index(Request $request)
    {
        $query = Figure::query();

        // ค้นหาจากชื่อ
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // เฉพาะที่มีของ
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // เรียงลำดับ
        match ($request->sort) {
            'price-asc'  => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            'name'       => $query->orderBy('name'),
            default      => $query->orderBy('id'),
        };

        return Inertia::render('Figures/Index', [
            'figures' => $query->paginate(12)->withQueryString(),
            'filters' => [
                'search'   => $request->search ?? '',
                'in_stock' => $request->boolean('in_stock'),
                'sort'     => $request->sort ?? 'default',
            ],
        ]);
    }

    public function show(Figure $figure)
    {
        return Inertia::render('Figures/Show', [
            'figure' => $figure->load('variations'),
            'can' => [
                'update' => Gate::allows('update', $figure),
                'delete' => Gate::allows('delete', $figure),
            ],
        ]);
    }

        public function create()
    {
        Gate::authorize('create', Figure::class);

        return Inertia::render('Figures/Create');
    }

    public function store(FigureRequest $request)
    {
        Gate::authorize('create', Figure::class);

        Figure::create($request->validated());

        return redirect('/figures');
    }

    public function edit(Figure $figure)
    {
        Gate::authorize('update', $figure);

        return Inertia::render('Figures/Edit', [
            'figure' => $figure,
        ]);
    }

    public function update(FigureRequest $request, Figure $figure)
    {
        Gate::authorize('update', $figure);

        $figure->update($request->validated());

        return redirect('/figures/' . $figure->id);
    }

    public function destroy(Figure $figure)
    {
        Gate::authorize('delete', $figure);

        $figure->delete();

        return redirect('/figures');
    }
}