@extends('layouts.admin')

@section('title', 'Edit Subject')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4 text-center">Edit Subject</h1>
        <form action="{{ route('admin.subjects.update', $subject) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $subject->name) }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description">{{ old('description', $subject->description) }}</textarea>
            </div>
            <div class="mb-3">
                <label for="instructor_id" class="form-label">Instructor</label>
                <select class="form-control" id="instructor_id" name="instructor_id" required>
                    <option value="">Select Instructor</option>
                    @foreach($instructors as $instructor)
                        <option value="{{ $instructor->id }}" {{ $subject->instructor_id == $instructor->id ? 'selected' : '' }}>{{ $instructor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="strand_id" class="form-label">Strand</label>
                <select class="form-control" id="strand_id" name="strand_id" required>
                    <option value="">Select Strand</option>
                    @foreach($strands as $strand)
                        <option value="{{ $strand->id }}" {{ $subject->strand_id == $strand->id ? 'selected' : '' }}>{{ $strand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="quarter" class="form-label">Quarter</label>
                <select class="form-control" id="quarter" name="quarter" required>
                    <option value="1st Quarter" {{ old('quarter', $subject->quarter) == '1st Quarter' ? 'selected' : '' }}>1st Quarter</option>
                    <option value="2nd Quarter" {{ old('quarter', $subject->quarter) == '2nd Quarter' ? 'selected' : '' }}>2nd Quarter</option>
                    <option value="3rd Quarter" {{ old('quarter', $subject->quarter) == '3rd Quarter' ? 'selected' : '' }}>3rd Quarter</option>
                    <option value="4th Quarter" {{ old('quarter', $subject->quarter) == '4th Quarter' ? 'selected' : '' }}>4th Quarter</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update Subject</button>
            <a href="{{ route('admin.manage-subjects') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection

    @push('scripts')
    <script src="https://cdn.tiny.cloud/1/mkce0t2ptbzww5yzig0hxcbu1b6x9y2ho6j09l4q71599tjg/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
      tinymce.init({
        selector: '#description',
    height: 300,
        menubar: false,
    plugins: [
      'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
      'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
      'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount'
    ],
    toolbar: 'undo redo | blocks | ' +
      'bold italic forecolor | alignleft aligncenter ' +
      'alignright alignjustify | bullist numlist outdent indent | ' +
      'removeformat | help',
    content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }',
    branding: false,
    promotion: false,
    setup: function(editor) {
      editor.on('change', function() {
        editor.save();
      });
    }
      });
    </script>
    @endpush