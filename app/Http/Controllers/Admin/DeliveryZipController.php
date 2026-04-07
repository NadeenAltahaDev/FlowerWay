<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZip;
use Illuminate\Http\Request;

class DeliveryZipController extends Controller
{
    public function index()
    {
        $zips = DeliveryZip::query()
            ->orderByDesc('is_active')
            ->orderBy('postal_code')
            ->paginate(20);

        return view('admin.delivery_zips.index', compact('zips'));
    }

    public function create()
    {
        return view('admin.delivery_zips.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'postal_code' => ['required', 'string', 'max:10'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $data['postal_code'] = strtoupper(preg_replace('/\s+/', '', trim($data['postal_code'])));
        $data['is_active'] = (bool)($data['is_active'] ?? false);

        DeliveryZip::updateOrCreate(
            ['postal_code' => $data['postal_code']],
            ['is_active' => $data['is_active']]
        );

        return redirect()->route('admin.delivery-zips.index')->with('success', 'Delivery ZIP saved.');
    }

    public function edit(DeliveryZip $delivery_zip)
    {
        return view('admin.delivery_zips.edit', ['zip' => $delivery_zip]);
    }

    public function update(Request $request, DeliveryZip $delivery_zip)
    {
        $data = $request->validate([
            'postal_code' => ['required', 'string', 'max:10'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $data['postal_code'] = strtoupper(preg_replace('/\s+/', '', trim($data['postal_code'])));
        $data['is_active'] = (bool)($data['is_active'] ?? false);

        $delivery_zip->update($data);

        return redirect()->route('admin.delivery-zips.index')->with('success', 'Delivery ZIP updated.');
    }

    public function destroy(DeliveryZip $delivery_zip)
    {
        $delivery_zip->delete();
        return redirect()->route('admin.delivery-zips.index')->with('success', 'Delivery ZIP deleted.');
    }
}
