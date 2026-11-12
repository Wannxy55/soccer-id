<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FieldController extends Controller
{
    // 1. Tampilkan Semua Lapangan
    public function index()
    {
        $fields = Field::latest()->get();
        return view('admin.fields.index', compact('fields'));
    }

    // 2. Tampilkan Form Tambah Lapangan
    public function create()
    {
        return view('admin.fields.create');
    }

    // 3. Simpan Data Lapangan & Foto Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'price_per_hour' => 'required|numeric|min:0',
            'size' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('fields', 'public');
        }

        Field::create([
            'name' => $request->name,
            'type' => $request->type,
            'price_per_hour' => $request->price_per_hour,
            'size' => $request->size,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => 'active',
        ]);

        return redirect()->route('admin.fields.index')->with('success', 'Lapangan berhasil ditambahkan!');
    }

    // 4. Detail Lapangan (Redirect ke Edit)
    public function show(Field $field)
    {
        return redirect()->route('admin.fields.edit', $field->id);
    }

    // 5. Tampilkan Form Edit Lapangan
    public function edit(Field $field)
    {
        return view('admin.fields.edit', compact('field'));
    }

    // 6. Update Data Lapangan & Foto
    public function update(Request $request, Field $field)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'price_per_hour' => 'required|numeric|min:0',
            'size' => 'required|string',
            'status' => 'required|in:active,inactive,maintenance',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $field->image;
        if ($request->hasFile('image')) {
            if ($field->image && Storage::disk('public')->exists($field->image)) {
                Storage::disk('public')->delete($field->image);
            }
            $imagePath = $request->file('image')->store('fields', 'public');
        }

        $field->update([
            'name' => $request->name,
            'type' => $request->type,
            'price_per_hour' => $request->price_per_hour,
            'size' => $request->size,
            'status' => $request->status,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.fields.index')->with('success', 'Data lapangan berhasil diperbarui!');
    }

    // 7. Hapus Lapangan
    public function destroy(Field $field)
    {
        if ($field->image && Storage::disk('public')->exists($field->image)) {
            Storage::disk('public')->delete($field->image);
        }

        $field->delete();

        return redirect()->route('admin.fields.index')->with('success', 'Lapangan berhasil dihapus!');
    }
}