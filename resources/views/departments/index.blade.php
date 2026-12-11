<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Departments</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { margin: 0; background-color: #eef2f6; padding: 30px 15px; }
        .container { max-width: 850px; margin: 0 auto; background: #fff; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: linear-gradient(135deg, #4f46e5, #3730a3); color: white; padding: 25px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; font-size: 22px; }
        .btn-back { background: white; color: #3730a3; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; }
        .body { padding: 25px 30px; }
        .add-form { display: flex; gap: 10px; background: #f8fafc; padding: 15px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
        .add-form input { padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .btn-add { background: #4f46e5; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 600; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #e2e8f0; text-align: center; font-size: 14px; }
        th { background: #f8fafc; color: #475569; }
        td input { width: 100%; padding: 6px 8px; border: 1px solid #cbd5e1; border-radius: 4px; }
        .btn-update { background: #10b981; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-delete { background: #ef4444; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🏛 Department Management</h2>
            <a href="{{ route('students.index') }}" class="btn-back">← Back to Students</a>
        </div>
        <div class="body">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('departments.store') }}" method="POST" class="add-form">
                @csrf
                <input type="text" name="dept_name" style="flex:2;" placeholder="Department Name" required>
                <input type="number" name="manager_id" style="flex:1;" placeholder="Manager ID">
                <input type="number" name="location_id" style="flex:1;" placeholder="Location ID">
                <button type="submit" class="btn-add">+ Add Department</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Department Name</th>
                        <th>Manager ID</th>
                        <th>Location ID</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($departments as $dept)
                    <tr>
                        <td>{{ $dept->dept_id }}</td>
                        <form action="{{ route('departments.update', $dept->dept_id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <td><input type="text" name="dept_name" value="{{ $dept->dept_name }}" required></td>
                            <td><input type="number" name="manager_id" value="{{ $dept->manager_id }}"></td>
                            <td><input type="number" name="location_id" value="{{ $dept->location_id }}"></td>
                            <td>
                                <button type="submit" class="btn-update">Update</button>
                        </form>
                                <form action="{{ route('departments.destroy', $dept->dept_id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this department?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
