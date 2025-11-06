<div class="space-y-4">
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('swal:toast', ({type, message}) => {
                    Swal.fire({toast:true, position:'top-end', timer:1800, showConfirmButton:false, icon:type, title:message});
                });
            });
        </script>
    @endpush

    @if($mode === 'show' && $record)
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">{{ $record->title }}</h2>
            <div class="space-x-3">
                <a href="{{ request()->url() }}?mode=edit" class="px-3 py-1 rounded bg-blue-600 text-white">Edit</a>
                <button wire:click="delete" onclick="return confirm('Hapus data?')" class="px-3 py-1 rounded bg-rose-600 text-white">Hapus</button>
            </div>
        </div>
        <div class="bg-white border rounded p-4 space-y-2">
            @if($record->cover)
                <img src="{{ asset('storage/'.$record->cover) }}" alt="cover" class="w-64 rounded">
            @endif
            <div><b>Tanggal:</b> {{ $record->transacted_at->format('Y-m-d') }}</div>
            <div><b>Kategori:</b> {{ $record->category }}</div>
            <div><b>Tipe:</b> {{ ucfirst($record->type) }}</div>
            <div><b>Jumlah:</b> {{ number_format($record->amount,2,',','.') }}</div>
            <div><b>Catatan:</b> {!! nl2br(e($record->notes)) !!}</div>
        </div>
        <a href="{{ route('app.finance') }}" class="text-blue-600 underline">← Kembali</a>
    @else
        <form wire:submit="save" class="bg-white border rounded p-4 space-y-4">
            <div class="grid md:grid-cols-2 gap-3">
                <div>
                    <label class="text-sm">Judul</label>
                    <input type="text" wire:model.defer="title" class="border rounded px-3 py-2 w-full">
                    @error('title')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="text-sm">Tanggal</label>
                    <input type="date" wire:model.defer="transacted_at" class="border rounded px-3 py-2 w-full">
                    @error('transacted_at')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="text-sm">Kategori</label>
                    <input type="text" wire:model.defer="category" class="border rounded px-3 py-2 w-full">
                    @error('category')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="text-sm">Tipe</label>
                    <select wire:model.defer="type" class="border rounded px-3 py-2 w-full">
                        <option value="income">Pemasukan</option>
                        <option value="expense">Pengeluaran</option>
                    </select>
                    @error('type')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="text-sm">Jumlah</label>
                    <input type="number" step="0.01" wire:model.defer="amount" class="border rounded px-3 py-2 w-full">
                    @error('amount')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="text-sm">Cover (gambar)</label>
                    <input type="file" wire:model="cover_upload" class="border rounded px-3 py-2 w-full">
                    @error('cover_upload')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
                    @if($cover_upload) <div class="mt-2 text-sm">Preview diupload…</div> @endif
                </div>
            </div>

            <div>
                <label class="text-sm block mb-1">Catatan</label>
                <textarea rows="4" wire:model.defer="notes" class="border rounded px-3 py-2 w-full"></textarea>
                @error('notes')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
            </div>

            <div class="flex gap-3">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ $record? route('app.finance.detail',$record) : route('app.finance') }}" class="px-4 py-2 border rounded">Batal</a>
            </div>
        </form>
    @endif
</div>
