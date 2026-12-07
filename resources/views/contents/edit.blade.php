@extends('layouts.app')

@section('title', 'Edit Content')

@section('content')

<div class="header">

    <div>
        <h1>Edit Content</h1>

        @if($content->translated_id == null)
            <p>Update original Arabic content.</p>
        @else
            <p>Update translated content.</p>
        @endif
    </div>

    <a href="{{ route('contents.show', $content->translated_id ?? $content->id) }}"
       class="btn btn-secondary">
        Back
    </a>

</div>

<div class="card">

    <form action="{{ route('contents.update', $content->id) }}"
          method="GET">

        @if($content->translated_id == null)

            {{-- Original Arabic Content --}}

            <h3 style="margin-bottom:20px;">Arabic Information</h3>

        @else

            {{-- Translation Content --}}

            <h3 style="margin-bottom:20px;">
                {{ $content->language->name ?? 'Translation' }} Information
            </h3>

        @endif

        <div class="form-group">

            <label>Name</label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $content->name) }}"
                   required>

            @error('name')
                <small style="color:red;">{{ $message }}</small>
            @enderror

        </div>

        <div class="form-group">

            <label>Description</label>

            <textarea name="description">{{ old('description', $content->description) }}</textarea>

            @error('description')
                <small style="color:red;">{{ $message }}</small>
            @enderror

        </div>

        <button type="submit" class="btn btn-success">
            Update Content
        </button>

        <a href="{{ route('contents.show', $content->translated_id ?? $content->id) }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection