@extends('layouts.admin')

@section('title', 'Edit Requirement')

@section('content')
    <div class="container py-5">
        <h1 class="mb-4 text-center">Edit Requirement</h1>
        <form action="{{ route('admin.requirements.update', $requirement) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $requirement->name) }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description">{{ old('description', $requirement->description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-success">Update Requirement</button>
            <a href="{{ route('admin.manage-requirements') }}" class="btn btn-secondary">Cancel</a>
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