@extends('layouts.app')

@section('title', 'Received Prescriptions')

@section('content')
<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Ref ID</th>
                    <th>Patient</th>
                    <th>Medicines</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prescriptions as $p)
                <tr>
                    <td><strong>#{{ $p->hospital_prescription_id }}</strong></td>
                    <td>{{ $p->patient_name }}</td>
                    <td>
                        <ul class="list-unstyled mb-0">
                        @foreach($p->items as $item)
                            <li class="d-flex align-items-start gap-2 mb-1">
                                @if($item->dispense_status === 'dispensed')
                                    <span class="badge bg-success mt-1" title="Dispensed"><i class="fa-solid fa-check"></i></span>
                                @elseif($item->dispense_status === 'unavailable')
                                    <span class="badge bg-danger mt-1" title="Unavailable"><i class="fa-solid fa-xmark"></i></span>
                                @else
                                    <span class="badge bg-secondary mt-1" title="Pending"><i class="fa-solid fa-clock"></i></span>
                                @endif
                                <div>
                                    <span>{{ $item->quantity }}x {{ $item->medicine_name }}</span>
                                    @if($item->dispense_status === 'unavailable')
                                        <br><small class="text-danger fw-semibold">Not in stock</small>
                                    @elseif($item->instruction)
                                        <br><small class="text-muted">Sig: {{ $item->instruction }}</small>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                        </ul>
                    </td>
                    <td>
                        @php
                            $statusMap = [
                                'Pending'             => 'warning',
                                'Dispensed'           => 'success',
                                'Partially Dispensed' => 'info',
                                'Not Available'       => 'danger',
                            ];
                            $color = $statusMap[$p->status] ?? 'secondary';
                        @endphp
                        <span class="badge rounded-pill bg-{{ $color }} px-3 py-2">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td>
                        @if($p->status === 'Pending')
                            <form action="/prescriptions/{{ $p->id }}/dispense" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-capsules me-1"></i>Dispense
                                </button>
                            </form>
                        @else
                            <button class="btn btn-sm btn-outline-secondary" disabled>Done</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="fa-solid fa-inbox fa-2x mb-2 d-block opacity-30"></i>
                        No received prescriptions yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
