<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Directory</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        .header-gradient { background: linear-gradient(135deg, #4f46e5, #3730a3); color: white; }
        .stat-box { background: rgba(255, 255, 255, 0.15); border-radius: 12px; padding: 15px; }
    </style>
</head>
<body class="bg-light py-4">
    <div class="container" style="max-width: 1000px;">
        <div class="card shadow border-0 rounded-4 overflow-hidden">
            <div class="header-gradient text-center p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <a href="{{ route('departments.index') }}" class="btn btn-sm btn-outline-light">Manage Departments</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-danger">Logout</button>
                    </form>
                </div>
                <h3>🎓 Student Directory</h3>
                <p class="small mb-4">Browse and manage all registered students</p>
                <div class="row justify-content-center g-3">
                    <div class="col-4 col-md-3">
                        <div class="stat-box">
                            <h3 class="mb-0 fw-bold">{{ $totalStudents }}</h3>
                            <small>Total Students</small>
                        </div>
                    </div>
                    <div class="col-4 col-md-3">
                        <div class="stat-box">
                            <h3 class="mb-0 fw-bold">{{ $totalDepartments }}</h3>
                            <small>Departments</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <!-- Search & Filter Form -->
                <form method="GET" action="{{ route('students.index') }}" class="mb-4">
                    <div class="mb-3">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="🔍 Search students by name, email, or department...">
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <select name="department_id" class="form-select" onchange="this.form.submit()">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->dept_id }}" {{ request('department_id') == $dept->dept_id ? 'selected' : '' }}>
                                        {{ $dept->dept_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="sort" class="form-select" onchange="this.form.submit()">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="gender" class="form-select" onchange="this.form.submit()">
                                <option value="">All Genders</option>
                                <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                    </div>
                </form>

                <!-- Students Table -->
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Student</th>
                                <th>Contact</th>
                                <th>Enrollment</th>
                                <th>Department</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            <tr>
                                <td>{{ $student->student_id }}</td>
                                <td>
                                    <strong>{{ $student->student_name }}</strong><br>
                                    <small class="text-muted">{{ $student->gender }}</small>
                                </td>
                                <td>
                                    ✉️ {{ $student->email }}<br>
                                    <small class="text-muted">📝 {{ $student->description ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    📅 {{ \Carbon\Carbon::parse($student->enrollment_date)->format('M d, Y') }}<br>
                                    <small class="text-muted">🕒 {{ number_format(\Carbon\Carbon::parse($student->enrollment_date)->floatDiffInYears(now()), 2) }} years</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                                        {{ $student->department->dept_name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('students.edit', $student->student_id) }}" class="btn btn-sm btn-outline-success">Edit</a>
                                    <form action="{{ route('students.destroy', $student->student_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this student?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $students->links() }}

                <div class="mt-4">
                    <a href="{{ route('students.create') }}" class="btn btn-primary w-100 py-2 fw-bold">+ Back to Student Form</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
