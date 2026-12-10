<?php
namespace App\Services;

use App\Enums\PoetryLayoutType;
use App\Models\Poetry;

class PoetryLayoutResolverService
{
    public function __construct(
        protected PoetryLayoutClassifierService $classifier
    ) {
    }

    /**
     * Resolve the final layout for a saved poem.
     *
     * Priority:
     * 1. Explicit poem layout
     * 2. Book default layout
     * 3. Genre
     * 4. Structural classification
     */
    public function resolve(Poetry $poetry): PoetryLayoutType
    {
        $poetry->loadMissing([
            'book',
            'stanzas.verses',
            'ungroupedVerses',
        ]);

        $stanzas = [];

        foreach ($poetry->stanzas as $stanza) {
            $lines = $this->extractLines($stanza->verses);

            if ($lines !== []) {
                $stanzas[] = $lines;
            }
        }

        // If no structured stanzas exist, preserve each
        // ungrouped verse as an individual couplet.
        if ($stanzas === []) {
            foreach ($poetry->ungroupedVerses as $verse) {
                $lines = $this->extractLines([$verse]);

                if ($lines !== []) {
                    $stanzas[] = $lines;
                }
            }
        }

        return $this->resolveValues(
            $poetry->layout_type,
            $poetry->book?->default_layout_type,
            $poetry->type,
            $stanzas
        );
    }

    /**
     * Resolve a layout from values.
     *
     * This method can also be used by the Filament preview
     * without requiring a saved Poetry model.
     */
    public function resolveValues(
        PoetryLayoutType|string|null $poemLayout,
        PoetryLayoutType|string|null $bookLayout,
        ?string $genre,
        array $stanzas = []
    ): PoetryLayoutType {
        // Priority 1: Explicit poem layout.
        $poemLayout = $this->toLayoutType($poemLayout);

        if ($poemLayout !== PoetryLayoutType::Auto) {
            return $poemLayout;
        }

        // Priority 2: Book default layout.
        $bookLayout = $this->toLayoutType($bookLayout);

        if ($bookLayout !== PoetryLayoutType::Auto) {
            return $bookLayout;
        }

        // Priority 3: Recognized poetry genre.
        $genreLayout = $this->layoutFromGenre($genre);

        if ($genreLayout !== null) {
            return $genreLayout;
        }

        // Priority 4: Existing structural classifier.
        $classification = $this->classifier->classify($stanzas);

        return match ($classification['form_type'] ?? 'unknown') {
            'fard' => PoetryLayoutType::FardSher,
            'ghazal' => PoetryLayoutType::Ghazal,
            'rubai' => PoetryLayoutType::Rubai,
            'mukhammas' => PoetryLayoutType::Mukhammas,
            'musaddas' => PoetryLayoutType::Musaddas,
            default => PoetryLayoutType::Nazm,
        };
    }

    /**
     * Convert a verse collection into its actual non-empty misra lines.
     */
    protected function extractLines(iterable $verses): array
    {
        $lines = [];

        foreach ($verses as $verse) {
            foreach (['misra_1', 'misra_2'] as $field) {
                $line = trim((string) ($verse->{$field} ?? ''));

                if ($line !== '') {
                    $lines[] = $line;
                }
            }
        }

        return $lines;
    }

    /**
     * Map known genre names to their layout types.
     */
    protected function layoutFromGenre(?string $genre): ?PoetryLayoutType
    {
        $genre = mb_strtolower(trim((string) $genre));

        return match ($genre) {
            'sher', 'fard', 'fard_sher' =>
                PoetryLayoutType::FardSher,

            'ghazal' =>
                PoetryLayoutType::Ghazal,

            'rubai', 'rubaii' =>
                PoetryLayoutType::Rubai,

            'qata', 'qita', 'qitah' =>
                PoetryLayoutType::Qita,

            'nazam', 'nazm' =>
                PoetryLayoutType::Nazm,

            'musaddas' =>
                PoetryLayoutType::Musaddas,

            'mukhammas' =>
                PoetryLayoutType::Mukhammas,

            'haiku' =>
                PoetryLayoutType::Haiku,

            'mahiya' =>
                PoetryLayoutType::Mahiya,

            'tappa', 'tappay' =>
                PoetryLayoutType::Tappay,

            default => null,
        };
    }

    /**
     * Safely convert a stored string or enum into a layout enum.
     */
    protected function toLayoutType(
        PoetryLayoutType|string|null $value
    ): PoetryLayoutType {
        if ($value instanceof PoetryLayoutType) {
            return $value;
        }

        return PoetryLayoutType::tryFrom(
            trim((string) $value)
        ) ?? PoetryLayoutType::Auto;
    }
}
