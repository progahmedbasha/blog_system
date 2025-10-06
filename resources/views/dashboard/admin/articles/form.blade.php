<div class="form-group">
    <label>العنوان</label>
    <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label>نبذة مختصرة</label>
    <textarea name="excerpt" class="form-control">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>المحتوى</label>
    <textarea name="content" id="editor" class="form-control">{{ old('content', $article->content ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>صور المقال</label>
    <input type="file" name="images[]" class="form-control" multiple>
    @if (!empty($article->image_url))
        @foreach($article->getMedia('images') as $image)
            <img src="{{ $image->getUrl() }}" width="80" class="mr-2 mb-2">
        @endforeach

    @endif
</div>

<hr>
<h4>محتوى SEO</h4>

<div class="form-group">
    <label>عنوان الميتا</label>
    <input type="text" name="meta_title" value="{{ old('meta_title', $article->meta_title ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label>وصف الميتا</label>
    <textarea name="meta_description" class="form-control">{{ old('meta_description', $article->meta_description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>الكلمات المفتاحية</label>
    <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $article->meta_keywords ?? '') }}" class="form-control">
</div>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor', {
        filebrowserUploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}",
        filebrowserUploadMethod: 'form'
    });
</script>

