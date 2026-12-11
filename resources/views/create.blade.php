<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        .header-gradient { background: linear-gradient(135deg, #4f46e5, #3730a3); color: white; }
    </style>
</head>
<body class="bg-light py-4">
    <div class="container" style="max-width: 650px;">
        <div class="card shadow border-0 rounded-4 overflow-hidden">
            <div class="header-gradient text-center p-4">
                <h3 class="mb-1">🎓 Student Registration</h3>
                <small>Complete the form below to register as a new student</small>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf
                    <h6 class="text-primary fw-bold mb-3">👤 Personal Information</h6>
                    <div class="mb-3">
                        <input type="text" name="student_name" class="form-control" placeholder="Student Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                    </div>
                    <div class="mb-4">
                        <select name="gender" class="form-select" required>
                            <option value="">Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <h6 class="text-primary fw-bold mb-3">🏛 Academic Information</h6>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label small text-muted">Enrollment Date</label>
                            <input type="date" name="enrollment_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <select name="department_id" class="form-select" required>
                            <option value="">Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->dept_id }}">{{ $dept->dept_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <h6 class="text-primary fw-bold mb-3">📝 Additional Information</h6>
                    <div class="mb-4">
                        <textarea name="description" class="form-control" rows="3" placeholder="Enter any additional information about the student"></textarea>
                    </div>

                    <div class="d-flex gap-2 justify-content-between">
                        <button type="submit" class="btn btn-primary px-4">Submit Registration</button>
                        <button type="reset" class="btn btn-light border px-4">Reset Form</button>
                        <a href="{{ route('students.index') }}" class="btn btn-info text-white px-4">View Student List</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
