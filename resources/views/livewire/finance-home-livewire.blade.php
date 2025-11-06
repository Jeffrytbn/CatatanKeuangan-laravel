<div class="space-y-6">
    <div class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="text-sm">Cari</label>
            <input type="text" wire:model.debounce.400ms="search" class="border rounded px-3 py-2 w-60" placeholder="Judul / Kategori">
        </div>
        <div>
            <label class="text-sm">Tipe</label>
            <select wire:model="type" class="border rounded px-3 py-2">
                <option value="">Semua</option>
                <option value="income">Pemasukan</option>
                <option value="expense">Pengeluaran</option>
            </select>
        </div>
        <div>
            <label class="text-sm">Dari</label>
            <input type="date" wire:model="date_from" class="border rounded px-3 py-2">
        </div>
        <div>
            <label class="text-sm">Sampai</label>
            <input type="date" wire:model="date_to" class="border rounded px-3 py-2">
        </div>
       <a href="{{ route('app.finance.create') }}" class="ml-auto bg-blue-600 text-white px-4 py-2 rounded">
    + Tambah
</a>

    </div>

    <div class="bg-white border rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Tanggal</th>
                <th class="p-3 text-left">Judul</th>
                <th class="p-3 text-left">Kategori</th>
                <th class="p-3 text-right">Jumlah</th>
                <th class="p-3 text-center">Tipe</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($records as $r)
                <tr class="border-t">
                    <td class="p-3">{{ $r->transacted_at->format('Y-m-d') }}</td>
                    <td class="p-3">
                        <a class="text-blue-600 underline" href="{{ route('app.finance.detail', $r) }}">{{ $r->title }}</a>
                    </td>
                    <td class="p-3">{{ $r->category }}</td>
                    <td class="p-3 text-right">{{ number_format($r->amount,2,',','.') }}</td>
                    <td class="p-3 text-center">
                        <span class="px-2 py-1 rounded text-white {{ $r->type=='income' ? 'bg-green-600' : 'bg-rose-600' }}">
                            {{ ucfirst($r->type) }}
                        </span>
                    </td>
                    <td class="p-3 text-center">
                        <a href="{{ route('app.finance.detail', $r) }}?mode=edit" class="text-blue-600">Edit</a>
                        <span class="px-1">·</span>
                        <button wire:click="askDelete({{ $r->id }})" class="text-rose-600">Hapus</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="p-3 border-t">
            {{ $records->links() }}
        </div>
    </div>

    {{-- SweetAlert hooks --}}
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('swal:confirm-delete', () => {
                    Swal.fire({
                        title: 'Hapus data?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal'
                    }).then((r) => { if (r.isConfirmed) Livewire.dispatch('swalConfirmedDelete') })
                });

                Livewire.on('swal:toast', ({type, message}) => {
                    Swal.fire({toast:true, position:'top-end', timer:1800, showConfirmButton:false, icon:type, title:message});
                });
            });
        </script>
    @endpush
</div>
