<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Language;
use App\Services\ContentService;
use App\Services\ContentImageService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ContentController extends Controller
{
    public function __construct(
        private ContentService $contentService,
        private ContentImageService $contentImageService
    ) {}

    public function index(Request $request)
    {
        $query = Content::with([
            'language',
            'originalContent',
        ]);

        if ($request->filled('language_id')) {
            $query->where('language_id', $request->language_id);
        } else {
            $query->whereNull('translated_id');
        }

        $contents = $query->latest()->get();

        $languages = Language::all();

        return view('contents.index', compact('contents', 'languages'));
    }

    public function create()
    {
        return view('contents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $arabicLanguage = Language::where('name', 'Arabic')->firstOrFail();

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $this->contentImageService
                ->uploadImage($request->file('image'));
        }

        Content::create([
            'name' => $validated['name'],
            'name_ar' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'description_ar' => $validated['description'] ?? null,
            'image' => $imagePath,
            'language_id' => $arabicLanguage->id,
            'translated_id' => null,
        ]);

        return redirect()
            ->route('contents.index')
            ->with('success', 'Content created successfully.');
    }

    public function show(Request $request, Content $content)
    {
        $originalContent = $this->contentService
            ->getOriginalContent($content);

        $originalContent->loadMissing([
            'language',
            'translations.language',
        ]);

        $displayContent = $this->contentService
            ->getContentByLanguage(
                $originalContent,
                $request->query('lang')
            );

        $displayContent->loadMissing([
            'language',
        ]);

        $data = $this->contentService
            ->getContentDetails($originalContent);

        $data['content'] = $displayContent;

        if ($request->query('type') === 'json') {

            $jsonContent = [
                'id' => $displayContent->id,
                'name' => $displayContent->name,
                'description' => $displayContent->description,
                'image' => $originalContent->image,
                'language' => [
                    'id' => $displayContent->language->id,
                    'name' => $displayContent->language->name,
                ],
            ];

            $jsonTranslations = $originalContent->translations
                ->map(function ($translation) {
                    return [
                        'id' => $translation->id,
                        'name' => $translation->name,
                        'description' => $translation->description,
                        'language' => [
                            'id' => $translation->language->id,
                            'name' => $translation->language->name,
                        ],
                    ];
                })
                ->values();

            return response()->json([
                'content' => $jsonContent,
                'translations' => $jsonTranslations,
            ]);
        }

        return view('contents.show', $data);
    }

    public function createTranslation(Content $content)
    {
        $originalContent = $this->contentService
            ->getOriginalContent($content);

        $languages = $this->contentService
            ->getAvailableTranslationLanguages($originalContent);

        return view('contents.create', compact(
            'originalContent',
            'languages'
        ));
    }

    public function storeTranslation(Request $request, Content $content)
    {
        $validated = $request->validate([
            'language_id' => 'required|integer|exists:languages,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if (!$this->contentService->createTranslation($content, $validated)) {
            return back()
                ->withInput()
                ->withErrors([
                    'language_id' => 'This language is already used or unavailable.',
                ]);
        }

        $originalContent = $this->contentService
            ->getOriginalContent($content);

        $data = $this->contentService
            ->getContentDetails($originalContent);

        $data['content'] = $originalContent;

        return view('contents.show', $data)
            ->with('success', 'Translation created successfully.');
    }

    public function edit(Content $content)
    {
        return view('contents.edit', compact('content'));
    }

    public function update(Request $request, Content $content)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];

        if ($content->translated_id === null) {
            $rules['image'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240';
        }

        $validated = $request->validate($rules);

        $data = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ];

        if ($content->translated_id === null) {
            $data['name_ar'] = $validated['name'];
            $data['description_ar'] = $validated['description'] ?? null;

            if ($request->hasFile('image')) {
                $data['image'] = $this->contentImageService
                    ->replaceImage(
                        $request->file('image'),
                        $content->image
                    );
            }
        }

        $content->update($data);

        $originalContent = $this->contentService
            ->getOriginalContent($content);

        $originalContent->loadMissing([
            'language',
            'translations.language',
        ]);

        $data = $this->contentService
            ->getContentDetails($originalContent);

        $data['content'] = $content;

        return view('contents.show', $data)
            ->with('success', 'Content updated successfully.');
    }

    public function destroy(Content $content)
    {
        if ($content->translated_id === null) {
            $content->translations()->delete();

            $this->contentImageService
                ->deleteImage($content->image);
        }

        $content->delete();

        return redirect()
            ->route('contents.index')
            ->with('success', 'Content deleted successfully.');
    }
}
