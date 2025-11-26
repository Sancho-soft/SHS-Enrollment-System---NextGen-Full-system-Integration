@extends('layouts.admin')

@section('title', 'Edit Strand')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">Edit Strand</h1>
    <form action="{{ route('admin.strands.update', $strand->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Strand Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $strand->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="track_id" class="form-label">Track</label>
            <select id="track_id" name="track_id" class="form-control" required>
                <option value="">Select Track</option>
                @foreach($tracks as $track)
                    <option value="{{ $track->id }}" {{ $strand->track_id == $track->id ? 'selected' : '' }}>
                        {{ $track->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $strand->description ?? '') }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update Strand</button>
        <a href="{{ route('admin.manage-strands') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@push('scripts')
<script src="https://cdn.tiny.cloud/1/mkce0t2ptbzww5yzig0hxcbu1b6x9y2ho6j09l4q71599tjg/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: '#description',
    menubar: false,
    plugins: 'lists link',
    toolbar: 'undo redo | bold italic underline | bullist numlist | link',
    branding: false
  });
</script>
@endpush
@endsection 