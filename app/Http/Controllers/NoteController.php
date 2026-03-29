<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Note;
use App\Support\RichTextSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function show(Request $request, Note $note): View
    {
        $this->authorizeNote($request, $note);
        $note->load(['category', 'attachments']);

        return view('notes.show', [
            'note' => $note,
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
            'new_category' => ['nullable', 'string', 'max:80'],
        ]);

        $categoryId = $this->resolveCategoryId($request, $data);

        $note = Note::create([
            'user_id' => $request->user()->id,
            'category_id' => $categoryId,
            'title' => $data['title'] ?? '',
            'content' => RichTextSanitizer::clean($data['content'] ?? ''),
            'is_public' => false,
            'share_token' => $this->generateToken(),
        ]);

        return redirect()->route('notes.show', $note);
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        $this->authorizeNote($request, $note);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
            'new_category' => ['nullable', 'string', 'max:80'],
        ]);

        $categoryId = $this->resolveCategoryId($request, $data);

        $note->fill([
            'title' => $data['title'] ?? '',
            'content' => RichTextSanitizer::clean($data['content'] ?? ''),
            'category_id' => $categoryId,
        ]);

        $note->save();

        return redirect()->route('notes.show', $note)->with('status', 'Note saved.');
    }

    public function autosave(Request $request, Note $note): Response
    {
        $this->authorizeNote($request, $note);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
        ]);

        $note->fill([
            'title' => $data['title'] ?? '',
            'content' => RichTextSanitizer::clean($data['content'] ?? ''),
        ]);

        $note->save();

        return response()->noContent();
    }

    public function togglePublic(Request $request, Note $note): RedirectResponse
    {
        $this->authorizeNote($request, $note);

        $note->is_public = !$note->is_public;
        $note->save();

        return redirect()->route('notes.show', $note);
    }

    public function updateShareSlug(Request $request, Note $note): RedirectResponse
    {
        $this->authorizeNote($request, $note);

        $data = $request->validate([
            'share_slug' => ['nullable', 'string', 'max:120'],
        ]);

        $slug = $this->normalizeSlug($data['share_slug'] ?? '');

        if ($slug !== null) {
            $this->guardSlug($slug, $note->id);
        }

        $note->share_slug = $slug;
        $note->save();

        return redirect()->route('notes.show', $note)->with('status', 'Share slug updated.');
    }

    public function regenerateToken(Request $request, Note $note): RedirectResponse
    {
        $this->authorizeNote($request, $note);

        $note->share_token = $this->generateToken();
        $note->save();

        return redirect()->route('notes.show', $note)->with('status', 'Share token regenerated.');
    }

    public function destroy(Request $request, Note $note): RedirectResponse
    {
        $this->authorizeNote($request, $note);
        $note->delete();

        return redirect()->route('dashboard')->with('status', 'Note deleted.');
    }

    private function authorizeNote(Request $request, Note $note): void
    {
        if ($note->user_id !== $request->user()->id) {
            abort(404);
        }
    }

    private function resolveCategoryId(Request $request, array $data): ?int
    {
        $newCategory = trim((string) ($data['new_category'] ?? ''));
        if ($newCategory !== '') {
            $category = Category::firstOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'name' => $newCategory,
                ],
                [
                    'user_id' => $request->user()->id,
                    'name' => $newCategory,
                ]
            );

            return $category->id;
        }

        return $data['category_id'] ?? null;
    }

    private function generateToken(): string
    {
        return bin2hex(random_bytes(16));
    }

    private function normalizeSlug(string $input): ?string
    {
        $slug = Str::slug($input);
        if ($slug === '') {
            return null;
        }

        return $slug;
    }

    private function guardSlug(string $slug, int $noteId): void
    {
        $reserved = [
            'login', 'register', 'logout', 'dashboard', 'notes', 'categories', 'share', 'attachments',
        ];

        if (in_array($slug, $reserved, true)) {
            throw ValidationException::withMessages([
                'share_slug' => 'This slug is reserved.',
            ]);
        }

        $exists = Note::query()
            ->where('share_slug', $slug)
            ->where('id', '!=', $noteId)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'share_slug' => 'This slug is already taken.',
            ]);
        }
    }
}
