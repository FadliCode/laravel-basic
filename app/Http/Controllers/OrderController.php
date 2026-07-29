<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Http\Requests\OrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer','warehouse'])->latest()->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->pluck('name','id');
        $warehouses = Warehouse::orderBy('name')->pluck('name','id');
        return view('orders.create', compact('customers','warehouses'));
    }

    public function store(OrderRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();
        Order::create($data);

        return redirect()->route('orders.index')->with('success','Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['customer','warehouse','creator','updater']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $customers = Customer::orderBy('name')->pluck('name','id');
        $warehouses = Warehouse::orderBy('name')->pluck('name','id');
        return view('orders.edit', compact('order','customers','warehouses'));
    }

    public function update(OrderRequest $request, Order $order)
    {
        $data = $request->validated();
        $data['updated_by'] = Auth::id();
        $order->update($data);

        return redirect()->route('orders.index')->with('success','Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success','Order deleted.');
    }
}
