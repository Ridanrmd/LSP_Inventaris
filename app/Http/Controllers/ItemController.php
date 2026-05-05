<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query();

        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->q.'%')
                ->orWhere('category', 'like', '%'.$request->q.'%')
                ->orWhere('description', 'like', '%'.$request->q.'%');
        }

        $items = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,dipinjam,rusak',
            'location' => 'nullable|string|max:150',
        ]);

        $item = Item::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_item',
            'subject_type' => Item::class,
            'subject_id' => $item->id,
            'description' => 'Menambahkan barang baru: '.$item->name,
        ]);

        return redirect()->route(auth()->user()->role.'.items.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:tersedia,dipinjam,rusak',
            'location' => 'nullable|string|max:150',
        ]);

        $item->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_item',
            'subject_type' => Item::class,
            'subject_id' => $item->id,
            'description' => 'Memperbarui barang: '.$item->name,
        ]);

        return redirect()->route(auth()->user()->role.'.items.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $itemName = $item->name;
        $item->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_item',
            'subject_type' => Item::class,
            'subject_id' => $item->id,
            'description' => 'Menghapus barang: '.$itemName,
        ]);

        return redirect()->route(auth()->user()->role.'.items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
