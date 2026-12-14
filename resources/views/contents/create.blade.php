@extends('layouts.app')

@section('title', isset($originalContent) ? 'Add Translation' : 'Create Content')

@section('content')

<div class="create-page">

    <div class="create-header">

        <div>

            @if(isset($originalContent))

                <h1>Add Translation</h1>
                <p>Create a new language translation.</p>

            @else

                <h1>Create Content</h1>
                <p>Add a new original content to your collection.</p>

            @endif

        </div>

        <a
            href="{{ isset($originalContent) ? route('contents.show', $originalContent->id) : route('contents.index') }}"
            class="back-link"
        >
            ← Back
        </a>

    </div>

    <div class="create-card">

        @if(isset($originalContent))

            <div class="original-info">

                <strong>Original Content</strong>

                <span>{{ $originalContent->name }}</span>

            </div>

            <form
                action="{{ route('contents.storeTranslation', $originalContent->id) }}"
                method="POST"
            >

                @csrf

                <div class="form-group">

                    <label for="language_id">
                        Select Language
                    </label>

                    <select
                        name="language_id"
                        id="language_id"
                        class="form-control"
                        required
                    >

                        <option value="">Choose a language</option>

                        @foreach($languages as $language)

                            <option
                                value="{{ $language->id }}"
                                {{ old('language_id') == $language->id ? 'selected' : '' }}
                            >
                                {{ $language->name }}
                            </option>

                        @endforeach

                    </select>

                    @error('language_id')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="name">
                        Translation Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter translated name"
                        required
                    >

                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="description">
                        Translation Description
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        placeholder="Enter translated description"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-actions">

                    <button type="submit" class="submit-btn">
                        Save Translation
                    </button>

                    <a
                        href="{{ route('contents.show', $originalContent->id) }}"
                        class="cancel-btn"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        @else

            <form
                action="{{ route('contents.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="form-group">

                    <label for="name">
                        Content Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name') }}"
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
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="image">
                        Content Image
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
                    </small>

                    <div class="image-preview" id="imagePreview">

                        <h3>Image Preview</h3>

                        <img
                            id="previewImage"
                            src=""
                            alt="Content Image Preview"
                        >

                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit" class="submit-btn">
                        Create Content
                    </button>

                    <a
                        href="{{ route('contents.index') }}"
                        class="cancel-btn"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        @endif

    </div>

</div>

@endsection