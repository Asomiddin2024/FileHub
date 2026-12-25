<x-layouts.app>
<div class="mx-auto" style="max-width: 900px">
    <div class="mb-4 reveal">
        <a class="link-secondary text-decoration-none small" href="{{ route('admin.tasks.show', $task) }}">← Topshiriq tafsilotlari</a>
        <h1 class="page-heading mt-2">Topshiriqni tahrirlash</h1>
        <p class="page-subtitle">Matn yoki biriktirilgan faylni yangilang.</p>
    </div>

    <section class="fh-card reveal">
        <form action="{{ route('admin.tasks.update', $task) }}" method="POST" enctype="multipart/form-data" class="fh-card-body d-flex flex-column gap-4">
            @csrf
            @method('PUT')
            <div>
                <label for="title" class="form-label fw-semibold">Topshiriq nomi</label>
                <input id="title" name="title" type="text" value="{{ old('title', $task->title) }}" required maxlength="255" class="form-control @error('title') is-invalid @enderror">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="description" class="form-label fw-semibold">Topshiriq tavsifi</label>
                <textarea id="description" name="description" rows="7" required class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="form-label fw-semibold">Mavjud fayl</label>
                <div class="rounded-3 bg-body-tertiary p-3">
                    @if ($task->file)
                        <a href="{{ Storage::disk('public')->url($task->file) }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">📎 Faylni ochish</a>
                    @else
                        <span class="text-secondary">Fayl biriktirilmagan.</span>
                    @endif
                </div>
            </div>

            <div>
                <label for="file" class="form-label fw-semibold">Yangi fayl <span class="text-secondary fw-normal">(ixtiyoriy)</span></label>
                <input id="file" name="file" type="file" class="form-control @error('file') is-invalid @enderror">
                <div class="form-text">Yangi fayl tanlasangiz, mavjud fayl almashtiriladi. Maksimal hajm: 10 MB.</div>
                @error('file') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="time" class="form-label fw-semibold"> Topshiriq mudati</label>
                <input id="time" name="deadline" type="datetime-local" value="{{ old('deadline',$task->deadline )}}" class="form-control @error('deadline') is-invalid @enderror">
                @error('deadline') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="max_attempts" class="form-label fw-semibold">Topshiriq topshirishlar soni</label>
                <input id="max_attempts" name="max_attempts" type="number" max="5" min="1" value="{{old('max_attempts',$task->max_attempts)}}" class="form-control @error('max_attempts') is-invalid @enderror">
                @error('max_attempts') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <a class="btn btn-light" href="{{ route('admin.tasks.index') }}">Bekor qilish</a>
                <button class="btn btn-primary px-4" type="submit">O‘zgarishlarni saqlash</button>
            </div>
        </form>
    </section>
</div>

</x-layouts.app>
