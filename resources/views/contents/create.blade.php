@extends('layouts.app')

@section('title', isset($originalContent) ? 'Add Translation' : 'Add Content')

@section('content')

<div class="header">

    <div>
        @if(isset($originalContent))
            <h1>Add Translation</h1>
            <p>Translate existing content into another language.</p>
        @else
            <h1>Add New Content</h1>
            <p>Create new content in Arabic.</p>
        @endif
    </div>

    <a href="{{ route('contents.index') }}" class="btn btn-secondary">
        Back
    </a>

</div>

<div class="card">

    @if(isset($originalContent))

        {{-- Translation Form --}}

        <h3>Original Arabic Content</h3>

        <div dir="rtl" style="background:#f8fafc; padding:20px; border-radius:8px; margin:15px 0 25px;">

            <h3>{{ $originalContent->name }}</h3>

            <p style="white-space:pre-wrap;">
                {{ $originalContent->description ?? 'لا يوجد وصف متاح.' }}
            </p>

        </div>

        <form action="{{ route('contents.translations.store', $originalContent->id) }}"
              method="GET">

            <div class="form-group">

                <label>Select Language</label>

                <select name="language_id" required>

                    <option value="">Choose Language</option>

                    @foreach($languages as $language)

                        <option value="{{ $language->id }}"
                            {{ old('language_id') == $language->id ? 'selected' : '' }}>
                            {{ $language->name }}
                        </option>

                    @endforeach

                </select>

                @error('language_id')
                    <small style="color:red;">{{ $message }}</small>
                @enderror

            </div>

            <hr style="margin:25px 0; border:1px solid #e2e8f0;">

            <h3 style="margin-bottom:20px;">Translation Information</h3>

            <div class="form-group">

                <label>Translated Name</label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter translated name"
                       required>

                @error('name')
                    <small style="color:red;">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-group">

                <label>Translated Description</label>

                <textarea name="description"
                          placeholder="Enter translated description">{{ old('description') }}</textarea>

                @error('description')
                    <small style="color:red;">{{ $message }}</small>
                @enderror

            </div>

            <button type="submit" class="btn btn-primary">
                Save Translation
            </button>

            <a href="{{ route('contents.show', $originalContent->id) }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    @else

        {{-- Original Content Form --}}

        <h3 style="margin-bottom:20px;">Arabic Information</h3>

        <form action="{{ route('contents.store') }}" method="GET">

            <div class="form-group">

                <label>Arabic Name</label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="أدخل الاسم بالعربية"
                       dir="rtl"
                       required>

                @error('name')
                    <small style="color:red;">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-group">

                <label>Arabic Description</label>

                <textarea name="description"
                          placeholder="أدخل الوصف بالعربية"
                          dir="rtl">{{ old('description') }}</textarea>

                @error('description')
                    <small style="color:red;">{{ $message }}</small>
                @enderror

            </div>

            <button type="submit" class="btn btn-primary">
                Save Content
            </button>

            <a href="{{ route('contents.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    @endif

</div>

@endsection