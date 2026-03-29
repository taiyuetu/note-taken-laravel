@extends('layouts.app')

@section('content')
<section class="hero-section compact-hero">
    <div>
        <span class="eyebrow">Taxonomy</span>
        <h1>Manage categories without slowing down note capture.</h1>
        <p class="hero-copy">Keep your library readable with simple naming and lightweight maintenance.</p>
    </div>
    <div class="hero-stats">
        <div class="stat-card">
            <span class="stat-label">Categories</span>
            <strong>{{ $categories->count() }}</strong>
        </div>
    </div>
</section>

<section class="dashboard-grid single-column-gap">
    <div class="panel panel-elevated">
        <div class="section-heading compact">
            <div>
                <span class="eyebrow">Create</span>
                <h2>Add category</h2>
            </div>
            <p class="section-copy">Use short, consistent labels so filtering stays useful.</p>
        </div>

        <form method="POST" action="{{ route('categories.store') }}" class="inline-form inline-form-wide">
            @csrf
            <input type="text" name="name" placeholder="Product strategy" required>
            <button class="btn" type="submit">Add category</button>
        </form>
    </div>

    <div class="notes-grid categories-grid">
        @forelse($categories as $category)
            <article class="panel category-card">
                <div class="category-head">
                    <div>
                        <span class="eyebrow">Category</span>
                        <h3>{{ $category->name }}</h3>
                    </div>
                    <span class="tag">{{ $category->notes_count }} notes</span>
                </div>

                <form method="POST" action="{{ route('categories.update', $category) }}" class="stack-form compact-form">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="category-{{ $category->id }}">Rename</label>
                        <input id="category-{{ $category->id }}" type="text" name="name" value="{{ $category->name }}" required>
                    </div>
                    <div class="button-row">
                        <button class="btn btn-secondary" type="submit">Save name</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete category?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Delete category</button>
                </form>
            </article>
        @empty
            <div class="panel empty-state">
                <span class="eyebrow">No categories</span>
                <h3>Create your first category</h3>
                <p>Once categories exist, you can assign notes on creation or while editing.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
