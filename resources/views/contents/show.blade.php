@extends('layouts.app')

@section('title', 'Content Details')

@section('content')

<div class="header">

    <div>
        <h1>Content Details</h1>
        <p>View the original content and its translations.</p>
    </div>

    <div class="actions">

        <a href="{{ route('contents.translations.create', $originalContent->id) }}"
           class="btn btn-primary">
            Add Translation
        </a>

        <a href="{{ route('contents.edit', $originalContent->id) }}"
           class="btn btn-success">
            Edit Original
        </a>

        <a href="{{ route('contents.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </div>

</div>

{{-- Original Arabic Content --}}
<div class="card">

    <h3>Original Content (Arabic)</h3>

    <div class="content-info"
         dir="rtl"
         style="background:#f8fafc; padding:25px; border-radius:10px; margin-top:20px;">

        <h2 style="margin-bottom:20px;">
            {{ $originalContent->name }}
        </h2>

        <h3>الوصف</h3>

        <p style="line-height:1.8; white-space:pre-wrap;">
            {{ $originalContent->description ?? 'لا يوجد وصف متاح.' }}
        </p>

    </div>

</div>

{{-- Translations --}}
<div class="card" style="margin-top:25px;">

    <h3>Translations</h3>

    <p style="color:#64748b; margin:10px 0 20px;">
        All translations belonging to this content.
    </p>

    @if($translations->isNotEmpty())

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Language</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @foreach($translations as $translation)

                    <tr>

                        <td>{{ $translation->id }}</td>

                        <td>
                            <span class="badge">
                                {{ $translation->language->name ?? 'Unknown' }}
                            </span>
                        </td>

                        <td>{{ $translation->name }}</td>

                        <td>

                            <a href="{{ route('contents.edit', $translation->id) }}"
                               class="btn btn-success">
                                Edit
                            </a>

                            <a href="{{ route('contents.destroy', $translation->id) }}"
                               class="btn btn-danger"
                               onclick="return confirm('Are you sure you want to delete this translation?')">
                                Delete
                            </a>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <p style="text-align:center; padding:25px; color:#64748b;">
            No translations available yet.
        </p>

    @endif

</div>

@endsection