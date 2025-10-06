<div class="form-group">
    <label>عنوان الكتاب</label>
    <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" class="form-control" required>
</div>

<div class="form-group">
    <label>رابط الكتاب</label>
    <input type="text" name="link" class="form-control" value="{{ old('link', $book->link ?? '') }}">
</div>

<div class="form-group">
    <label>صور الغلاف</label>
    <input type="file" name="covers[]" class="form-control" multiple>
    @if(isset($book))
        @foreach($book->coversUrls as $url)
            <img src="{{ $url }}" width="80" class="mr-2 mb-2">
        @endforeach
    @endif
</div>

<hr>
<h4>بيانات SEO</h4>

<div class="form-group">
    <label>Meta Title</label>
    <input type="text" name="meta_title" value="{{ old('meta_title', $book->meta_title ?? '') }}" class="form-control">
</div>

<div class="form-group">
    <label>Meta Description</label>
    <textarea name="meta_description" class="form-control">{{ old('meta_description', $book->meta_description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Meta Keywords</label>
    <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $book->meta_keywords ?? '') }}" class="form-control">
</div>
