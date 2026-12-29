<?php
namespace App\Http\Controllers;
use App\Models\Ingredient;
use App\Models\PantryItem;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PantryController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->pantryItems()->orderBy('expiry_date')->get();
        if ($status = $request->query('status')) {
            $items = $items->where('status', $status)->values();
        }
        return Inertia::render('Pantry/Index', [
            'items' => $items,
            'templates' => Ingredient::orderBy('category')->orderBy('name')->get(),
            'filter' => $request->query('status', ''),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $request->user()->pantryItems()->create($data);
        return back()->with('success', 'Bahan ditambahkan ke stok dapur.');
    }

    public function update(Request $request, PantryItem $pantryItem)
    {
        abort_unless($pantryItem->user_id === $request->user()->id, 403);
        $pantryItem->update($this->validated($request));
        return back()->with('success', 'Stok bahan diperbarui.');
    }

    public function destroy(Request $request, PantryItem $pantryItem)
    {
        abort_unless($pantryItem->user_id === $request->user()->id, 403);
        $pantryItem->delete();
        return back()->with('success', 'Bahan dihapus dari stok.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'ingredient_id' => ['nullable', 'exists:ingredients,id'],
            'name' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit' => ['required', 'string', 'max:30'],
            'purchase_date' => ['nullable', 'date'],
            'expiry_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:50'],
            'estimated_price' => ['nullable', 'integer', 'min:0'],
        ], [], [
            'name' => 'nama bahan', 'quantity' => 'jumlah', 'unit' => 'satuan',
            'expiry_date' => 'tanggal kedaluwarsa', 'location' => 'lokasi simpan',
        ]);
    }
}
