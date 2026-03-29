<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShareController extends Controller
{
    public function show(Request $request): View
    {
        $token = $request->query('token');
        $slug = $request->query('slug');

        $note = null;
        if ($token) {
            $note = Note::query()->where('share_token', $token)->first();
        } elseif ($slug) {
            $note = Note::query()->where('share_slug', $slug)->first();
        }

        if (!$note || !$note->is_public) {
            abort(404);
        }

        $note->load(['attachments', 'category']);

        return view('share.show', [
            'note' => $note,
        ]);
    }

    public function slug(string $slug): View
    {
        $note = Note::query()->where('share_slug', $slug)->first();
        if (!$note || !$note->is_public) {
            abort(404);
        }

        $note->load(['attachments', 'category']);

        return view('share.show', [
            'note' => $note,
        ]);
    }

    public function downloadAttachment(Attachment $attachment): StreamedResponse
    {
        $note = $attachment->note;
        if (!$note || !$note->is_public) {
            abort(404);
        }

        return Storage::download($attachment->path, $attachment->original_name);
    }
}
