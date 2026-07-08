@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <div class="fs-1 text-primary me-4"><i class="fa-solid fa-pills"></i></div>
            <div>
                <h5 class="text-muted mb-1">Total Medicines</h5>
                <h2 class="mb-0 fw-bold">{{ $medicineCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <div class="fs-1 text-danger me-4"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div>
                <h5 class="text-muted mb-1">Low Stock Alerts</h5>
                <h2 class="mb-0 fw-bold">{{ $lowStockCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 d-flex align-items-center">
            <div class="fs-1 text-warning me-4"><i class="fa-solid fa-clipboard-list"></i></div>
            <div>
                <h5 class="text-muted mb-1">Pending Prescriptions</h5>
                <h2 class="mb-0 fw-bold">{{ $prescriptionCount }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="glass-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold">Recent Received Prescriptions</h5>
        <a href="/prescriptions" class="btn btn-sm btn-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Ref ID</th>
                    <th>Patient Name</th>
                    <th>Status</th>
                    <th>Date Received</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPrescriptions as $p)
                <tr>
                    <td>#{{ $p->hospital_prescription_id }}</td>
                    <td>{{ $p->patient_name }}</td>
                    <td>
                        <span class="badge rounded-pill badge-{{ strtolower($p->status) }}">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td>{{ $p->created_at->format('M d, Y h:i A') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No pending prescriptions.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
