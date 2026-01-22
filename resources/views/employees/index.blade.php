@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>{{ \App\Models\Employee::count() }}</h3>
                <p>Total Employees</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-money-bill-wave"></i>
                <h3>{{ number_format(\App\Models\Employee::avg('stipend'), 2) }}</h3>
                <p>Average Stipend</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-building"></i>
                <h3>{{ \App\Models\Employee::select('department')->distinct()->count() }}</h3>
                <p>Departments</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-calendar-alt"></i>
                <h3>{{ \App\Models\Employee::whereDate('created_at', today())->count() }}</h3>
                <p>Added Today</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-list me-2"></i>Employee List</h4>
            <a href="{{ route('employees.create') }}" class="btn btn-gradient">
                <i class="fas fa-plus me-1"></i> Add New Employee
            </a>
        </div>
        <div class="card-body">
            <table class="table table-hover" id="employeesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile No.</th>
                        <th>Department</th>
                        <th>Stipend</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-images me-2"></i>Employee Photos</h4>
        </div>
        <div class="card-body">
            <div class="row" id="employeePhotos">
                @foreach($employees = \App\Models\Employee::latest()->take(12)->get() as $employee)
                <div class="col-md-2 col-sm-3 col-4 mb-3">
                    <div class="text-center">
                        @if($employee->photo)
                            <img src="{{ asset('storage/'.$employee->photo) }}"
                                 class="employee-photo rounded-circle mb-2"
                                 alt="{{ $employee->name }}"
                                 data-bs-toggle="tooltip"
                                 title="{{ $employee->name }} - {{ $employee->department }}">
                        @else
                            <img src="{{ asset('images/default-avatar.png') }}"
                                 class="employee-photo rounded-circle mb-2"
                                 alt="{{ $employee->name }}"
                                 data-bs-toggle="tooltip"
                                 title="{{ $employee->name }} - {{ $employee->department }}">
                        @endif
                        <p class="small mb-0">{{ \Str::limit($employee->name, 10) }}</p>
                        <p class="small text-muted">{{ $employee->employee_id }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    var table = $('#employeesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('employees.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'photo', name: 'photo', orderable: false, searchable: false},
            {data: 'employee_id', name: 'employee_id'},
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'mobile_number', name: 'mobile_number'},
            {data: 'department', name: 'department'},
            {data: 'stipend', name: 'stipend',
             render: function(data) {
                 return '$' + parseFloat(data).toFixed(2);
             }},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search employees..."
        }
    });

    // Make rows clickable to view details
    $('#employeesTable tbody').on('click', 'tr', function(e) {
        if (!$(e.target).is('a, button')) {
            var data = table.row(this).data();
            if (data) {
                window.location.href = '/employees/' + data.id;
            }
        }
    });

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>
@endpush
