<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Language;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function index(Request $request)
        {
    $contents = Content::with('language');

    if ($request->language_id) {
        $contents->where('language_id', $request->language_id);
    }

    $contents = $contents->get();

    $languages = Language::all();

    return view('contents.index', [
        'contents' => $contents,
        'languages' => $languages
    ]);
        }

    public function create()
    {
        return view('contents.create');
    }

    public function store(Request $request)
        {
    $data = $request->validate([
        'name' => 'required|string',
        'description' => 'nullable|string',
    ]);

    $arabicId = Language::where('name', 'Arabic')->value('id');

    Content::create([
        'name' => $data['name'],
        'name_ar' => $data['name'],
        'description' => $data['description'],
        'description_ar' => $data['description'],
        'language_id' => $arabicId,
        'translated_id' => null,
    ]);

    $contents = Content::with('language')->get();

    $languages = Language::all();

    return view('contents.index', [
        'contents' => $contents,
        'languages' => $languages
    ]);
}

public function show(Content $content)
{
    if ($content->translated_id == null) {
        $originalContent = $content;
    } else {
        $originalContent = Content::find($content->translated_id);
    }

    $translations = Content::where('translated_id', $originalContent->id)->get();

    foreach ($translations as $translation) {
        $translation->language = Language::find($translation->language_id);
    }

    return view('contents.show', [
        'content' => $content,
        'originalContent' => $originalContent,
        'translations' => $translations
    ]);
}

   public function createTranslation(Content $content)
{
    if ($content->translated_id == null) {
        $originalContent = $content;
    } else {
        $originalContent = Content::find($content->translated_id);
    }

    $allLanguages = Language::all();

    $translations = Content::where('translated_id', $originalContent->id)->get();

    $usedLanguages = [];

    foreach ($translations as $translation) {
        $usedLanguages[] = $translation->language_id;
    }

    $languages = [];

    foreach ($allLanguages as $language) {
        if (
            ($language->name == 'English' || $language->name == 'Italian')
            && !in_array($language->id, $usedLanguages)
        ) {
            $languages[] = $language;
        }
    }

    return view('contents.create', [
        'originalContent' => $originalContent,
        'languages' => $languages
    ]);
}

   public function storeTranslation(Request $request, Content $content)
{
    $data = $request->validate([
    'language_id' => 'required',
    'name' => 'required|string',
    'description' => 'nullable|string',
    ]);

    if ($content->translated_id == null) {
        $originalContent = $content;
    } else {
        $originalContent = Content::find($content->translated_id);
    }

    $language = Language::find($data['language_id']);

    if ($language->name != 'English' && $language->name != 'Italian') {
        return back();
    }

    $newTranslation = new Content();

    $newTranslation->name = $data['name'];
    $newTranslation->name_ar = $originalContent->name;

    $newTranslation->description = $data['description'];
    $newTranslation->description_ar = $originalContent->description;

    $newTranslation->language_id = $data['language_id'];
    $newTranslation->translated_id = $originalContent->id;

    $newTranslation->save();

$translations = Content::where('translated_id', $originalContent->id)->get();

foreach ($translations as $translation) {
    $translation->language = Language::find($translation->language_id);
}

return view('contents.show', [
    'content' => $originalContent,
    'originalContent' => $originalContent,
    'translations' => $translations
]);
}

public function edit(Content $content)
{
    return view('contents.edit', [
        'content' => $content
    ]);
}

   public function update(Request $request, Content $content)
{
    $data = $request->validate([
        'name' => 'required|string',
        'description' => 'nullable|string',
    ]);

    $content->name = $data['name'];
    $content->description = $data['description'];

    if ($content->translated_id == null) {
        $content->name_ar = $data['name'];
        $content->description_ar = $data['description'];
    }

    $content->save();

    if ($content->translated_id == null) {
        $originalId = $content->id;
    } else {
        $originalId = $content->translated_id;
    }

    $originalContent = Content::find($originalId);

    $translations = Content::where('translated_id', $originalId)->get();

    foreach ($translations as $translation) {
        $translation->language = Language::find($translation->language_id);
    }

    return view('contents.show', [
        'content' => $content,
        'originalContent' => $originalContent,
        'translations' => $translations
    ]);
}

public function destroy(Content $content)
{
    // If content is original, delete all its translations
    if ($content->translated_id == null) {
        $translations = Content::where('translated_id', $content->id)->get();

        foreach ($translations as $translation) {
            $translation->delete();
        }
    }

    // Delete the selected content
    $content->delete();

    // Get all remaining contents
    $contents = Content::all();

    // Get all languages
    $languages = Language::all();

    return view('contents.index', [
        'contents' => $contents,
        'languages' => $languages
    ]);
}
}
