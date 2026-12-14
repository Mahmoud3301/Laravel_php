@extends('layouts.app')

@section('title', 'Content Details')

@section('content')

<div class="details-page">

    <div class="details-header">

        <div>
            <h1>Content Details</h1>
            <p>View content information and manage translations.</p>
        </div>

        <a href="{{ route('contents.index') }}" class="back-link">
            ← Back to Contents
        </a>

    </div>

    <div class="details-card">

        <div class="details-main">

            <div class="details-image-wrapper">

                @if($originalContent->image)

                    <img
                        src="{{ asset('storage/' . ltrim($originalContent->image, '/')) }}"
                        alt="{{ $originalContent->name }}"
                        class="details-image"
                    >

                @else

                    <span class="no-image">
                        No Image Available
                    </span>

                @endif

            </div>

            <div class="details-info">

                <h2>{{ $content->name }}</h2>

                <div class="details-badges">

                    <span class="badge">
                        {{ $content->language->name ?? 'Unknown Language' }}
                    </span>

                    <span class="badge">
                        Content ID: {{ $originalContent->id }}
                    </span>

                </div>

                <h3 class="description-title">
                    Description
                </h3>

                <p class="description-text">
                    {{ $content->description ?: 'No description available.' }}
                </p>

            </div>

        </div>

    </div>

    <div class="section-card">

        <h3 class="section-title">
            Available Languages
        </h3>

        <div class="language-list">

            <a
                href="{{ route('contents.show', $originalContent->id) }}"
                class="language-link {{ $content->id == $originalContent->id ? 'active' : '' }}"
            >
                Arabic
            </a>

            @foreach($translations as $translation)

                @php
                    $languageCode = match($translation->language->name) {
                        'English' => 'en',
                        'Italian' => 'it',
                        default => strtolower(substr($translation->language->name, 0, 2)),
                    };
                @endphp

                <a
                    href="{{ route('contents.show', [
                        'content' => $originalContent->id,
                        'lang' => $languageCode
                    ]) }}"
                    class="language-link {{ $content->id == $translation->id ? 'active' : '' }}"
                >
                    {{ $translation->language->name }}
                </a>

            @endforeach

        </div>

    </div>

    <div class="section-card">

        <h3 class="section-title">
            Translations ({{ $translations->count() }})
        </h3>

        @if($translations->count() > 0)

            <div class="translations-grid">

                @foreach($translations as $translation)

                    <div class="translation-card">

                        <h4>
                            {{ $translation->language->name ?? 'Unknown Language' }}
                        </h4>

                        <p>
                            {{ $translation->name }}
                        </p>

                        <div class="translation-actions">

                            <a
                                href="{{ route('contents.show', [
                                    'content' => $originalContent->id,
                                    'lang' => match($translation->language->name) {
                                        'English' => 'en',
                                        'Italian' => 'it',
                                        default => strtolower(substr($translation->language->name, 0, 2)),
                                    }
                                ]) }}"
                                class="view-translation"
                            >
                                View
                            </a>

                            <a
                                href="{{ route('contents.edit', $translation->id) }}"
                                class="edit-translation"
                            >
                                Edit
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <p class="empty-translations">
                No translations available yet.
            </p>

        @endif

    </div>

    <div class="section-card">

        <h3 class="section-title">
            Manage Content
        </h3>

        <div class="main-actions">

            <a
                href="{{ route('contents.edit', $originalContent->id) }}"
                class="edit-original"
            >
                Edit Original Content
            </a>

            <a
                href="{{ route('contents.createTranslation', $originalContent->id) }}"
                class="add-translation"
            >
                + Add Translation
            </a>

            <form
                action="{{ route('contents.destroy', $originalContent->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this content and all its translations?')"
            >

                @csrf
                @method('DELETE')

                <button type="submit" class="delete-content">
                    Delete Content
                </button>

            </form>

        </div>

    </div>

</div>

@endsection