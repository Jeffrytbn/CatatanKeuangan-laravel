@extends('layouts.app', ['title' => isset($record) ? 'Ubah Catatan' : 'Tambah Catatan'])

@section('content')
@php
    $isEdit = isset($record) && $record;
    $coverPath = $isEdit ? ($record->cover ?? $record->cover_path ?? null) : null;

    // normalisasi tanggal agar aman
    $transacted = old('transacted_at');
    if (!$transacted && $isEdit && !empty($record->transacted_at)) {
        try {
            $transacted = \Illuminate\Support\Carbon::parse($record->transacted_at)->format('Y-m-d');
        } catch (\Throwable $e) {
            $transacted = '';
        }
    }
@endphp

<div class="max-w-2xl mx-auto">
  <div class="bg-white rounded-2xl shadow-sm p-6">
    <h1 class="text-2xl font-semibold mb-6">{{ $isEdit ? 'Ubah Catatan' : 'Tambah Catatan' }}</h1>

    {{-- FORM SIMPAN (CREATE / UPDATE) --}}
    <form method="POST"
          action="{{ $isEdit ? route('app.finance.update', $record->id) : route('app.finance.store') }}"
          enctype="multipart/form-data"
          class="grid gap-4">
      @csrf
      @if($isEdit) @method('PUT') @endif

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm mb-1">Jenis</label>
          <select name="type"
                  class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/30 focus:border-primary"
                  required>
            <option value="income"  @selected(old('type', $isEdit ? $record->type : '')==='income')>Pemasukan</option>
            <option value="expense" @selected(old('type', $isEdit ? $record->type : '')==='expense')>Pengeluaran</option>
          </select>
        </div>

        <div>
          <label class="block text-sm mb-1">Jumlah (Rp)</label>
          <input type="number" step="0.01" name="amount" required
                 value="{{ old('amount', $isEdit ? $record->amount : '') }}"
                 class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/30 focus:border-primary">
        </div>
      </div>

      <div>
        <label class="block text-sm mb-1">Tanggal</label>
        <input type="date" name="transacted_at" required
               value="{{ $transacted }}"
               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/30 focus:border-primary">
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm mb-1">Judul</label>
          <input type="text" name="title" required
                 value="{{ old('title', $isEdit ? $record->title : '') }}"
                 class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/30 focus:border-primary">
        </div>
        <div>
          <label class="block text-sm mb-1">Kategori</label>
          <input type="text" name="category"
                 value="{{ old('category', $isEdit ? ($record->category ?? '') : '') }}"
                 class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/30 focus:border-primary">
        </div>
      </div>

      <div>
        <label class="block text-sm mb-1">Catatan</label>
        <textarea name="notes" rows="3"
                  class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary/30 focus:border-primary">{{ old('notes', $isEdit ? ($record->notes ?? '') : '') }}</textarea>
      </div>

      <div>
        <label class="block text-sm mb-1">Cover (opsional)</label>
        <input type="file" name="cover" accept="image/*"
               class="w-full border rounded-lg px-3 py-2">
        @if($coverPath)
          <img src="{{ asset('storage/'.$coverPath) }}" alt="cover" class="h-24 mt-3 rounded-lg border">
        @endif
      </div>

      <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="bg-primary hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg shadow-sm">
          {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
        </button>

        <a href="{{ route('app.finance') }}"
           class="px-5 py-2.5 rounded-lg border hover:bg-gray-50">Batal</a>

        @if($isEdit)
          {{-- Tombol hapus mengirim form terpisah --}}
          <button type="submit" form="delete-record-form"
                  class="px-5 py-2.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700">
            Hapus
          </button>
        @endif
      </div>
    </form>

    {{-- FORM HAPUS TERPISAH (tidak bersarang) --}}
    @if($isEdit)
      <form id="delete-record-form"
            action="{{ route('app.finance.destroy', $record->id) }}"
            method="POST"
            onsubmit="return confirm('Hapus catatan ini?')">
        @csrf
        @method('DELETE')
      </form>
    @endif

  </div>
</div>
@endsection
