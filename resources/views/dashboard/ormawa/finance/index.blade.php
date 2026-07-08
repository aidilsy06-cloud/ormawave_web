@extends('layouts.dashboard')

@section('title', 'Kelola Keuangan - ' . $ormawa->name)
@section('page-title', 'Kelola Keuangan')

@section('content')
<div class="space-y-6" x-data="{
    addModalOpen: false,
    editModalOpen: false,
    receiptModalOpen: false,
    receiptUrl: '',
    editData: {
        id: '',
        type: '',
        amount: '',
        description: '',
        transaction_date: '',
        receipt_url: ''
    },
    openEdit(transaction) {
        this.editData.id = transaction.id;
        this.editData.type = transaction.type;
        this.editData.amount = transaction.amount;
        this.editData.description = transaction.description;
        this.editData.transaction_date = transaction.transaction_date.substring(0, 10);
        this.editData.receipt_url = transaction.receipt ? '/storage/' + transaction.receipt : '';
        this.editModalOpen = true;
    },
    openReceipt(url) {
        this.receiptUrl = url;
        this.receiptModalOpen = true;
    }
}">
    <!-- Top Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black font-serif text-[#1e1e18]">Transparansi Kas & Anggaran</h2>
            <p class="text-xs font-semibold text-[#2d2d2a]/70 mt-1">Kelola arus kas masuk (pemasukan) dan keluar (pengeluaran) organisasi.</p>
        </div>
        <button @click="addModalOpen = true" class="retro-btn-primary py-2.5 px-4 text-sm cursor-pointer">
            <i data-lucide="plus" class="h-4 w-4"></i>
            <span>Tambah Transaksi</span>
        </button>
    </div>

    <!-- Financial Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Pemasukan -->
        <div class="retro-card p-6 bg-emerald-50 border-emerald-500 shadow-[4px_4px_0px_0px_#1e1e18] flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xxs font-extrabold uppercase text-emerald-600 tracking-wider">Total Pemasukan (Debit)</span>
                <h3 class="text-2xl font-black font-serif text-[#1e1e18]">Rp. {{ number_format($totalDebit, 0, ',', '.') }}</h3>
            </div>
            <div class="h-12 w-12 rounded-xl bg-emerald-100 border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                <i data-lucide="trending-up" class="h-6 w-6 text-emerald-700"></i>
            </div>
        </div>

        <!-- Pengeluaran -->
        <div class="retro-card p-6 bg-rose-50 border-rose-500 shadow-[4px_4px_0px_0px_#1e1e18] flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xxs font-extrabold uppercase text-rose-600 tracking-wider">Total Pengeluaran (Kredit)</span>
                <h3 class="text-2xl font-black font-serif text-[#1e1e18]">Rp. {{ number_format($totalCredit, 0, ',', '.') }}</h3>
            </div>
            <div class="h-12 w-12 rounded-xl bg-rose-100 border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                <i data-lucide="trending-down" class="h-6 w-6 text-rose-700"></i>
            </div>
        </div>

        <!-- Saldo Kas -->
        <div class="retro-card p-6 bg-blue-50 border-blue-500 shadow-[4px_4px_0px_0px_#1e1e18] flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xxs font-extrabold uppercase text-blue-600 tracking-wider">Saldo Kas Organisasi</span>
                <h3 class="text-2xl font-black font-serif text-[#1e1e18]">Rp. {{ number_format($balance, 0, ',', '.') }}</h3>
            </div>
            <div class="h-12 w-12 rounded-xl bg-blue-100 border-2 border-[#1e1e18] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18]">
                <i data-lucide="wallet" class="h-6 w-6 text-blue-700"></i>
            </div>
        </div>
    </div>

    <!-- Filters and Table -->
    <div class="rounded-3xl border-2 border-[#1e1e18] bg-white p-6 shadow-[6px_6px_0px_0px_#1e1e18]">
        <!-- Search and Filter Form -->
        <form method="GET" action="{{ route('ormawa.finance.index') }}" class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6 border-b border-[#1e1e18]/10 pb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 flex-grow max-w-3xl">
                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/85 uppercase tracking-wider mb-1.5">Cari Keterangan</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari deskripsi transaksi..." class="block w-full text-xs focus:outline-none">
                </div>
                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/85 uppercase tracking-wider mb-1.5">Tipe Transaksi</label>
                    <select name="type" class="block w-full text-xs focus:outline-none">
                        <option value="">Semua Transaksi</option>
                        <option value="debit" {{ request('type') === 'debit' ? 'selected' : '' }}>Pemasukan (Debit)</option>
                        <option value="credit" {{ request('type') === 'credit' ? 'selected' : '' }}>Pengeluaran (Kredit)</option>
                    </select>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="retro-btn-primary py-2 px-4 text-xs cursor-pointer">
                    <i data-lucide="search" class="h-4 w-4"></i>
                    <span>Terapkan</span>
                </button>
                <a href="{{ route('ormawa.finance.index') }}" class="retro-btn-secondary py-2 px-4 text-xs cursor-pointer">
                    <i data-lucide="refresh-cw" class="h-4 w-4"></i>
                    <span>Reset</span>
                </a>
            </div>
        </form>

        <!-- Transactions Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#2d2d2a] border-collapse">
                <thead>
                    <tr class="border-b-2 border-[#1e1e18] text-xs font-black uppercase tracking-widest text-[#1e1e18] bg-[#fffbeb]">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Tipe</th>
                        <th class="py-3 px-4">Deskripsi/Keterangan</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4">Bukti</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e18]/10 font-semibold text-xs">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-[#fbfbf6]/50 transition-colors">
                            <td class="py-4 px-4 whitespace-nowrap">
                                {{ $transaction->transaction_date->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($transaction->type === 'debit')
                                    <span class="retro-sticker text-xxs font-extrabold capitalize retro-sticker-green">
                                        Pemasukan
                                    </span>
                                @else
                                    <span class="retro-sticker text-xxs font-extrabold capitalize retro-sticker-pink">
                                        Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 max-w-sm break-words">
                                <div class="font-bold text-[#1e1e18]">{{ $transaction->description }}</div>
                            </td>
                            <td class="py-4 px-4 font-black text-[#1e1e18]">
                                Rp. {{ number_format($transaction->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($transaction->receipt)
                                    <button @click="openReceipt('{{ asset('storage/' . $transaction->receipt) }}')" class="retro-btn-secondary py-1 px-2 text-[10px] cursor-pointer flex items-center gap-1">
                                        <i data-lucide="image" class="h-3 w-3 text-rose-500"></i>
                                        <span>Lihat Bukti</span>
                                    </button>
                                @else
                                    <span class="text-slate-400 font-bold">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Edit -->
                                    <button @click="openEdit({{ json_encode($transaction) }})" class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-white text-[#1e1e18] hover:bg-[#fbfbf6] flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer" title="Edit Transaksi">
                                        <i data-lucide="edit-3" class="h-3.5 w-3.5"></i>
                                    </button>
                                    
                                    <!-- Delete -->
                                    <form action="{{ route('ormawa.finance.destroy', $transaction->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data transaksi ini? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-8 w-8 rounded-lg border-2 border-[#1e1e18] bg-[#fff1f2] text-rose-600 hover:bg-rose-50 flex items-center justify-center shadow-[1px_1px_0px_0px_#1e1e18] transition hover:translate-y-[-1px] cursor-pointer" title="Hapus Transaksi">
                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#2d2d2a]/60">
                                <i data-lucide="wallet-cards" class="mx-auto h-12 w-12 text-[#1e1e18]/40 mb-3 animate-float"></i>
                                <h3 class="text-base font-black font-serif text-[#1e1e18] mb-1">Belum Ada Transaksi</h3>
                                <span class="text-xs font-semibold">Catatan pemasukan dan pengeluaran kas belum diinput. Silakan tambah data baru.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $transactions->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- ADD TRANSACTION MODAL -->
    <div x-show="addModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="plus-circle" class="h-5 w-5 text-rose-500"></i>
                    <span>Tambah Transaksi Baru</span>
                </h3>
                <button @click="addModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form action="{{ route('ormawa.finance.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Tipe Transaksi</label>
                    <select name="type" required class="block w-full text-sm focus:outline-none">
                        <option value="debit">Pemasukan (Debit / Kas Masuk)</option>
                        <option value="credit">Pengeluaran (Kredit / Kas Keluar)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nominal Transaksi (Rp)</label>
                    <input type="number" name="amount" min="1" required class="block w-full text-sm focus:outline-none" placeholder="e.g. 1500000">
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Tanggal Transaksi</label>
                    <input type="date" name="transaction_date" required value="{{ date('Y-m-d') }}" class="block w-full text-sm focus:outline-none">
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Deskripsi / Keterangan</label>
                    <input type="text" name="description" required class="block w-full text-sm focus:outline-none" placeholder="e.g. Dana Hibah Kemahasiswaan / Pembelian ATK">
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Bukti Transaksi / Kuitansi (Opsional)</label>
                    <input type="file" name="receipt" accept="image/*" class="block w-full focus:outline-none text-sm">
                    <p class="text-xxs text-[#2d2d2a]/60 font-semibold mt-1">Format: PNG, JPG, JPEG. Maks: 2MB.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="addModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT TRANSACTION MODAL -->
    <div x-show="editModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition>
        <div class="relative w-full max-w-md rounded-3xl border-2 border-[#1e1e18] bg-white p-6 md:p-8 shadow-[8px_8px_0px_0px_#1e1e18]">
            <div class="flex items-center justify-between border-b-2 border-[#1e1e18]/15 pb-4 mb-6">
                <h3 class="text-lg font-black font-serif text-[#1e1e18] flex items-center gap-2">
                    <i data-lucide="edit" class="h-5 w-5 text-rose-500"></i>
                    <span>Edit Data Transaksi</span>
                </h3>
                <button @click="editModalOpen = false" class="text-[#1e1e18] hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form :action="'/dashboard/ormawa/finance/' + editData.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Tipe Transaksi</label>
                    <select name="type" required x-model="editData.type" class="block w-full text-sm focus:outline-none">
                        <option value="debit">Pemasukan (Debit / Kas Masuk)</option>
                        <option value="credit">Pengeluaran (Kredit / Kas Keluar)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Nominal Transaksi (Rp)</label>
                    <input type="number" name="amount" min="1" required x-model="editData.amount" class="block w-full text-sm focus:outline-none">
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Tanggal Transaksi</label>
                    <input type="date" name="transaction_date" required x-model="editData.transaction_date" class="block w-full text-sm focus:outline-none">
                </div>

                <div>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Deskripsi / Keterangan</label>
                    <input type="text" name="description" required x-model="editData.description" class="block w-full text-sm focus:outline-none">
                </div>

                <div class="space-y-2">
                    <template x-if="editData.receipt_url">
                        <div class="flex items-center gap-3 py-1">
                            <div class="h-10 w-10 rounded-lg overflow-hidden border border-[#1e1e18] flex-shrink-0">
                                <img :src="editData.receipt_url" class="h-full w-full object-cover">
                            </div>
                            <span class="text-xxs font-bold text-slate-400">Ada bukti transaksi. Unggah baru untuk mengganti.</span>
                        </div>
                    </template>
                    <label class="block text-xxs font-extrabold text-[#1e1e18]/80 uppercase tracking-widest mb-1.5">Bukti Transaksi Baru (Opsional)</label>
                    <input type="file" name="receipt" accept="image/*" class="block w-full focus:outline-none text-sm">
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t-2 border-[#1e1e18]/15">
                    <button type="button" @click="editModalOpen = false" class="retro-btn-secondary py-2! px-4! text-sm! cursor-pointer">Batal</button>
                    <button type="submit" class="retro-btn-primary py-2! px-4! text-sm! cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- LIGHTBOX / RECEIPT MODAL -->
    <div x-show="receiptModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1e1e18]/60 backdrop-blur-sm"
        x-transition
        @click="receiptModalOpen = false">
        <div class="relative max-w-xl w-full bg-white rounded-3xl border-2 border-[#1e1e18] p-4 shadow-[8px_8px_0px_0px_#1e1e18] overflow-hidden" @click.stop>
            <div class="flex justify-between items-center pb-2 border-b border-slate-100 mb-3">
                <span class="text-xs font-black uppercase text-slate-400">Bukti Lampiran Transaksi</span>
                <button @click="receiptModalOpen = false" class="text-slate-500 hover:text-rose-500">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <div class="overflow-y-auto max-h-[70vh] flex items-center justify-center bg-slate-50 border border-slate-200 rounded-xl p-2">
                <img :src="receiptUrl" class="max-w-full max-h-[60vh] object-contain rounded-lg shadow-sm">
            </div>
        </div>
    </div>
</div>
@endsection
