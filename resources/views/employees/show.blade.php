@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="detail-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0"><i class="fas fa-user me-2"></i>Employee Details</h3>
                <div>
                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash me-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>

            <div class="text-center mb-4">
                @if($employee->photo)
                    <img src="{{ asset('storage/'.$employee->photo) }}"
                         class="employee-photo rounded-circle"
                         alt="{{ $employee->name }}">
                @else
                    <img src="{{ asset('images/default-avatar.png') }}"
                         class="employee-photo rounded-circle"
                         alt="{{ $employee->name }}">
                @endif
                <h4 class="mt-3">{{ $employee->name }}</h4>
                <p class="text-muted">{{ $employee->employee_id }}</p>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Email Address</label>
                    <div class="form-control bg-light">{{ $employee->email }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Mobile Number</label>
                    <div class="form-control bg-light">{{ $employee->mobile_number }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Department</label>
                    <div class="form-control bg-light">{{ $employee->department }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Stipend</label>
                    <div class="form-control bg-light">${{ number_format($employee->stipend, 2) }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Created At</label>
                    <div class="form-control bg-light">{{ $employee->created_at->format('M d, Y H:i A') }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted">Last Updated</label>
                    <div class="form-control bg-light">{{ $employee->updated_at->format('M d, Y H:i A') }}</div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('employees.index') }}" class="btn btn-gradient">
                    <i class="fas fa-arrow-left me-1"></i> Back to Employee List
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
