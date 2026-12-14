<?php

namespace App\Services;

use App\Models\Content;
use App\Models\Language;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class ContentService
{
    public function getOriginalContent(Content $content): Content
    {
        if ($content->translated_id === null) {
            return $content;
        }

        return Content::findOrFail($content->translated_id);
    }

    public function getContentDetails(Content $content): array
    {
        $originalContent = $this->getOriginalContent($content);

        $translations = $originalContent
            ->translations()
            ->with('language')
            ->get();

        return [
            'content' => $content,
            'originalContent' => $originalContent,
            'translations' => $translations,
        ];
    }

    public function getAvailableTranslationLanguages(Content $content): Collection
    {
        $originalContent = $this->getOriginalContent($content);

        $availableLanguages = Language::whereIn('name', ['English', 'Italian'])
            ->get();

        foreach ($availableLanguages as $key => $language) {
            if (
                $originalContent->translations()
                ->where('language_id', $language->id)
                ->exists()
            ) {
                unset($availableLanguages[$key]);
            }
        }

        return $availableLanguages->values();
    }

    public function isLanguageAvailable(
        Content $content,
        int $languageId
    ): bool {
        return $this->getAvailableTranslationLanguages($content)
            ->contains('id', $languageId);
    }

    public function createTranslation(
        Content $content,
        array $data
    ): bool {
        $originalContent = $this->getOriginalContent($content);

        $languageId = (int) $data['language_id'];

        if (!$this->isLanguageAvailable($originalContent, $languageId)) {
            return false;
        }

        $language = Language::findOrFail($languageId);

        $newTranslation = new Content();

        $newTranslation->name = $data['name'];
        $newTranslation->name_ar = $originalContent->name;

        $newTranslation->description = $data['description'] ?? null;
        $newTranslation->description_ar = $originalContent->description;

        $newTranslation->language_id = $language->id;
        $newTranslation->translated_id = $originalContent->id;

        $newTranslation->save();

        return true;
    }

    public function getContentByLanguage(
        Content $content,
        ?string $lang
    ): Content {
        $originalContent = $this->getOriginalContent($content);

        $languages = [
            'ar' => 'Arabic',
            'en' => 'English',
            'it' => 'Italian',
        ];

        if (!$lang || $lang === 'ar') {
            return $originalContent;
        }

        if (!isset($languages[$lang])) {
            return $originalContent;
        }

        $language = Language::where('name', $languages[$lang])->first();

        if (!$language) {
            return $originalContent;
        }

        $translation = $originalContent
            ->translations()
            ->where('language_id', $language->id)
            ->first();

        return $translation ?? $originalContent;
    }
}
