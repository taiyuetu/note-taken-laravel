@extends('layouts.app')

@section('content')
<section class="hero-section dashboard-hero">
    <div>
        <span class="eyebrow">Workspace</span>
        <h1>Your notes, organized for fast capture and retrieval.</h1>
        <p class="hero-copy">Create notes quickly, filter by category, and share polished public pages when needed.</p>
    </div>
    <div class="hero-stats">
        <div class="stat-card">
            <span class="stat-label">Total notes</span>
            <strong>{{ $notes->total() }}</strong>
        </div>
        <div class="stat-card">
            <span class="stat-label">Categories</span>
            <strong>{{ $categories->count() }}</strong>
        </div>
        <div class="stat-card">
            <span class="stat-label">Uncategorized</span>
            <strong>{{ $uncategorizedCount }}</strong>
        </div>
    </div>
</section>

<section class="dashboard-grid">
    <div class="panel panel-elevated">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Quick create</span>
                <h2>Start a new note</h2>
            </div>
            <p class="section-copy">Capture the title, category, and first draft in one place.</p>
        </div>

        <form method="POST" action="{{ route('notes.store') }}" class="stack-form" id="create-note-form">
            @csrf
            <div class="form-group">
                <label for="new-note-title">Title</label>
                <input id="new-note-title" type="text" name="title" value="{{ old('title') }}" placeholder="Sprint planning notes">
            </div>
            <div class="form-group">
                <label for="create-note-editor">Content</label>
                <div id="create-note-editor" class="editor"></div>
                <textarea name="content" id="create-note-content" hidden>{{ old('content') }}</textarea>
            </div>
            <div class="form-split">
                <div class="form-group">
                    <label for="new-note-category">Category</label>
                    <select id="new-note-category" name="category_id">
                        <option value="">Uncategorized ({{ $uncategorizedCount }})</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->notes_count }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="new-note-new-category">Or create category</label>
                    <input id="new-note-new-category" type="text" name="new_category" placeholder="Research">
                </div>
            </div>
            <button class="btn" type="submit">Create note</button>
        </form>
    </div>

    <div class="panel panel-muted">
        <div class="section-heading compact">
            <div>
                <span class="eyebrow">Find faster</span>
                <h2>Search and filter</h2>
            </div>
            <p class="section-copy">Paste a title, share URL, slug, or token.</p>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="stack-form">
            <div class="form-group">
                <label for="search-query">Search</label>
                <input id="search-query" type="text" name="q" value="{{ $search }}" placeholder="Search notes, share links, or tokens">
            </div>
            <div class="form-group">
                <label for="search-category">Category</label>
                <select id="search-category" name="category">
                    <option value="">All categories</option>
                    <option value="uncategorized" @if($categoryId === 'uncategorized') selected @endif>Uncategorized</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @if((string)$categoryId === (string)$category->id) selected @endif>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="button-row">
                <button class="btn" type="submit">Apply filters</button>
                <a class="btn btn-secondary" href="{{ route('dashboard') }}">Reset</a>
            </div>
        </form>
    </div>
</section>

<section class="section-bar">
    <div>
        <span class="eyebrow">Library</span>
        <h2>Recent notes</h2>
    </div>
    <div class="section-bar-copy muted">{{ $notes->total() }} note{{ $notes->total() === 1 ? '' : 's' }} in view</div>
</section>

<div class="notes-grid">
    @forelse($notes as $note)
        <article class="note-card note-card-rich">
            <div class="note-card-top">
                <div class="note-meta-row">
                    @if($note->category)
                        <span class="tag">{{ $note->category->name }}</span>
                    @else
                        <span class="tag">Uncategorized</span>
                    @endif
                    @if($note->is_public)
                        <span class="tag tag-accent">Public</span>
                    @endif
                </div>
                <span class="muted">Updated {{ $note->updated_at->diffForHumans() }}</span>
            </div>

            <div class="note-body">
                <h3><a href="{{ route('notes.show', $note) }}">{{ $note->title ?: 'Untitled note' }}</a></h3>
                <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($note->content ?: 'No preview available yet.')), 160) ?: 'No preview available yet.' }}</p>
            </div>

            @if($note->is_public)
                <div class="note-links">
                    <button type="button" class="chip-button" data-copy="{{ $note->tokenUrl() }}">Copy token link</button>
                    @if($note->share_slug)
                        <button type="button" class="chip-button" data-copy="{{ $note->slugUrl() }}">Copy pretty link</button>
                    @endif
                </div>
            @endif
        </article>
    @empty
        <div class="panel empty-state">
            <span class="eyebrow">No results</span>
            <h3>No notes found</h3>
            <p>Try removing filters or create your first note from the quick-create panel above.</p>
        </div>
    @endforelse
</div>

<div class="pagination-wrap">
    {{ $notes->links() }}
</div>
@endsection

@push('scripts')
<script>
    const initCreateNoteEditor = () => {
        if (!window.Quill || document.body.dataset.createNoteEditorInitialized === 'true') {
            return;
        }

        document.body.dataset.createNoteEditorInitialized = 'true';

        const toolbarOptions = [
            [{ 'header': [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
            ['blockquote', 'code-block'],
            ['link'],
            ['clean']
        ];

        const quill = new Quill('#create-note-editor', {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow'
        });

        const form = document.getElementById('create-note-form');
        const contentInput = document.getElementById('create-note-content');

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
        });
    };

    if (window.Quill) {
        initCreateNoteEditor();
    } else {
        window.addEventListener('app:vendors-ready', initCreateNoteEditor, { once: true });
    }
</script>
@endpush
