<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount('purchases');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('contact_person', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $suppliers = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:suppliers,name',
            'contact_person' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:500',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $supplier = Supplier::create($validated);

        ActivityLogger::log(
            'supplier.create',
            "Menambahkan supplier {$supplier->name}",
            $supplier,
            null,
            $supplier->only(['name', 'contact_person', 'phone', 'email', 'is_active'])
        );

        return back()->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:suppliers,name,' . $supplier->id,
            'contact_person' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:500',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $old = $supplier->only(['name', 'contact_person', 'phone', 'email', 'is_active']);

        $supplier->update($validated);

        ActivityLogger::log(
            'supplier.update',
            "Memperbarui data supplier {$supplier->name}",
            $supplier,
            $old,
            $supplier->only(['name', 'contact_person', 'phone', 'email', 'is_active'])
        );

        return back()->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->purchases()->exists()) {
            return back()->with('error', 'Supplier tidak dapat dihapus karena sudah terhubung dengan riwayat Purchase Order.');
        }

        $name = $supplier->name;
        $supplier->delete();

        ActivityLogger::log(
            'supplier.delete',
            "Menghapus supplier {$name}",
            null,
            ['name' => $name],
            null
        );

        return back()->with('success', 'Supplier berhasil dihapus.');
    }
}
