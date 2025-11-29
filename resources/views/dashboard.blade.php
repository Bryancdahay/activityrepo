<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        .dashboard-card {
            border-radius: 12px;
            padding: 20px;
            color: white;
            text-align: center;
        }
        .bg-total { background-color: #0d6efd; }
        .bg-courses { background-color: #198754; }
        .bg-enrollment { background-color: #ffc107; color: black; }
        .dashboard-card h2 { margin: 0; font-size: 2rem; }
        .dashboard-card p { margin: 5px 0 0; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">

    {{-- Dashboard Header --}}
    <div class="mb-4">
        <h1>Dashboard</h1>
        <p>Overview of students and courses</p>
    </div>

    {{-- Dashboard Cards --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="dashboard-card bg-total">
                <h2>{{ $students->count() }}</h2>
                <p>Total Students</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="dashboard-card bg-courses">
                <h2>3</h2>
                <p>Active Courses</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="dashboard-card bg-enrollment">
                <h2>
                    @php
                        $enrollmentRate = $students->count() > 0 ? round(($students->count() / 50) * 100) : 0;
                    @endphp
                    {{ $enrollmentRate }}%
                </h2>
                <p>Enrollment Rate</p>
            </div>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Add Student Form --}}
    <div class="card mb-4">
        <div class="card-header">Add New Student</div>
        <div class="card-body">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" required>
                        @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">Add Student</button>
            </form>
        </div>
    </div>

    {{-- Students Table --}}
    <div class="card">
        <div class="card-header">Student List</div>
        <div class="card-body">
            @if($students->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->phone }}</td>
                                <td>{{ $student->address }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No students found.</p>
            @endif
        </div>
    </div>

</div>

</body>
</html>
