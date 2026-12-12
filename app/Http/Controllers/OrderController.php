<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Figure;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use App\Models\User;
use App\Notifications\NewOrderPlaced;
use Illuminate\Support\Facades\Notification;
use App\Notifications\LowStockAlert;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Order::class);

        $query = Order::withCount('items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return Inertia::render('Orders/Index', [
            'orders'   => $query->paginate(20)->withQueryString(),
            'statuses' => Order::STATUSES,
            'current'  => $request->status ?? '',
        ]);
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        return Inertia::render('Orders/Show', [
            'order'    => $order->load('items'),
            'statuses' => Order::STATUSES,
            'can'      => [
                'update' => Gate::allows('update', $order),
                'cancel' => Gate::allows('cancel', $order),
            ],
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        Gate::authorize('update', $order);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        if ($validated['status'] === 'cancelled') {
            Gate::authorize('cancel', $order);

            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    if ($item->figure_id) {
                        Figure::where('id', $item->figure_id)->increment('stock', $item->quantity);
                    }
                }

                $order->update(['status' => 'cancelled']);
            });
        } else {
            $order->update(['status' => $validated['status']]);
        }

        return back()->with('success', 'อัปเดตสถานะเป็น "' . Order::STATUSES[$validated['status']] . '" แล้ว');
    }

    public function store(StoreOrderRequest $request)
    {
        $lowStock = [];

        $order = DB::transaction(function () use ($request, &$lowStock) {
            $order = Order::create([
                'customer_name'  => $request->validated('customer_name'),
                'customer_phone' => $request->validated('customer_phone'),
            ]);

            $total = 0;

            foreach ($request->validated('items') as $line) {
                $figure = Figure::lockForUpdate()->findOrFail($line['figure_id']);

                if ($figure->stock < $line['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "{$figure->name} เหลือไม่พอ (เหลือ {$figure->stock} ชิ้น)",
                    ]);
                }

                $wasAbove = $figure->stock > Figure::LOW_STOCK;

                $figure->decrement('stock', $line['quantity']);

                if ($wasAbove && $figure->stock <= Figure::LOW_STOCK) {
                    $lowStock[] = $figure;
                }

                $order->items()->create([
                    'figure_id' => $figure->id,
                    'name'      => $figure->name,
                    'price'     => $figure->price,
                    'quantity'  => $line['quantity'],
                ]);

                $total += $figure->price * $line['quantity'];
            }

            $order->update(['total' => $total]);

            return $order;
        });

        $owners = User::where('role', 'owner')->get();

        Notification::send($owners, new NewOrderPlaced($order));

        foreach ($lowStock as $figure) {
            Notification::send($owners, new LowStockAlert($figure));
        }

        return redirect('/figures')
            ->with('success', "สั่งซื้อสำเร็จ! เลขที่ออเดอร์ #{$order->id} ร้านจะติดต่อกลับทางเบอร์โทรที่ให้ไว้");
    }
}