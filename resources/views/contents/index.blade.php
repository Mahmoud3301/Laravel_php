@extends('layouts.app')

@section('title', 'All Contents')

@section('content')

<style>

    .content-row {
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .content-row:hover {
        background: #eff6ff;
    }

    .content-row td {
        padding: 18px 15px;
    }

    .actions {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .filter-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

</style>

<div class="header">

    <div>
        <h1>Content Management</h1>
        <p>Manage all your contents and translations.</p>
    </div>

    <a href="{{ route('contents.create') }}" class="btn btn-primary">
        + Add New Content
    </a>

</div>

<div class="card">

    <div class="header">

        <h3>Contents List</h3>

        <div class="filter-buttons">

            {{-- All Languages --}}

            <a href="{{ route('contents.index') }}"
               class="btn {{ request('language_id') ? 'btn-secondary' : 'btn-primary' }}">
                All
            </a>

            {{-- Filter by Language --}}

            @foreach($languages as $language)

                <a href="{{ route('contents.index', ['language_id' => $language->id]) }}"
                   class="btn {{ request('language_id') == $language->id ? 'btn-primary' : 'btn-secondary' }}">

                    {{ $language->name }}

                </a>

            @endforeach

        </div>

    </div>

    <table>

        <thead>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Language</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>

        </thead>

        <tbody>

            @forelse($contents as $content)

                <tr class="content-row"
                    onclick="window.location='{{ route('contents.show', $content->id) }}'">

                    <td>{{ $content->id }}</td>

                    <td>{{ $content->name }}</td>

                    <td>
                        <span class="badge">
                            {{ $content->language->name ?? 'Unknown' }}
                        </span>
                    </td>

                    <td>

                        @if($content->translated_id == null)

                            <span class="badge">Original</span>

                        @else

                            <span class="badge">Translation</span>

                        @endif

                    </td>

                    <td onclick="event.stopPropagation()">

                        <div class="actions">

                            <a href="{{ route('contents.edit', $content->id) }}"
                               class="btn btn-success">
                                Edit
                            </a>

                            <a href="{{ route('contents.destroy', $content->id) }}"
                               class="btn btn-danger"
                               onclick="return confirm('Are you sure you want to delete this content?')">
                                Delete
                            </a>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" style="text-align:center">
                        No contents found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection