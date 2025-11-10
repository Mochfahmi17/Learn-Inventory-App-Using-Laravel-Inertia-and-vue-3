<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockCard;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::orderBy('name', 'asc')->get();
        return Inertia::render('item/ItemsView', ['items' => $items]);
    }

    public function add()
    {
        return Inertia::render('item/ItemAddView');
    }

    public function store(Request $request)
    {
        $validatedFields = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|numeric',
            'unit' => 'required|string'
        ]);

        Item::create([
            'name' => $validatedFields['name'],
            'stock' => $validatedFields['stock'],
            'unit' => $validatedFields['unit'],
        ]);

        return redirect()->route('items.index')->with('success', 'Item created successsfully.');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return Inertia::render('item/ItemEditView', ['item' => $item]);
    }

    public function update(Request $request, $id)
    {
        $validatedFields = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string'
        ]);

        $item = Item::findOrFail($id);
        $item->update([
            'name' => $validatedFields['name'],
            'unit' => $validatedFields['unit'],
        ]);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function editStock($id)
    {
        $item = Item::findOrFail($id);
        return Inertia::render('item/ItemEditStockView', ['item' => $item]);
    }

    public function updateStock(Request $request, $id)
    {
        $validatedFields = $request->validate([
            'qty' => 'required|string',
            'note' => 'required|in:in,out',
            'description' => 'required|string'
        ]);

        $item = Item::findOrfail($id);
        if ($validatedFields['note'] === 'in') {
            $item->increment('stock', $validatedFields['qty']);
        }

        if ($validatedFields['note'] === 'out') {
            if ($item->stock < $validatedFields['qty']) {
                return redirect()->route('items.index')->with('error', 'Stock out exceeds available quantity.');
            }

            $item->decrement('stock', $validatedFields['qty']);
        }

        // Update stock card
        StockCard::create([
            'item_id' => $item->id,
            'qty' => $validatedFields['qty'],
            'note' => $validatedFields['note'],
            'description' => $validatedFields['description']
        ]);

        return redirect()->route('items.index')->with('success', 'Item stock updated successfully!');
    }

    public function viewStockCard($id)
    {
        $item = Item::with('stockCard')->findOrFail($id);

        return Inertia::render('item/StockCardView', ['item' => $item]);
    }
}
