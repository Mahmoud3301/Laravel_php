@extends('layouts.app')

@section('title', 'Edit Content')

@section('content')

<div class="edit-page">

    <div class="edit-header">

        <div>
            <h1>Edit Content</h1>
            <p>Update your content information.</p>
        </div>

        <a href="{{ route('contents.show', $content->id) }}" class="back-link">
            ← Back to Details
        </a>

    </div>

    <div class="edit-card">

        <form
            action="{{ route('contents.update', $content->id) }}"
            method="POST"
            @if($content->translated_id === null)
                enctype="multipart/form-data"
            @endif
        >

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="name">
                    Content Name
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    value="{{ old('name', $content->name) }}"
                    placeholder="Enter content name"
                    required
                >

                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="description">
                    Content Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    class="form-control"
                    placeholder="Enter content description"
                >{{ old('description', $content->description) }}</textarea>

                @error('description')
                    <div class="error-message">{{ $message }}</div>
                @enderror

            </div>

            @if($content->translated_id === null)

                <div class="image-section">

                    <h3>Current Image</h3>

                    @if($content->image)

                        <img
                            src="{{ asset('storage/' . ltrim($content->image, '/')) }}"
                            alt="Current Content Image"
                            class="current-image"
                        >

                    @else

                        <div class="no-image">
                            No Image Available
                        </div>

                    @endif

                </div>

                <div class="form-group">

                    <label for="image">
                        Upload New Image
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    @error('image')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <small class="help-text">
                        Supported formats: JPG, JPEG, PNG, WEBP. Maximum size: 10MB.
                        Leave empty to keep the current image.
                    </small>

                    <div class="image-preview" id="imagePreview">

                        <h3>New Image Preview</h3>

                        <img
                            id="previewImage"
                            src=""
                            alt="New Image Preview"
                        >

                    </div>

                </div>

            @endif

            <div class="form-actions">

                <button type="submit" class="save-btn">
                    Save Changes
                </button>

                <a
                    href="{{ route('contents.show', $content->id) }}"
                    class="cancel-btn"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection