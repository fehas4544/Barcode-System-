<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'item_code' => 'required|string|unique:items,item_code',
            'short_name' => 'nullable|string',
            'hsn_code' => 'nullable|string',
            'unit' => 'nullable|string',
            'supplier' => 'nullable|string',
            'brand' => 'nullable|string',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'variants' => 'required|array',
            'custom_fields' => 'nullable|array',
        ]);

        \DB::transaction(function () use ($request, $validated) {
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('items', 'public');
            }

            $item = \App\Models\Item::create([
                'name' => $validated['name'],
                'item_code' => $validated['item_code'],
                'short_name' => $validated['short_name'],
                'hsn_code' => $validated['hsn_code'],
                'unit' => $validated['unit'],
                'supplier' => $validated['supplier'],
                'brand' => $validated['brand'],
                'category' => $validated['category'],
                'photo_path' => $photoPath,
                'description' => $validated['description'],
            ]);

            // Save Variants
            if ($request->has('variants')) {
                foreach ($request->variants as $variantData) {
                    $item->variants()->create([
                        'batch_number' => $variantData['batch_number'] ?? null,
                        'barcode' => $variantData['barcode'] ?? null,
                        'expiry_date' => $variantData['expiry_date'] ?? null,
                        'buying_price' => $variantData['buying_price'] ?? 0,
                        'sales_price' => $variantData['sales_price'] ?? 0,
                        'min_price' => $variantData['min_price'] ?? 0,
                        'wholesale_price' => $variantData['wholesale_price'] ?? 0,
                        'mrp' => $variantData['mrp'] ?? 0,
                    ]);
                }
            }

            // Save Custom Fields
            if ($request->has('custom_fields')) {
                foreach ($request->custom_fields as $fieldData) {
                    if (!empty($fieldData['name'])) {
                        $item->customFields()->create([
                            'field_name' => $fieldData['name'],
                            'field_value' => $fieldData['value'] ?? null,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('items.create')->with('success', 'Item and variants created successfully!');
    }

    public function barcode()
    {
        $items = \App\Models\Item::with('variants')->get();
        return view('items.barcode', compact('items'));
    }
}
