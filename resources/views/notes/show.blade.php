@extends('layouts.app')

@section('content')
<section class="note-editor-layout">
    <div class="editor-main panel panel-elevated">
        <div class="section-bar editor-header">
            <div>
                <span class="eyebrow">Editor</span>
                <h1>Edit note</h1>
            </div>
            <div class="editor-status-wrap">
                <span class="autosave-status muted" data-autosave-status>Autosave idle</span>
                <div class="note-actions">
                    <form method="POST" action="{{ route('notes.toggle-public', $note) }}">
                        @csrf
                        <button class="btn btn-secondary" type="submit">{{ $note->is_public ? 'Make private' : 'Make public' }}</button>
                    </form>
                    <form method="POST" action="{{ route('notes.regenerate-token', $note) }}">
                        @csrf
                        <button class="btn btn-secondary" type="submit">New token</button>
                    </form>
                    <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Delete this note?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('notes.update', $note) }}" id="note-form" class="stack-form note-form">
            @csrf
            @method('PUT')
            <div class="form-split form-split-wide">
                <div class="form-group">
                    <label for="note-title">Title</label>
                    <input id="note-title" type="text" name="title" value="{{ old('title', $note->title) }}" placeholder="Untitled note">
                </div>
                <div class="form-group">
                    <label for="note-category">Category</label>
                    <select id="note-category" name="category_id">
                        <option value="">Uncategorized</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @if($note->category_id === $category->id) selected @endif>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="note-new-category">Or create a new category</label>
                <input id="note-new-category" type="text" name="new_category" placeholder="New category name">
            </div>
            <div class="form-group">
                <label>Content</label>
                <div id="editor" class="editor"></div>
                <textarea name="content" id="content-input" hidden>{{ old('content', $note->content) }}</textarea>
            </div>
            <div class="button-row">
                <button class="btn" type="submit">Save note</button>
            </div>
        </form>
    </div>

    <aside class="editor-sidebar">
        <div class="panel side-panel">
            <div class="section-heading compact">
                <div>
                    <span class="eyebrow">Sharing</span>
                    <h2>Public access</h2>
                </div>
                <p class="section-copy">Turn this note public, then share either link format.</p>
            </div>

            <div class="share-stack">
                <div class="share-card {{ $note->is_public ? 'is-active' : '' }}">
                    <span class="share-label">Visibility</span>
                    <strong>{{ $note->is_public ? 'Public' : 'Private' }}</strong>
                </div>

                @if($note->is_public)
                    <div class="share-link-box">
                        <span class="share-label">Token URL</span>
                        <p>{{ $note->tokenUrl() }}</p>
                        <button type="button" class="chip-button" data-copy="{{ $note->tokenUrl() }}">Copy token URL</button>
                    </div>
                    @if($note->share_slug)
                        <div class="share-link-box">
                            <span class="share-label">Pretty URL</span>
                            <p>{{ $note->slugUrl() }}</p>
                            <button type="button" class="chip-button" data-copy="{{ $note->slugUrl() }}">Copy pretty URL</button>
                        </div>
                    @endif
                @else
                    <p class="muted">This note is currently visible only to you.</p>
                @endif
            </div>

            <form method="POST" action="{{ route('notes.share-slug', $note) }}" class="stack-form compact-form">
                @csrf
                <div class="form-group">
                    <label for="share-slug">Custom slug</label>
                    <input id="share-slug" type="text" name="share_slug" value="{{ old('share_slug', $note->share_slug) }}" placeholder="my-note-title">
                    @error('share_slug')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-secondary" type="submit">Update slug</button>
            </form>
        </div>

        <div class="panel side-panel">
            <div class="section-heading compact">
                <div>
                    <span class="eyebrow">Files</span>
                    <h2>Attachments</h2>
                </div>
                <p class="section-copy">Keep assets and references tied to this note.</p>
            </div>

            <form method="POST" action="{{ route('attachments.store', $note) }}" enctype="multipart/form-data" class="stack-form compact-form">
                @csrf
                <div class="form-group">
                    <label for="attachment-upload">Upload file</label>
                    <input id="attachment-upload" type="file" name="attachment" required>
                </div>
                <button class="btn btn-secondary" type="submit">Upload attachment</button>
            </form>

            <div class="attachments-list modern-attachments">
                @forelse($note->attachments as $attachment)
                    <div class="attachment-item">
                        <div>
                            <strong>{{ $attachment->original_name }}</strong>
                            <div class="muted">{{ number_format($attachment->size / 1024, 1) }} KB</div>
                        </div>
                        <div class="inline-form action-cluster">
                            <a class="btn btn-secondary" href="{{ route('attachments.download', $attachment) }}">Download</a>
                            <form method="POST" action="{{ route('attachments.destroy', $attachment) }}" onsubmit="return confirm('Remove attachment?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Remove</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="empty-inline muted">No attachments yet.</div>
                @endforelse
            </div>
        </div>
    </aside>
</section>
@endsection

@push('scripts')
<script>
    const initNoteEditor = () => {
        if (!window.Quill || document.body.dataset.noteEditorInitialized === 'true') {
            return;
        }

        document.body.dataset.noteEditorInitialized = 'true';

        const toolbarOptions = [
            [{ 'header': [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            ['blockquote', 'code-block'],
            ['link'],
            ['clean']
        ];

        const quill = new Quill('#editor', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow'
        });

        const contentInput = document.getElementById('content-input');
        const titleInput = document.getElementById('note-title');
        const form = document.getElementById('note-form');
        const autosaveStatus = document.querySelector('[data-autosave-status]');

        const setStatus = (message, state = '') => {
            if (!autosaveStatus) {
                return;
            }
            autosaveStatus.textContent = message;
            autosaveStatus.dataset.state = state;
        };

        const syncContent = () => {
            const html = quill.root.innerHTML;
            contentInput.value = html === '<p></p>' || html === '<p><br></p>' ? '' : html;
        };

        if (contentInput.value) {
            quill.root.innerHTML = contentInput.value;
        }

        quill.on('text-change', syncContent);
        syncContent();

        form.addEventListener('submit', () => {
            syncContent();
            setStatus('Saving...', 'saving');
        });

        let autosaveTimer = null;
        const autosave = async () => {
            syncContent();
            const formData = new FormData(form);
            setStatus('Saving draft...', 'saving');

            try {
                const response = await fetch("{{ route('notes.autosave', $note) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-HTTP-Method-Override': 'PUT'
                    },
                    body: formData
                });

                if (!response.ok) {
                    throw new Error('Autosave failed');
                }

                setStatus('All changes saved', 'saved');
            } catch (error) {
                setStatus('Autosave failed', 'error');
            }
        };

        const queueAutosave = () => {
            setStatus('Unsaved changes', 'pending');
            if (autosaveTimer) {
                clearTimeout(autosaveTimer);
            }
            autosaveTimer = setTimeout(autosave, 1200);
        };

        quill.on('text-change', queueAutosave);
        titleInput.addEventListener('input', queueAutosave);
    };

    if (window.Quill) {
        initNoteEditor();
    } else {
        window.addEventListener('app:vendors-ready', initNoteEditor, { once: true });
    }
</script>
@endpush
