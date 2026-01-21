@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit News & Blogs</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>news & blogs
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit News & Blogs</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updatenews') }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $editnews->id }}">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Title</label>
                                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $editnews->title) }}">
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Category</label>
                                    <select name="category" class="form-select">
                                        <option value="university" {{ $editnews->category == 'university' ? 'selected' : '' }}>University News</option>
                                        <option value="hec" {{ $editnews->category == 'hec' ? 'selected' : '' }}>HEC Notices</option>
                                        <option value="scholarship" {{ $editnews->category == 'scholarship' ? 'selected' : '' }}>Scholarships</option>
                                        <option value="event" {{ $editnews->category == 'event' ? 'selected' : '' }}>Events</option>
                                    </select>
                                    <span class="text-danger">{{ $errors->first('category') }}</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Excerpt *</label>
                                        <textarea class="form-control" name="excerpt" rows="3" placeholder="Brief summary (max 300 characters)" maxlength="300">{{ old('excerpt', $editnews->excerpt) }}</textarea>
                                        <span class="text-danger">{{ $errors->first('excerpt') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Main Content</label>
                                        <textarea class="form-control rich-text-editor" name="content" rows="8" placeholder="Enter full content">{{ old('content', $editnews->content) }}</textarea>
                                        <span class="text-danger">{{ $errors->first('content') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Featured Image</label>
                                    <a href="{{ asset('public/uploads/news&blogs/' . $editnews->image) }}" target="_blank">
                                        <img src="{{ asset('public/uploads/news&blogs/' . $editnews->image) }}" alt="" style="max-height: 50px;">
                                    </a>
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                    <small class="text-muted">Recommended size: 800x450px (16:9 aspect ratio)</small>
                                    <span class="text-danger">{{ $errors->first('image') }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cover Image</label>
                                    <a href="{{ asset('public/uploads/news&blogs/coverimages/' . $editnews->cover_image) }}" target="_blank">
                                        <img src="{{ asset('public/uploads/news&blogs/coverimages/' . $editnews->cover_image) }}" alt="" style="max-height: 50px;">
                                    </a>
                                    <input type="file" class="form-control" name="cover_image" accept="image/*">
                                    <span class="text-danger">{{ $errors->first('cover_image') }}</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Badge Text</label>
                                    <input type="text" class="form-control" name="badge_text" value="{{ old('badge_text', $editnews->badge_text) }}" placeholder="e.g., New, Featured" maxlength="20">
                                    <span class="text-danger">{{ $errors->first('badge_text') }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Badge Color</label>
                                    <select name="badge_color" class="form-select select2">
                                        <option value="primary" {{ old('badge_color', $editnews->badge_color) == 'primary' ? 'selected' : '' }}>Primary (Blue)</option>
                                        <option value="secondary" {{ old('badge_color', $editnews->badge_color) == 'secondary' ? 'selected' : '' }}>Secondary (Gray)</option>
                                        <option value="success" {{ old('badge_color', $editnews->badge_color) == 'success' ? 'selected' : '' }}>Success (Green)</option>
                                        <option value="danger" {{ old('badge_color', $editnews->badge_color) == 'danger' ? 'selected' : '' }}>Danger (Red)</option>
                                        <option value="warning" {{ old('badge_color', $editnews->badge_color) == 'warning' ? 'selected' : '' }}>Warning (Yellow)</option>
                                        <option value="info" {{ old('badge_color', $editnews->badge_color) == 'info' ? 'selected' : '' }}>Info (Teal)</option>
                                    </select>
                                    
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Action Button Text</label>
                                        <input type="text" class="form-control" name="action_text" value="{{ old('action_text', 'Read More') }}" maxlength="30">
                                        <span class="text-danger">{{ $errors->first('action_text') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Action URL</label>
                                        <input type="text" class="form-control" name="action_url" id="action_url" value="{{ old('action_url', $editnews->action_url) }}" placeholder="e.g., latest-campus-update">
                                        <small class="text-muted">Slug will be auto-generated from the title, but you can edit it.</small>
                                        <span class="text-danger">{{ $errors->first('action_url') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Publish Date</label>
                                    <input type="date" class="form-control" name="publish_date" value="{{ old('publish_date', \Carbon\Carbon::parse($editnews->publish_date)->format('Y-m-d')) }}">
                                    <span class="text-danger">{{ $errors->first('publish_date') }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Select Status</label>
                                    <select name="status" class="form-select select2">
                                        <option selected disabled>{{ old('status') == null ? '- Select Status -' : '' }}</option>
                                        <option value="1" {{ old('status', $editnews->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $editnews->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i> update</button>
                                    <button type="button" class="btn btn-sm btn-secondary" 
                                        onclick="window.location='{{ route('managenews') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
      document.addEventListener('DOMContentLoaded', () => {
        const title = document.getElementById('title');
        const slugInput = document.getElementById('action_url');
        const slugify = text =>
            text.toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');

        title.addEventListener('input', () => {
            if (title.value.length > 0) {
                slugInput.value = slugify(title.value);
            } else {
                slugInput.value = '';
            }
        });
    });
</script>
@endsection
