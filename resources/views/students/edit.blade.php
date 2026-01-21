<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-warning">
            Edit Student
        </div>

        <div class="card-body">
            <form action="{{ route('students.update', $student->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name"
                           value="{{ $student->name }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           value="{{ $student->email }}"
                           class="form-control" required>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    Back
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
