<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->input('q', ''));
        $categoryId = $request->input('category');

        $notesQuery = Note::query()
            ->where('user_id', $user->id)
            ->with('category')
            ->orderByDesc('updated_at');

        if ($categoryId) {
            if ($categoryId === 'uncategorized') {
                $notesQuery->whereNull('category_id');
            } else {
                $notesQuery->where('category_id', $categoryId);
            }
        }

        if ($search !== '') {
            [$searchTerm, $token, $slug] = $this->extractSearchParts($search);

            $notesQuery->where(function ($query) use ($searchTerm, $token, $slug) {
                $query->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('content', 'like', '%' . $searchTerm . '%');

                if ($slug !== null) {
                    $query->orWhere('share_slug', 'like', '%' . $slug . '%');
                }

                if ($token !== null) {
                    $query->orWhere('share_token', 'like', '%' . $token . '%');
                }

                $query->orWhere('share_slug', 'like', '%' . $searchTerm . '%')
                    ->orWhere('share_token', 'like', '%' . $searchTerm . '%');
            });
        }

        $notes = $notesQuery->paginate(10)->withQueryString();

        $categories = Category::query()
            ->where('user_id', $user->id)
            ->withCount('notes')
            ->orderBy('name')
            ->get();

        $uncategorizedCount = Note::query()
            ->where('user_id', $user->id)
            ->whereNull('category_id')
            ->count();

        return view('dashboard', [
            'notes' => $notes,
            'categories' => $categories,
            'uncategorizedCount' => $uncategorizedCount,
            'search' => $search,
            'categoryId' => $categoryId,
        ]);
    }

    private function extractSearchParts(string $input): array
    {
        $searchTerm = $input;
        $token = null;
        $slug = null;

        if (preg_match('/share\\?token=([a-f0-9]{16,64})/i', $input, $matches)) {
            $token = $matches[1];
        }

        if (preg_match('/share\\?slug=([a-z0-9-]+)/i', $input, $matches)) {
            $slug = $matches[1];
        }

        if (preg_match('/\\/([a-z0-9-]{2,})$/i', $input, $matches)) {
            $slug = $slug ?? $matches[1];
        }

        return [$searchTerm, $token, $slug];
    }
}
