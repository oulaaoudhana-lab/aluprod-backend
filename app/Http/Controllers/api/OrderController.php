<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(Order::latest()->get());
    }

    public function store(Request $request)
    {
        $reference = 'CMD-' . str_pad(Order::count() + 1, 3, '0', STR_PAD_LEFT);
        
        $order = Order::create([
            'reference' => $reference,
            'customer_name' => $request->customer_name,
            'quantity_kg' => $request->quantity_kg,
            'unit_price' => $request->unit_price,
            'total_price' => $request->quantity_kg * $request->unit_price,
            'status' => 'En attente',
            'delivery_date' => $request->delivery_date,
            'user_id' => auth()->id(),
        ]);

        return response()->json($order, 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        return response()->json($order);
    }

    public function destroy($id)
    {
        Order::findOrFail($id)->delete();
        return response()->json(['message' => 'Commande annulée']);
    }
}