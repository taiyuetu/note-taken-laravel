@extends('layouts.app')

@section('content')
<section class="public-note-wrap">
    <div class="public-note-hero">
        <span class="eyebrow">Shared note</span>
        <h1>{{ $note->title ?: 'Untitled note' }}</h1>
        <div class="public-note-meta">
            @if($note->category)
                <span class="tag">{{ $note->category->name }}</span>
            @endif
            <span class="muted">Read-only view</span>
        </div>
    </div>

    <article class="panel public-note-card">
        <div class="ql-snow">
            <div class="ql-editor note-content" data-richtext>{!! $note->content !!}</div>
        </div>

        @if($note->attachments->count())
            <div class="public-note-files">
                <div class="section-heading compact">
                    <div>
                        <span class="eyebrow">Files</span>
                        <h2>Attachments</h2>
                    </div>
                </div>
                <div class="attachments-list modern-attachments">
                    @foreach($note->attachments as $attachment)
                        <div class="attachment-item">
                            <div>
                                <strong>{{ $attachment->original_name }}</strong>
                            </div>
                            <a class="btn btn-secondary" href="{{ route('share.attachments', $attachment) }}">Download</a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
</section>
@endsection

@push('scripts')
<script>
    const initSharedNoteHighlight = () => {
        if (!window.hljs || document.body.dataset.sharedNoteHighlightInitialized === 'true') {
            return;
        }

        document.body.dataset.sharedNoteHighlightInitialized = 'true';
        document.querySelectorAll('pre code').forEach((block) => {
            hljs.highlightElement(block);
        });
    };

    if (window.hljs) {
        initSharedNoteHighlight();
    } else {
        window.addEventListener('app:vendors-ready', initSharedNoteHighlight, { once: true });
    }
</script>
@endpush
