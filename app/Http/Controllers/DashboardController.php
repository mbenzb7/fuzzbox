<?php

namespace App\Http\Controllers;

use App\Models\Figure;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke()
    {
        Gate::authorize('view-dashboard');

        return Inertia::render('Dashboard', [
            'stats'     => $this->stats(),
            'daily'     => $this->dailySales(),
            'top'       => $this->topProducts(),
            'low_stock' => Figure::where('stock', '<=', Figure::LOW_STOCK)
                ->orderBy('stock')
                ->limit(10)
                ->get(['id', 'name', 'stock']),
        ]);
    }

    private function stats(): array
    {
        return [
            'today_sales'  => (int) Order::valid()->whereDate('created_at', today())->sum('total'),
            'today_orders' => Order::valid()->whereDate('created_at', today())->count(),
            'month_sales'  => (int) Order::valid()
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->sum('total'),
            'pending'      => Order::where('status', 'pending')->count(),
        ];
    }

    private function dailySales()
    {
        $rows = Order::valid()
            ->where('created_at', '>=', today()->subDays(6))
            ->selectRaw('date(created_at) as day, sum(total) as sales, count(*) as orders')
            ->groupBy('day')
            ->get()
            ->keyBy('day');

        return collect(range(6, 0))->map(function ($daysAgo) use ($rows) {
            $date = today()->subDays($daysAgo);
            $row = $rows->get($date->toDateString());

            return [
                'label'  => $date->format('d/m'),
                'sales'  => (int) ($row?->sales ?? 0),
                'orders' => (int) ($row?->orders ?? 0),
            ];
        });
    }

    private function topProducts()
    {
        return OrderItem::whereHas('order', fn ($query) => $query->valid())
            ->selectRaw('name, sum(quantity) as qty, sum(price * quantity) as revenue')
            ->groupBy('name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();
    }
}