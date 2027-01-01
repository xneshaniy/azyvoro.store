@extends('layouts.admin')

@section('title', ($category->exists ? 'Edit Category' : 'New Category') . ' — Azyvoro Admin')

@section('content')
<div class="section-header" style="margin-bottom:24px;">
    <div>
        <span class="eyebrow">Category Editor</span>
        <h1 class="heading-lg" style="margin-top:6px;">{{ $category->exists ? 'Edit' : 'Create' }} <em>Category.</em></h1>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline btn-sm">← Back</a>
</div>

<form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      method="POST" enctype="multipart/form-data"
      style="background:var(--bg-white);border:1px solid var(--border-hairline);padding:32px;max-width:780px;">
    @csrf
    @if($category->exists) @method('PUT') @endif

    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">Category Name *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Parent Category (for Subcategories)</label>
            <select name="parent_id" class="form-control">
                <option value="">None (Top-Level Category)</option>
                @foreach($parents as $parent)
                    <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">Slug (Auto-generated if blank)</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
    </div>

    <div class="form-group">
        <label class="form-label">Category Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if($category->image)
            <img src="{{ $category->image_url }}" alt="" style="width:90px;height:68px;object-fit:cover;margin-top:10px;border:1px solid var(--border-hairline);">
        @endif
    </div>

    <div class="grid-2" style="gap:16px;">
        <div class="form-group">
            <label class="form-label">SEO Meta Title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}" class="form-control">
        </div>
        <div class="form-group">
            <label class="form-label">SEO Meta Description</label>
            <input type="text" name="meta_description" value="{{ old('meta_description', $category->meta_description) }}" class="form-control">
        </div>
    </div>

    <div style="display:flex;gap:24px;margin-bottom:24px;">
        <label style="display:flex;align-items:center;gap:8px;font-size:14px;">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}> Active
        </label>
        <label style="display:flex;align-items:center;gap:8px;font-size:14px;">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $category->is_featured) ? 'checked' : '' }}> Featured on Homepage
        </label>
    </div>

    <button type="submit" class="btn btn-primary">{{ $category->exists ? 'Save Changes' : 'Create Category' }}</button>
</form>
@endsection
