@extends('layouts.admin')

@section('title', '')

@section('content')
    <div class="card shadow-sm mb-4 mt-3" style="max-width: 600px; margin: 0 auto;">
        <div class="card-body">
            <form action="{{ route('admin.tracks.update', $track->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Track Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $track->name) }}" required>
                </div>
                <div class="mb-3">
                    <label for="strands" class="form-label">Strands</label>
                    <textarea id="strands" name="strands" class="form-control" rows="5">{!! old('strands', $track->strands) !!}</textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.manage-tracks') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success">Update Track</button>
                </div>
            </form>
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