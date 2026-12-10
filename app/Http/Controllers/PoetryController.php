<?php
namespace App\Http\Controllers;

use App\Models\Poet;
use App\Models\PoetBook;
use App\Models\Poetry;
use Illuminate\Http\Request;

class PoetryController extends Controller
{
    private const DEFAULT_POET_ID = 1143;
    private const DEFAULT_BOOK_ID = 131;

    public function index(Request $request)
    {
        $poets = Poet::query()
            ->where('is_published', true)
            ->orderBy('name_urdu')
            ->get();

        $books = PoetBook::query()
            ->where('is_published', true)
            ->orderBy('title_urdu')
            ->get();

        // Preselect Iqbal and Bang-e-Dara only on the initial homepage visit.
        $isInitialVisit = !$request->hasAny(['poet_id', 'book_id', 'q', 'type', 'poet_q', 'search_mode']);

        $poetId = $request->query('poet_id');
        $bookId = $request->query('book_id');

        if ($isInitialVisit) {
            $poetId = self::DEFAULT_POET_ID;
            $bookId = self::DEFAULT_BOOK_ID;
        }

        $selectedBook = is_numeric($bookId)
            ? $books->firstWhere('id', (int) $bookId)
            : null;

        $selectedPoet = is_numeric($poetId)
            ? $poets->firstWhere('id', (int) $poetId)
            : null;

        // If a book is selected without a poet, use that book's poet.
        if (!$selectedPoet && $selectedBook) {
            $selectedPoet = $poets->firstWhere('id', $selectedBook->poet_id);
        }

        // Do not allow a book belonging to another poet to remain selected.
        if (
            $selectedBook &&
            $selectedPoet &&
            (int) $selectedBook->poet_id !== (int) $selectedPoet->id
        ) {
            $selectedBook = null;
        }

        $booksForSelectedPoet = $selectedPoet
            ? $books->where('poet_id', $selectedPoet->id)->values()
            : collect();

        $search = trim((string) $request->query('q', ''));
        $poetSearchTerm = trim((string) $request->query('poet_q', ''));

        // A general search also discovers poets by full or partial name.
        // The dedicated poet_q field lets visitors search the poet directory directly.
        if ($poetSearchTerm === '' && $search !== '') {
            $poetSearchTerm = $search;
        }

        $poetSearchResults = $poetSearchTerm !== ''
            ? Poet::query()
                ->where('is_published', true)
                ->where(function ($query) use ($poetSearchTerm) {
                    $query->where('name_urdu', 'like', "%{$poetSearchTerm}%")
                        ->orWhere('name_english', 'like', "%{$poetSearchTerm}%")
                        ->orWhere('takhallus', 'like', "%{$poetSearchTerm}%");
                })
                ->with(['books' => function ($bookQuery) {
                    $bookQuery->where('is_published', true)
                        ->withCount(['poetries' => function ($poetryQuery) {
                            $poetryQuery->where('is_published', true)
                                ->where('status', 'published');
                        }])
                        ->orderBy('title_urdu');
                }])
                ->withCount(['poetries' => function ($poetryQuery) {
                    $poetryQuery->where('is_published', true)
                        ->where('status', 'published');
                }])
                ->orderBy('name_urdu')
                ->paginate(8, ['*'], 'poets_page')
                ->withQueryString()
            : null;

        $availableTypes = Poetry::query()
            ->where('is_published', true)
            ->where('status', 'published')
            ->whereNotNull('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        $requestedType = (string) $request->query('type', '');

        $selectedType = $availableTypes->contains($requestedType)
            ? $requestedType
            : '';

        $poetries = null;

        if ($selectedPoet || $search !== '' || $selectedType !== '') {
            $poetryQuery = Poetry::query()
                ->where('is_published', true)
                ->where('status', 'published')
                ->with([
                    'poet',
                    'book',
                    'verses' => function ($verseQuery) {
                        $verseQuery->orderBy('sort_order');
                    },
                ]);

            if ($selectedBook) {
                $poetryQuery->where('poet_book_id', $selectedBook->id);
            } elseif ($selectedPoet) {
                $poetryQuery->where('poet_id', $selectedPoet->id);
            }

            if ($search !== '') {
                $poetryQuery->where(function ($query) use ($search) {
                    $query->where('title_urdu', 'like', "%{$search}%")
                        ->orWhere('title_english', 'like', "%{$search}%")
                        ->orWhere('poem_sub_title', 'like', "%{$search}%")
                        ->orWhereHas('verses', function ($verseQuery) use ($search) {
                            $verseQuery->where('misra_1', 'like', "%{$search}%")
                                ->orWhere('misra_2', 'like', "%{$search}%");
                        })
                        ->orWhereHas('book', function ($bookQuery) use ($search) {
                            $bookQuery->where('title_urdu', 'like', "%{$search}%")
                                ->orWhere('title_english', 'like', "%{$search}%");
                        });
                });
            }

            if ($selectedType !== '') {
                $poetryQuery->where('type', $selectedType);
            }

            $poetries = $poetryQuery
                ->orderBy('id')
                ->paginate(10)
                ->withQueryString();
        }

        $topPoets = Poet::query()
            ->where('is_published', true)
            ->whereHas('poetries', function ($query) {
                $query->where('is_published', true)
                    ->where('status', 'published');
            })
            ->withCount(['poetries' => function ($query) {
                $query->where('is_published', true)
                    ->where('status', 'published');
            }])
            ->orderByDesc('poetries_count')
            ->orderBy('name_urdu')
            ->limit(5)
            ->get();

        $poetCount = $poets->count();
        $bookCount = $books->count();

        $poemCount = Poetry::query()
            ->where('is_published', true)
            ->where('status', 'published')
            ->count();

        // Ten featured/classic poets, controlled by the database flag.
        $featuredPoets = $poets
            ->where('is_featured', true)
            ->take(10)
            ->values();

        // Five recently added poets, excluding the featured group.
        $newPoets = Poet::query()
            ->where('is_published', true)
            ->whereNotIn('id', $featuredPoets->pluck('id'))
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Full alphabetical directory.
        $alphabeticalPoets = $poets;

        $latestPoetries = Poetry::query()
            ->where('is_published', true)
            ->where('status', 'published')
            ->with(['poet', 'book', 'verses'])
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        // Database-driven homepage discovery: leading poets, active books and fresh poems.
        $discoveryPoets = Poet::query()
            ->where('is_published', true)
            ->whereHas('poetries', function ($query) {
                $query->where('is_published', true)->where('status', 'published');
            })
            ->withCount(['poetries' => function ($query) {
                $query->where('is_published', true)->where('status', 'published');
            }])
            ->orderByDesc('poetries_count')
            ->orderBy('name_urdu')
            ->limit(8)
            ->get();

        $discoveryBooks = PoetBook::query()
            ->where('is_published', true)
            ->whereHas('poetries', function ($query) {
                $query->where('is_published', true)->where('status', 'published');
            })
            ->with('poet')
            ->withCount(['poetries' => function ($query) {
                $query->where('is_published', true)->where('status', 'published');
            }])
            ->orderByDesc('poetries_count')
            ->orderBy('title_urdu')
            ->limit(8)
            ->get();

        $discoveryPoetries = Poetry::query()
            ->where('is_published', true)
            ->where('status', 'published')
            ->with([
                'poet',
                'book',
                'verses' => function ($query) {
                    $query->orderBy('sort_order')->limit(2);
                },
            ])
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        // Keep Iqbal prominent in the list without silently selecting him.
        // Every other published poet follows Urdu alphabetical order.
        $sidebarPoets = Poet::query()
            ->where('is_published', true)
            ->orderByRaw("CASE WHEN slug = ? THEN 0 ELSE 1 END", ['allama-iqbal'])
            ->orderBy('name_urdu')
            ->get(['id', 'name_urdu', 'name_english']);

        $sidebarBooks = $books;
        $sidebarTypes = $availableTypes;
        $sidebarSelectedPoetId = $request->filled('poet_id')
            ? $selectedPoet?->id
            : ($request->filled('book_id') ? $selectedPoet?->id : null);
        $sidebarSelectedBookId = $request->filled('book_id') ? $selectedBook?->id : null;

        // A rotating homepage reading selection from Allama Iqbal's published work.
        $featuredIqbalPoetries = Poetry::query()
            ->where('is_published', true)
            ->where('status', 'published')
            ->whereHas('poet', function ($query) {
                $query->where('slug', 'allama-iqbal')
                    ->where('is_published', true);
            })
            ->with([
                'poet',
                'book',
                'verses' => function ($query) {
                    $query->orderBy('sort_order')->limit(4);
                },
            ])
            ->orderBy('id')
            ->limit(5)
            ->get();

        return view('poetry.home', compact(
            'poets',
            'books',
            'selectedPoet',
            'selectedBook',
            'booksForSelectedPoet',
            'search',
            'poetSearchTerm',
            'poetSearchResults',
            'availableTypes',
            'selectedType',
            'poetries',
            'poetCount',
            'bookCount',
            'poemCount',
            'topPoets',
            'featuredPoets',
            'newPoets',
            'alphabeticalPoets',
            'latestPoetries',
            'featuredIqbalPoetries',
            'discoveryPoets',
            'discoveryBooks',
            'discoveryPoetries',
            'sidebarPoets',
            'sidebarBooks',
            'sidebarTypes',
            'sidebarSelectedPoetId',
            'sidebarSelectedBookId'
        ));
    }

    public function showPoet(string $slug)
    {
        $poet = Poet::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $books = $poet->books()
            ->where('is_published', true)
            ->withCount(['poetries' => function ($query) {
                $query->where('is_published', true)
                    ->where('status', 'published');
            }])
            ->orderBy('title_urdu')
            ->get();

        $poetries = $poet->poetries()
            ->where('is_published', true)
            ->where('status', 'published')
            ->with('book')
            ->orderBy('id')
            ->paginate(12);

        $sidebarData = $this->sidebarSearchData($poet->id);

        return view('poetry.poet', array_merge(
            compact('poet', 'books', 'poetries'),
            $sidebarData
        ));
    }

    public function showBook(string $slug)
    {
        $book = PoetBook::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->with('poet')
            ->firstOrFail();

        $poetries = $book->poetries()
            ->where('is_published', true)
            ->where('status', 'published')
            ->with('poet')
            ->orderBy('id')
            ->paginate(12);

        $sidebarData = $this->sidebarSearchData($book->poet_id, $book->id);

        return view('poetry.book', array_merge(
            compact('book', 'poetries'),
            $sidebarData
        ));
    }


    /**
     * Shared search data used by the persistent sidebar on every public page.
     */
    private function sidebarSearchData(?int $selectedPoetId = null, ?int $selectedBookId = null): array
    {
        $sidebarPoets = Poet::query()
            ->where('is_published', true)
            ->orderByRaw("CASE WHEN slug = ? THEN 0 ELSE 1 END", ['allama-iqbal'])
            ->orderBy('name_urdu')
            ->get(['id', 'name_urdu', 'name_english']);

        $sidebarBooks = PoetBook::query()
            ->where('is_published', true)
            ->orderBy('title_urdu')
            ->get(['id', 'poet_id', 'title_urdu', 'title_english']);

        $sidebarTypes = Poetry::query()
            ->where('is_published', true)
            ->where('status', 'published')
            ->whereNotNull('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return [
            'sidebarPoets' => $sidebarPoets,
            'sidebarBooks' => $sidebarBooks,
            'sidebarTypes' => $sidebarTypes,
            'sidebarSelectedPoetId' => $selectedPoetId ?? request()->query('poet_id'),
            'sidebarSelectedBookId' => $selectedBookId ?? request()->query('book_id'),
        ];
    }

    public function showPoem(Request $request, string $slug)
    {
        $poem = Poetry::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->where('status', 'published')
            ->with([
                'poet',
                'book',
                'verses' => function ($query) {
                    $query->orderBy('sort_order');
                },
            ])
            ->firstOrFail();

        $search = trim((string) $request->query('q', ''));

        $sidebarData = $this->sidebarSearchData($poem->poet_id, $poem->poet_book_id);

        return view('poetry.poem', array_merge(
            compact('poem', 'search'),
            $sidebarData
        ));
    }
}