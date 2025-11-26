<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Enrollment</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; padding: 20px; }
        .container { background: #fff; padding: 30px; border-radius: 8px; max-width: 600px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc; }
        button { margin-top: 20px; background: #00B4DB; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        button:hover { background: #1E90FF; }
    </style>
</head>
<body>
    <div class="container">
        <h1>New Enrollment</h1>
        <form action="{{ route('enrollments.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="student_id">Student</label>
            <select name="student_id" id="student_id" required>
                <option value="">Select Student</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }}</option>
                @endforeach
            </select>

            <label for="course_id">Strand</label>
            <select name="course_id" id="course_id" required>
                <option value="">Select Strand</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>

            <label for="birth_certificate">Birth Certificate (PDF/JPG/PNG)</label>
            <input type="file" name="birth_certificate" id="birth_certificate" accept=".pdf,.jpg,.jpeg,.png">

            <label for="report_card">Report Card (PDF/JPG/PNG)</label>
            <input type="file" name="report_card" id="report_card" accept=".pdf,.jpg,.jpeg,.png">

            <input type="hidden" name="status" value="pending">

            <button type="submit">Submit Enrollment</button>
        </form>
    </div>
</body>
</html> 