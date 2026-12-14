@extends('layouts.app')

@section('title', 'All Contents')

@section('content')

    <div class="contents-page">

        {{-- Page Header --}}
        <div class="contents-header">

            <div>
                <h1>Content Management</h1>
                <p>Manage all your contents and translations.</p>
            </div>

            <a href="{{ route('contents.create') }}" class="btn btn-primary">
                + Add New Content
            </a>

        </div>


        {{-- Language Filters --}}
        <div class="filters-section">

            <div class="filters-title">
                Filter by Language
            </div>

            <div class="filter-buttons">

                @foreach ($languages as $language)
                    @if (!in_array(mb_strtolower($language->name), ['arabic', 'العربية']))
                        <a href="{{ route('contents.index', ['language_id' => $language->id]) }}"
                            class="filter-btn {{ request('language_id') == $language->id ? 'active' : '' }}">
                            {{ $language->name }}
                        </a>
                    @endif
                @endforeach

            </div>

        </div>


        {{-- Contents List --}}
        <div class="contents-list-header">

            <h3>Contents</h3>

            <span class="contents-count">
                {{ $contents->count() }} items found
            </span>

        </div>


        @if ($contents->count() > 0)

            <div class="contents-grid">

                @foreach ($contents as $content)
                    @php
                        $image = $content->translated_id === null ? $content->image : $content->originalContent?->image;
                    @endphp
                    <div class="content-card">

                        {{-- Image --}}
                        <div class="content-image-wrapper">

                            @if ($image)
                                <img src="{{ asset('storage/' . ltrim($image, '/')) }}" alt="{{ $content->name }}"
                                    class="content-image" loading="lazy"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                                <div class="image-placeholder" style="display:none;">
                                    Image not available
                                </div>
                            @else
                                <div class="image-placeholder">
                                    No Image
                                </div>
                            @endif

                        </div>


                        {{-- Card Body --}}
                        <div class="content-card-body">

                            <h3 class="content-card-title">
                                {{ $content->name }}
                            </h3>


                            {{-- Badges --}}
                            <div class="content-card-meta">

                                <span class="content-badge">
                                    {{ $content->language->name ?? 'Unknown' }}
                                </span>

                                @if ($content->translated_id === null)
                                    <span class="content-badge">
                                        Original
                                    </span>
                                @else
                                    <span class="content-badge translation">
                                        Translation
                                    </span>
                                @endif

                            </div>


                            {{-- Description --}}
                            <div class="content-description">

                                {{ \Illuminate\Support\Str::limit($content->description, 100) }}

                            </div>


                            {{-- Actions --}}
                            <div class="content-actions">

                                <a href="{{ route('contents.show', $content->id) }}" class="view-btn">
                                    View
                                </a>

                                <a href="{{ route('contents.edit', $content->id) }}" class="edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('contents.destroy', $content->id) }}" method="POST"
                                    style="flex: 1;"
                                    onsubmit="return confirm('Are you sure you want to delete this content?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn" style="width: 100%;">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>
        @else
            <div class="empty-state">

                <h3>No Contents Found</h3>

                <p>
                    There are no contents available for this language.
                </p>

                <a href="{{ route('contents.create') }}" class="btn btn-primary">
                    Add New Content
                </a>

            </div>

        @endif

    </div>

@endsection
