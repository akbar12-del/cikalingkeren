@extends('layouts.app')

@section('title', 'Backup & Import Database')
@section('page-title', 'Backup & Import Database')

@section('content')
<div class="space-y-6" x-data="{
    showUploadRestoreModal: false,
    showHistoryRestoreModal: false,
    historyRestoreRoute: '',
    historyRestoreFile: '',
    confirmUsername: ''
}">

    <!-- Page Header -->
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Backup & Import Database</h1>
        <p class="text-sm text-slate-500 mt-1">
            Ekspor data toko Anda ke dalam file Excel untuk cadangan, atau lakukan pemulihan (restore) database dari file Excel cadangan.
        </p>
    </div>

    <!-- Error/Validation list if any -->
    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm space-y-1">
            @foreach($errors->all() as $err)
                <p class="font-medium">• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- Info Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1: Total Backup -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex items-center gap-4">
            <div class="p-3 bg-green-50 text-green-700 rounded-xl">
                <!-- Archive icon -->
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
            </div>
            <div>
                <span class="block text-slate-500 text-sm font-medium">Total Backup Terbuat</span>
                <span class="text-2xl font-bold text-slate-900">{{ $backups->count() }}</span>
            </div>
        </div>

        <!-- Card 2: Last Backup Date -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex items-center gap-4">
            <div class="p-3 bg-blue-50 text-blue-700 rounded-xl">
                <!-- Clock icon -->
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div>
                <span class="block text-slate-500 text-sm font-medium">Terakhir Backup</span>
                <span class="text-lg font-bold text-slate-900">
                    {{ $backups->where('status', 'Success')->first() ? $backups->where('status', 'Success')->first()->backup_date : 'Belum Pernah' }}
                </span>
            </div>
        </div>

        <!-- Card 3: Storage Size -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex items-center gap-4">
            <div class="p-3 bg-amber-50 text-amber-700 rounded-xl">
                <!-- Hard drive icon -->
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75" />
                </svg>
            </div>
            <div>
                <span class="block text-slate-500 text-sm font-medium">Ukuran Storage</span>
                <span class="text-2xl font-bold text-slate-900">
                    @php
                        $units = ['B', 'KB', 'MB', 'GB'];
                        $bytes = max($totalSize, 0);
                        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
                        $pow = min($pow, count($units) - 1);
                        $bytes /= pow(1024, $pow);
                        echo round($bytes, 2) . ' ' . $units[$pow];
                    @endphp
                </span>
            </div>
        </div>
    </div>

    <!-- Action Section: Create Backup & Upload Restore -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Create Backup Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between h-full">
            <div>
                <h2 class="text-xl font-bold text-slate-900 mb-2">Buat Backup Database (Excel)</h2>
                <p class="text-slate-500 text-base leading-relaxed mb-6">
                    Sistem akan mengumpulkan data seluruh tabel penting toko (kategori, rak, produk, transaksi, riwayat harga, dll) dan menyusunnya dalam satu file Excel (.xlsx). File ini akan otomatis diunduh dan disimpan ke riwayat server lokal Anda.
                </p>
            </div>
            <form action="{{ route('backup.create') }}" method="POST">
                @csrf
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white min-h-[44px] px-5 py-2.5 rounded-lg font-medium text-base flex items-center justify-center gap-2 cursor-pointer w-full md:w-auto shadow-sm transition-colors">
                    <!-- download icon -->
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Buat & Unduh Backup Baru</span>
                </button>
            </form>
        </div>

        <!-- Upload & Restore Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between h-full">
            <div>
                <h2 class="text-xl font-bold text-slate-900 mb-2">Unggah & Restore Database</h2>
                <p class="text-slate-500 text-base leading-relaxed mb-6">
                    Pulihkan database toko Anda menggunakan file Excel (.xlsx) cadangan yang valid. 
                    <span class="text-red-600 font-semibold block mt-1">Peringatan: Seluruh data database saat ini akan dikosongkan dan digantikan dengan data yang ada di dalam file Excel tersebut!</span>
                </p>
            </div>
            <div>
                <button type="button" @click="showUploadRestoreModal = true" class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 min-h-[44px] px-5 py-2.5 rounded-lg font-medium text-base flex items-center justify-center gap-2 cursor-pointer w-full md:w-auto transition-colors">
                    <!-- upload icon -->
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 9 9m-9-9v12" />
                    </svg>
                    <span>Unggah File Excel Backup</span>
                </button>
            </div>
        </div>
    </div>

    <!-- History Backups Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-900">Riwayat File Backup di Server</h2>
            <p class="text-sm text-slate-500 mt-1">Daftar file backup fisik yang tersimpan di disk lokal server Anda saat ini.</p>
        </div>

        @if($backups->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-700 text-sm font-semibold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Waktu Backup</th>
                            <th class="px-6 py-4">Nama File / Lokasi</th>
                            <th class="px-6 py-4">Ukuran</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-slate-700 text-base">
                        @foreach($backups as $backup)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-900">
                                    {{ $backup->backup_date }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($backup->file_path)
                                        <span class="font-mono text-sm block text-slate-800">{{ basename($backup->file_path) }}</span>
                                    @endif
                                    <span class="text-xs text-slate-400 block">{{ $backup->backup_location }}</span>
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-600 text-sm">
                                    @if($backup->file_path && Storage::disk('local')->exists($backup->file_path))
                                        @php
                                            $size = Storage::disk('local')->size($backup->file_path);
                                            $units = ['B', 'KB', 'MB', 'GB'];
                                            $pow = floor(($size ? log($size) : 0) / log(1024));
                                            $pow = min($pow, count($units) - 1);
                                            $size /= pow(1024, $pow);
                                            echo round($size, 2) . ' ' . $units[$pow];
                                        @endphp
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if(str_contains(strtolower($backup->status), 'success'))
                                        <span class="bg-green-100 text-green-700 text-sm font-medium rounded-full px-3 py-1 select-none">Berhasil</span>
                                    @elseif(str_contains(strtolower($backup->status), 'failed'))
                                        <span class="bg-red-100 text-red-700 text-sm font-medium rounded-full px-3 py-1 select-none" title="{{ $backup->status }}">Gagal</span>
                                    @else
                                        <span class="bg-slate-100 text-slate-600 text-sm font-medium rounded-full px-3 py-1 select-none">{{ $backup->status }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        @if($backup->file_path && Storage::disk('local')->exists($backup->file_path))
                                            <!-- Download Button -->
                                            <a href="{{ route('backup.download', $backup->backup_id) }}" title="Unduh File" class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 p-2 rounded-lg transition-colors cursor-pointer inline-flex items-center">
                                                <!-- download icon -->
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                </svg>
                                            </a>

                                            <!-- Restore Button -->
                                            <button type="button" @click="historyRestoreRoute = '{{ route('backup.restore-history', $backup->backup_id) }}'; historyRestoreFile = '{{ basename($backup->file_path) }}'; showHistoryRestoreModal = true" title="Restore dari riwayat" class="bg-white border border-amber-300 hover:bg-amber-50 text-amber-700 p-2 rounded-lg transition-colors cursor-pointer inline-flex items-center">
                                                <!-- arrow-path icon -->
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                                </svg>
                                            </button>
                                        @endif

                                        <!-- Delete Button -->
                                        <form action="{{ route('backup.destroy', $backup->backup_id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus backup ini dari riwayat server?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus Backup" class="bg-white border border-red-300 hover:bg-red-50 text-red-600 p-2 rounded-lg transition-colors cursor-pointer inline-flex items-center">
                                                <!-- trash icon -->
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-16 text-center">
                <!-- empty icon -->
                <svg class="w-20 h-20 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
                <h3 class="text-lg font-bold text-slate-800">Tidak ada riwayat backup</h3>
                <p class="text-slate-500 mt-1 text-sm">Klik tombol "Buat & Unduh Backup Baru" untuk membuat cadangan database pertama Anda.</p>
            </div>
        @endif
    </div>

    <!-- Modal 1: Upload & Restore Excel -->
    <div x-show="showUploadRestoreModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display: none;"
         x-cloak>
        
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-6" @click.away="showUploadRestoreModal = false">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
                <div class="space-y-1.5 flex-1">
                    <h3 class="text-lg font-bold text-slate-900">Restore Database dari File Excel?</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Aksi ini akan menghapus permanen seluruh data database toko saat ini (produk, kategori, karyawan, rak, transaksi) dan menggantinya dengan data dari file Excel yang diunggah.
                    </p>
                </div>
            </div>

            <form action="{{ route('backup.restore') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih File Excel Backup (.xlsx, .xls)</label>
                    <input type="file" name="backup_file" required accept=".xlsx, .xls" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 cursor-pointer border border-slate-300 rounded-lg p-1 min-h-[44px]">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Ketik nama pengguna Anda untuk konfirmasi:</label>
                    <input type="text" name="confirm_username" required placeholder="Ketik '{{ auth()->user()->username }}'..." class="min-height 44px text-base w-full px-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="showUploadRestoreModal = false" class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 min-h-[38px] px-4 py-2 text-sm rounded-lg font-medium transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white min-h-[38px] px-4 py-2 text-sm rounded-lg font-medium transition-colors cursor-pointer">
                        Ya, Restore Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Restore from History -->
    <div x-show="showHistoryRestoreModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display: none;"
         x-cloak>
        
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-6" @click.away="showHistoryRestoreModal = false">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
                <div class="space-y-1.5 flex-1">
                    <h3 class="text-lg font-bold text-slate-900">Restore Database dari Riwayat?</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Anda akan memulihkan database dari file riwayat: <span class="font-bold text-slate-950 font-mono text-xs" x-text="historyRestoreFile"></span>.<br>
                        Aksi ini akan menghapus seluruh data saat ini dan menggantinya dengan data pada backup tersebut.
                    </p>
                </div>
            </div>

            <form :action="historyRestoreRoute" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Ketik nama pengguna Anda untuk konfirmasi:</label>
                    <input type="text" name="confirm_username" required placeholder="Ketik '{{ auth()->user()->username }}'..." class="min-height 44px text-base w-full px-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="showHistoryRestoreModal = false; confirmUsername = ''" class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 min-h-[38px] px-4 py-2 text-sm rounded-lg font-medium transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white min-h-[38px] px-4 py-2 text-sm rounded-lg font-medium transition-colors cursor-pointer">
                        Ya, Restore dari Riwayat
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
