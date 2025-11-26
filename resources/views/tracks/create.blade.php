@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-center">
        <div class="card shadow-sm mb-4 w-100" style="max-width: 600px;">
            <div class="card-body">
                <h2 class="mb-4 fw-bold">Create New Track</h2>
                <form action="{{ route('admin.tracks.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Track Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="strands" class="form-label">Strands</label>
                        <textarea id="strands" name="strands" class="form-control" rows="5">{!! old('strands') !!}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Create Track</button>
                    <a href="{{ route('admin.manage-tracks') }}" class="btn btn-secondary ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.tiny.cloud/1/mkce0t2ptbzww5yzig0hxcbu1b6x9y2ho6j09l4q71599tjg/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: '#strands',
    menubar: false,
    plugins: 'lists link',
    toolbar: 'undo redo | bold italic underline | bullist numlist | link',
    branding: false
  });
</script>
@endpush