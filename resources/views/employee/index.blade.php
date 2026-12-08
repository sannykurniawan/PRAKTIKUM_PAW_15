
@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col-lg-6">
                <h4 class="mb-3">{{ $pageTitle }}</h4>
            </div>

            <div class="col-lg-6">
                <ul class="list-inline mb-0 float-end">
                    <li class="list-inline-item">
                        <a href="{{ route('employees.exportExcel') }}" class="btn btn-outline-success">
                            <i class="bi bi-download me-1"></i> to Excel
                        </a>
                    </li>

                    <li class="list-inline-item">|</li>

                    <li class="list-inline-item">
                        <a href="{{ route('employees.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Create Employee
                        </a>
                    </li>

                    <li class="list-inline-item">
                        <a href="{{ route('employees.exportPdf') }}" class="btn btn-outline-danger">
                            <i class="bi bi-download me-1"></i> to PDF
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Employee Table -->
        <div class="table-responsive">
            <table id="employeeTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>No</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Position</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        new DataTable('#employeeTable', {
            serverSide: true,
            processing: true,
            ajax: '/getEmployees',
            columns: [
                { data: 'id', name: 'id', visible: false },
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'firstname', name: 'firstname' },
                { data: 'lastname', name: 'lastname' },
                { data: 'email', name: 'email' },
                { data: 'age', name: 'age' },
                { data: 'position.name', name: 'position.name' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false },
            ],
            order: [[0, 'desc']],
            lengthMenu: [10, 25, 50, 100, { label: 'All', value: -1 }],
        });
    </script>
@endpush
