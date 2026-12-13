@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="form-group">
    <label for="title">Judul Kursus</label>
    <input type="text" id="title" name="title" class="form-control" placeholder="Contoh: Everyday English Foundations" value="{{ old('title', $course->title ?? '') }}">
</div>

<div class="form-group">
    <label for="slug">Slug</label>
    <input type="text" id="slug" name="slug" class="form-control" placeholder="everyday-english-foundations" value="{{ old('slug', $course->slug ?? '') }}">
    <span class="help-block"><small>Dipakai di alamat halaman kursus. Gunakan huruf kecil dan tanda hubung.</small></span>
</div>

<div class="form-group">
    <label for="category_id">Kategori</label>
    <select class="form-control" id="category_id" name="category_id">
        <option value="">Pilih kategori</option>
        @foreach ($categories ?? [] as $category)
        <option value="{{ $category->id }}" @if (old('category_id', $course->category_id ?? '') == $category->id) selected @endif>{{ $category->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="level">Level</label>
    <select class="form-control" id="level" name="level">
        <option value="">Pilih level</option>
        @foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $level)
        <option value="{{ $level }}" @if (old('level', $course->level ?? '') == $level) selected @endif>{{ $level }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $course->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label for="price">Harga Kursus</label>
    <input type="number" id="price" name="price" class="form-control" min="1" placeholder="Contoh: 199000" value="{{ old('price', $course->price ?? '') }}">
</div>

<div class="form-group">
    <label>Gambar Kursus</label>
    <div class="custom-file">
        <input type="file" class="custom-file-input" id="image" name="image">
        <label class="custom-file-label" for="image">Choose file</label>
    </div>
    @if (!empty($course->image_path))
    <span class="help-block"><small>Gambar saat ini: {{ $course->image_path }}</small></span>
    @endif
</div>

<div class="form-group mb-3">
    <div class="custom-control custom-checkbox">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" class="custom-control-input" id="is_published" name="is_published" value="1" @if (old('is_published', $course->is_published ?? false)) checked @endif>
        <label class="custom-control-label" for="is_published">Terbitkan kursus</label>
    </div>
</div>

<button type="submit" class="btn btn-primary"><i class="mdi mdi-content-save"></i> Simpan</button>
<a href="{{ route('admin.courses.index') }}" class="btn btn-light">Batal</a>
