@extends('layouts.app')

@section('title', 'Medicines Inventory')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-4">Add New Medicine</h5>
            <form action="/medicines" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Medicine Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="Amoxicillin 500mg">
                </div>
                <div class="mb-3">
                    <label class="form-label">Initial Stock</label>
                    <input type="number" name="stock" class="form-control" required min="0" value="0">
                </div>
                <div class="mb-3">
                    <label class="form-label">Price (₱)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required min="0" value="0.00">
                </div>
                <button type="submit" class="btn btn-primary w-100">Save Medicine</button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-4">Inventory List</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($medicines as $med)
                        <tr>
                            <td>{{ $med->id }}</td>
                            <td>{{ $med->name }}</td>
                            <td>
                                @if($med->stock < 10)
                                    <span class="text-danger fw-bold"><i class="fa-solid fa-triangle-exclamation"></i> {{ $med->stock }}</span>
                                @else
                                    {{ $med->stock }}
                                @endif
                            </td>
                            <td>₱{{ number_format($med->price, 2) }}</td>
                            <td>
                                <form action="/medicines/{{ $med->id }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this medicine?')"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No medicines found in inventory.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
