<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\ReceivedPrescription;

class DashboardController extends Controller
{
    public function index()
    {
        $medicineCount = Medicine::count();
        $lowStockCount = Medicine::where('stock', '<', 10)->count();
        $prescriptionCount = ReceivedPrescription::where('status', 'Pending')->count();
        $recentPrescriptions = ReceivedPrescription::latest()->take(5)->get();

        return view('dashboard', compact('medicineCount', 'lowStockCount', 'prescriptionCount', 'recentPrescriptions'));
    }
}
