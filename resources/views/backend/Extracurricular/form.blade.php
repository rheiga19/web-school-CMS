<div class="card">
    <div class="card-header">
        <h4>{{ $extracurricular ? 'Ubah detail kegiatan' : 'Detail kegiatan baru' }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ $extracurricular ? route('dashboard.extracurriculars.update', $extracurricular) : route('dashboard.extracurriculars.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @if($extracurricular)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="name">Nama kegiatan</label>
                <input id="name" type="text" name="name" value="{{ old('name', $extracurricular->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" maxlength="255" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="category">Kategori</label>
                <input id="category" type="text" name="category" value="{{ old('category', $extracurricular->category ?? '') }}" class="form-control @error('category') is-invalid @enderror" maxlength="100" placeholder="Contoh: Olahraga, Seni, Akademik" required>
                <small class="form-text text-muted">Tulis kategori yang diinginkan. Kategori baru akan muncul otomatis dan dapat diubah kapan saja.</small>
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4" maxlength="5000" class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan kegiatan ekstrakurikuler">{{ old('description', $extracurricular->description ?? '') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="image">Foto kegiatan (opsional)</label>
                <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control-file @error('image') is-invalid @enderror">
                <small class="form-text text-muted">JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @if($extracurricular && $extracurricular->image)
                    <img src="{{ asset($extracurricular->image) }}" alt="{{ $extracurricular->name }}" class="mt-3 img-thumbnail" style="max-width:180px;max-height:140px;object-fit:cover">
                @endif
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="sort_order">Urutan tampil</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" max="65535" value="{{ old('sort_order', $extracurricular->sort_order ?? 0) }}" class="form-control @error('sort_order') is-invalid @enderror">
                    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-8 d-flex align-items-center pt-md-4">
                    <div class="custom-control custom-checkbox">
                        <input type="hidden" name="is_active" value="0">
                        <input id="is_active" type="checkbox" name="is_active" value="1" class="custom-control-input" {{ old('is_active', $extracurricular->is_active ?? true) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_active">Tampilkan di website</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Simpan
            </button>
            <a href="{{ route('dashboard.extracurriculars.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
