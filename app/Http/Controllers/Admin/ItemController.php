<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    /**
     * Display a listing of items with search, filter, and pagination.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $status = $request->string('status')->trim()->value();
        $allowedSorts = ['name', 'status', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $direction = strtolower($request->query('direction', 'desc')) === 'asc' ? 'asc' : 'desc';

        $items = Item::query()
            ->with('creator')
            ->search($search)
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('admin.items.index', compact('items', 'search', 'status', 'sort', 'direction'));
    }

    /**
     * Show the form for creating a new item.
     */
    public function create(): View
    {
        return view('admin.items.create');
    }

    /**
     * Store a newly created item in storage.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = $request->user()->id;

        $item = Item::create($validated);

        return redirect()
            ->route('admin.items.index')
            ->with('success', "Item '{$item->name}' berhasil ditambahkan.");
    }

    /**
     * Display the specified item.
     */
    public function show(Item $item): View
    {
        $item->load('creator');

        return view('admin.items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(Item $item): View
    {
        return view('admin.items.edit', compact('item'));
    }

    /**
     * Update the specified item in storage.
     */
    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()
            ->route('admin.items.index')
            ->with('success', "Item '{$item->name}' berhasil diperbarui.");
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy(Item $item): RedirectResponse
    {
        $name = $item->name;
        $item->delete();

        return redirect()
            ->route('admin.items.index')
            ->with('success', "Item '{$name}' berhasil dihapus.");
    }
}
