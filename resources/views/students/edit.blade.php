<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { margin: 0; background-color: #eef2f6; padding: 30px 15px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: linear-gradient(135deg, #4f46e5, #3730a3); color: white; text-align: center; padding: 30px 20px; }
        .header h2 { margin: 0 0 6px; font-size: 24px; }
        .header p { margin: 0; opacity: 0.85; font-size: 14px; }
        .body { padding: 30px; }
        .section-title { color: #4338ca; font-size: 15px; font-weight: 700; margin: 20px 0 12px; }
        .section-title:first-child { margin-top: 0; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 12px; color: #64748b; margin-bottom: 4px; }
        input, select, textarea { width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155; outline: none; }
        .btn-row { display: flex; gap: 10px; margin-top: 25px; }
        .btn { flex: 1; padding: 12px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; text-align: center; text-decoration: none; }
        .btn-update { background: #10b981; color: white; }
        .btn-cancel { background: #64748b; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>✏️ Edit Student Information</h2>
            <p>Update the student details below</p>
        </div>
        <div class="body">
            <form action="{{ route('students.update', $student->student_id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="section-title">👤 Personal Information</div>
                <div class="form-group">
                    <label>Student Name</label>
                    <input type="text" name="student_name" value="{{ old('student_name', $student->student_name) }}" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div class="section-title">🏛 Academic Information</div>
                <div class="form-group">
                    <label>Enrollment Date</label>
                    <input type="date" name="enrollment_date" value="{{ old('enrollment_date', $student->enrollment_date) }}" required>
                </div>
                <div class="form-group">
                    <label>Department</label>
                    <select name="department_id" required>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->dept_id }}" {{ $student->department_id == $dept->dept_id ? 'selected' : '' }}>
                                {{ $dept->dept_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="section-title">📝 Additional Information</div>
                <div class="form-group">
                    <textarea name="description" rows="3">{{ old('description', $student->description) }}</textarea>
                </div>

                <div class="btn-row">
                    <button type="submit" class="btn btn-update">Update Student</button>
                    <a href="{{ route('students.index') }}" class="btn btn-cancel">Cancel / Back</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
