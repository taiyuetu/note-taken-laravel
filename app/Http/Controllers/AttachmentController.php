<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function store(Request $request, Note $note): RedirectResponse
    {
        $this->authorizeNote($request, $note);

        $data = $request->validate([
            'attachment' => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,md,csv,json,zip,rar,7z,gz,png,jpg,jpeg,gif,webp,mp3,mp4,mov',
            ],
        ]);

        $file = $data['attachment'];
        $path = $file->store('attachments');

        Attachment::create([
            'note_id' => $note->id,
            'user_id' => $request->user()->id,
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return redirect()->route('notes.show', $note);
    }

    public function download(Request $request, Attachment $attachment): StreamedResponse
    {
        $this->authorizeAttachment($request, $attachment);

        return Storage::download($attachment->path, $attachment->original_name);
    }

    public function destroy(Request $request, Attachment $attachment): RedirectResponse
    {
        $this->authorizeAttachment($request, $attachment);

        Storage::delete($attachment->path);
        $attachment->delete();

        return redirect()->route('notes.show', $attachment->note_id);
    }

    private function authorizeNote(Request $request, Note $note): void
    {
        if ($note->user_id !== $request->user()->id) {
            abort(404);
        }
    }

    private function authorizeAttachment(Request $request, Attachment $attachment): void
    {
        if ($attachment->user_id !== $request->user()->id) {
            abort(404);
        }
    }
}
