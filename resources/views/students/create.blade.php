<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { margin: 0; background-color: #eef2f6; padding: 30px 15px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: linear-gradient(135deg, #4f46e5, #3730a3); color: white; text-align: center; padding: 30px 20px; }
        .header h2 { margin: 0 0 6px; font-size: 24px; }
        .header p { margin: 0; opacity: 0.85; font-size: 14px; }
        .body { padding: 30px; }
        .section-title { color: #4338ca; font-size: 15px; font-weight: 700; margin: 20px 0 12px; display: flex; align-items: center; gap: 6px; }
        .section-title:first-child { margin-top: 0; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 12px; color: #64748b; margin-bottom: 4px; }
        input, select, textarea { width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155; outline: none; background: #fff; }
        input:focus, select:focus, textarea:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.12); }
        .btn-row { display: flex; gap: 10px; margin-top: 25px; }
        .btn { flex: 1; padding: 12px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; text-align: center; text-decoration: none; }
        .btn-submit { background: #4f46e5; color: white; }
        .btn-submit:hover { background: #4338ca; }
        .btn-reset { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
        .btn-list { background: #0ea5e9; color: white; }
        .btn-list:hover { background: #0284c7; }
        .alert-danger { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🎓 Student Registration</h2>
            <p>Complete the form below to register as a new student</p>
        </div>
        <div class="body">
            @if($errors->any())
                <div class="alert-danger">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <div class="section-title">👤 Personal Information</div>
                <div class="form-group">
                    <input type="text" name="student_name" value="{{ old('student_name') }}" placeholder="Student Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required>
                </div>
                <div class="form-group">
                    <select name="gender" required>
                        <option value="">Gender</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div class="section-title">🏛 Academic Information</div>
                <div class="form-group">
                    <label>Enrollment Date</label>
                    <input type="date" name="enrollment_date" value="{{ old('enrollment_date') }}" required>
                </div>
                <div class="form-group">
                    <select name="department_id" required>
                        <option value="">Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->dept_id }}" {{ old('department_id') == $dept->dept_id ? 'selected' : '' }}>
                                {{ $dept->dept_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="section-title">📝 Additional Information</div>
                <div class="form-group">
                    <textarea name="description" rows="3" placeholder="Enter any additional information about the student">{{ old('description') }}</textarea>
                </div>

                <div class="btn-row">
                    <button type="submit" class="btn btn-submit">Submit Registration</button>
                    <button type="reset" class="btn btn-reset">Reset Form</button>
                    <a href="{{ route('students.index') }}" class="btn btn-list">View Student List</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
