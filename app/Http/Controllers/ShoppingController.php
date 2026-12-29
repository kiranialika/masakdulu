<?php
namespace App\Http\Controllers;
use App\Models\ShoppingListItem;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShoppingController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Shopping/Index', [
            'items' => $request->user()->shoppingListItems()->orderBy('is_checked')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit' => ['required', 'string', 'max:30'],
        ]);
        $request->user()->shoppingListItems()->create($data);
        return back()->with('success', 'Item ditambahkan ke daftar belanja.');
    }

    public function update(Request $request, ShoppingListItem $shoppingItem)
    {
        abort_unless($shoppingItem->user_id === $request->user()->id, 403);
        $data = $request->validate(['is_checked' => ['required', 'boolean']]);
        $shoppingItem->update($data);
        return back();
    }

    public function destroy(Request $request, ShoppingListItem $shoppingItem)
    {
        abort_unless($shoppingItem->user_id === $request->user()->id, 403);
        $shoppingItem->delete();
        return back()->with('success', 'Item dihapus.');
    }
}
