<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Directory</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { margin: 0; background-color: #eef2f6; padding: 30px 15px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: linear-gradient(135deg, #4f46e5, #3730a3); color: white; padding: 25px 30px 35px; text-align: center; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .btn-top { padding: 7px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; }
        .btn-dept { background: rgba(255,255,255,0.2); color: white; }
        .btn-dept:hover { background: rgba(255,255,255,0.3); }
        .btn-logout { background: #ef4444; color: white; }
        .header h2 { margin: 0 0 6px; font-size: 26px; }
        .header p { margin: 0 0 20px; opacity: 0.85; font-size: 14px; }
        .stats { display: flex; justify-content: center; gap: 20px; }
        .stat-card { background: rgba(255,255,255,0.15); padding: 15px 30px; border-radius: 12px; min-width: 150px; }
        .stat-card h3 { margin: 0; font-size: 26px; }
        .stat-card span { font-size: 13px; opacity: 0.9; }
        .body { padding: 25px 30px; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
        .search-box { margin-bottom: 12px; }
        .search-box input { width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; }
        .filter-row { display: flex; gap: 10px; margin-bottom: 22px; flex-wrap: wrap; }
        .filter-row select { flex: 1; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #fff; }
        .btn-filter { padding: 10px 22px; background: #4f46e5; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #f8fafc; color: #475569; font-size: 13px; text-align: left; padding: 12px; border-bottom: 2px solid #e2e8f0; }
        td { padding: 14px 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; color: #1e293b; vertical-align: middle; }
        .sub-text { display: block; font-size: 12px; color: #64748b; margin-top: 3px; }
        .badge { background: #e0e7ff; color: #3730a3; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; }
        .btn-edit { background: #10b981; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; }
        .btn-delete { background: #ef4444; color: white; padding: 6px 12px; border-radius: 6px; border: none; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-back { display: block; width: 100%; text-align: center; background: #3730a3; color: white; padding: 14px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 15px; }
        .btn-back:hover { background: #312e81; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="top-bar">
                <a href="{{ route('departments.index') }}" class="btn-top btn-dept">🏛 Manage Departments</a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-top btn-logout">Logout</button>
                </form>
            </div>
            <h2>🎓 Student Directory</h2>
            <p>Browse and manage all registered students</p>
            <div class="stats">
                <div class="stat-card">
                    <h3>{{ $totalStudents }}</h3>
                    <span>Total Students</span>
                </div>
                <div class="stat-card">
                    <h3>{{ $totalDepartments }}</h3>
                    <span>Departments</span>
                </div>
            </div>
        </div>

        <div class="body">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ route('students.index') }}">
                <div class="search-box">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Search students by name, email, or department...">
                </div>
                <div class="filter-row">
                    <select name="department_id" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->dept_id }}" {{ request('department_id') == $dept->dept_id ? 'selected' : '' }}>
                                {{ $dept->dept_name }}
                            </option>
                        @endforeach
                    </select>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                    </select>
                    <select name="gender" onchange="this.form.submit()">
                        <option value="">All Genders</option>
                        <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                    <button type="submit" class="btn-filter">Filter</button>
                </div>
            </form>

            <table>
                <thead>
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
                            <strong>{{ $student->student_name }}</strong>
                            <span class="sub-text">{{ $student->gender }}</span>
                        </td>
                        <td>
                            ✉️ {{ $student->email }}
                            <span class="sub-text">📝 {{ $student->description ?? 'N/A' }}</span>
                        </td>
                        <td>
                            📅 {{ \Carbon\Carbon::parse($student->enrollment_date)->format('M d, Y') }}
                            <span class="sub-text">🕒 {{ number_format(\Carbon\Carbon::parse($student->enrollment_date)->floatDiffInYears(now()), 2) }} years</span>
                        </td>
                        <td>
                            <span class="badge">{{ $student->department->dept_name ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <a href="{{ route('students.edit', $student->student_id) }}" class="btn-edit">Edit</a>
                            <form action="{{ route('students.destroy', $student->student_id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this student?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <a href="{{ route('students.create') }}" class="btn-back">+ Back to Student Form</a>
        </div>
    </div>
</body>
</html>
