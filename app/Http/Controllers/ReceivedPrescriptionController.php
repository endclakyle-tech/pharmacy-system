<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReceivedPrescription;
use App\Models\Medicine;
use Illuminate\Support\Facades\Http;

class ReceivedPrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = ReceivedPrescription::with('items')->latest()->get();
        return view('prescriptions.index', compact('prescriptions'));
    }

    public function dispense($id)
    {
        $prescription = ReceivedPrescription::with('items')->findOrFail($id);

        if ($prescription->status === 'Dispensed') {
            return redirect()->back()->with('error', 'This prescription has already been fully dispensed.');
        }

        $dispensedItems   = [];
        $unavailableItems = [];

        // Process each item — partial dispensing allowed
        foreach ($prescription->items as $item) {
            $medicine = Medicine::where('name', $item->medicine_name)->first();

            if (!$medicine) {
                // Medicine doesn't exist in inventory
                $item->update(['dispense_status' => 'unavailable']);
                $unavailableItems[] = [
                    'medicine_name' => $item->medicine_name,
                    'quantity'      => $item->quantity,
                    'reason'        => 'Not found in inventory'
                ];
            } elseif ($medicine->stock < $item->quantity) {
                // Insufficient stock
                $item->update(['dispense_status' => 'unavailable']);
                $unavailableItems[] = [
                    'medicine_name' => $item->medicine_name,
                    'quantity'      => $item->quantity,
                    'reason'        => "Insufficient stock (Available: {$medicine->stock})"
                ];
            } else {
                // Deduct stock and mark dispensed
                $medicine->decrement('stock', $item->quantity);
                $item->update(['dispense_status' => 'dispensed']);
                $dispensedItems[] = [
                    'medicine_name' => $item->medicine_name,
                    'quantity'      => $item->quantity
                ];
            }
        }

        // Determine overall prescription status
        if (empty($dispensedItems)) {
            $overallStatus = 'Not Available';
        } elseif (empty($unavailableItems)) {
            $overallStatus = 'Dispensed';
        } else {
            $overallStatus = 'Partially Dispensed';
        }

        $prescription->update(['status' => $overallStatus]);

        // Send detailed report BACK to Hospital via REST API
        try {
            $hospitalUrl = env('API_PROVIDER_URL', 'http://127.0.0.1:8000') . '/api/prescriptions/dispense-report';
            Http::post($hospitalUrl, [
                'prescription_id'  => $prescription->hospital_prescription_id,
                'status'           => $overallStatus,
                'dispensed_items'  => $dispensedItems,
                'unavailable_items'=> $unavailableItems,
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send dispense report to hospital: ' . $e->getMessage());
        }

        // Show appropriate flash message
        if ($overallStatus === 'Dispensed') {
            $msg = 'All medicines dispensed successfully! Hospital has been notified.';
        } elseif ($overallStatus === 'Partially Dispensed') {
            $unavailableNames = implode(', ', array_column($unavailableItems, 'medicine_name'));
            $msg = "Partially dispensed. The following medicines were unavailable: {$unavailableNames}. Hospital has been notified.";
        } else {
            $msg = 'None of the medicines could be dispensed due to insufficient stock. Hospital has been notified.';
        }

        return redirect()->back()->with('success', $msg);
    }
}
