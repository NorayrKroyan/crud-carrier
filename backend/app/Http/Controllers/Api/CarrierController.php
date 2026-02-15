<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    public function index(Request $request)
    {
        $showDeleted = (int)$request->query('show_deleted', 0);

        $q = Carrier::query();

        if (!$showDeleted) {
            $q->where('is_deleted', 0);
        }

        return $q->orderBy('carrier_name')->get();
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['is_deleted'] = 0;
        $data['date_created'] = time();
        $data['date_modified'] = time();

        $carrier = Carrier::create($data);

        return response()->json($carrier);
    }

    public function update(Request $request, $id)
    {
        $carrier = Carrier::findOrFail($id);

        $data = $this->validated($request);
        $data['date_modified'] = time();

        $carrier->update($data);

        return response()->json($carrier);
    }

    public function destroy($id)
    {
        $carrier = Carrier::findOrFail($id);
        $carrier->is_deleted = 1;
        $carrier->date_modified = time();
        $carrier->save();

        return response()->json(['success' => true]);
    }

    public function restore($id)
    {
        $carrier = Carrier::findOrFail($id);
        $carrier->is_deleted = 0;
        $carrier->date_modified = time();
        $carrier->save();

        return response()->json(['success' => true]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'carrier_name'    => ['required', 'string', 'max:100'],
            'usdot_number'    => ['nullable', 'string', 'max:10'],
            'id_drive'        => ['nullable', 'string', 'max:40'],
            'mailing_address' => ['nullable', 'string'],
            'billing_emails'  => ['nullable', 'string', 'max:255'],
            'latitude'        => ['nullable', 'numeric'],
            'longitude'       => ['nullable', 'numeric'],
        ]);
    }
}
