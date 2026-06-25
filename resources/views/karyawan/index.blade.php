@extends('layouts.app')

@section('title', 'Kelola Karyawan & Absensi')
@section('page-title', 'Kelola Karyawan & Absensi')

@section('content')
<div class="space-y-6" x-data="{ 
    showDeleteModal: false, 
    deleteRoute: '', 
    employeeName: '',
    showPasswordModal: false,
    passwordRoute: '',
    targetUsername: '',
    newPassword: '',
    confirmDelete(route, name) {
        this.deleteRoute = route;
        this.employeeName = name;
        this.showDeleteModal = true;
    },
    openPasswordModal(route, username) {
        this.passwordRoute = route;
        this.targetUsername = username;
        this.newPassword = '';
        this.showPasswordModal = true;
    }
}">

    <!-- Section Header Row -->
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kelola Karyawan & Absensi</h1>
        <p class="text-sm text-slate-500 mt-1">
            Pantau kehadiran, serta tambahkan atau hapus akun akses karyawan (Kasir/Admin).
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg font-medium text-sm flex items-center gap-2">
            <svg class="w-5 h-5 shrink-0 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg font-medium text-sm flex items-center gap-2">
            <svg class="w-5 h-5 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm space-y-1">
            @foreach($errors->all() as $err)
                <p class="font-medium">• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- Two-Column Grid: Add form & Employee Table -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <!-- Left: Add Employee Form -->
        <div class="card bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Tambah Pengguna</h2>
            
            <form action="{{ route('karyawan.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="form-label text-slate-700 font-medium">Username</label>
                    <input type="text" id="username" name="username" required placeholder="Masukkan username..." class="input-field mt-1 w-full" value="{{ old('username') }}">
                </div>

                <div>
                    <label for="password" class="form-label text-slate-700 font-medium">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Masukkan password..." class="input-field mt-1 w-full">
                </div>

                <div>
                    <label for="role" class="form-label text-slate-700 font-medium">Peran / Role</label>
                    <select id="role" name="role" required class="input-field mt-1 w-full min-h-[44px] px-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
                        <option value="kasir" {{ old('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary w-full justify-center min-h-[44px] cursor-pointer mt-4">
                    Simpan Pengguna
                </button>
            </form>
        </div>

        <!-- Right: List of Employees Table -->
        <div class="lg:col-span-2 card p-0 overflow-hidden bg-white border border-slate-200 shadow-sm rounded-xl">
            <div class="p-6 border-b border-slate-100">
                <h2 class="text-xl font-bold text-slate-900">Daftar Akun Pengguna</h2>
            </div>
            
            @if($employees->count() > 0)
                <div class="overflow-x-auto">
                    <table class="table-base">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Peran</th>
                                <th>Terdaftar Pada</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $emp)
                                <tr>
                                    <td class="font-bold text-slate-900 text-base">
                                        {{ $emp->username }}
                                        @if($emp->user_id === auth()->id())
                                            <span class="ml-1.5 text-xs bg-slate-100 text-slate-500 px-2 py-0.5 rounded-md font-normal font-sans">Anda</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($emp->role === 'kasir')
                                            <span class="badge-yellow">Kasir</span>
                                        @elseif($emp->role === 'admin')
                                            <span class="bg-blue-100 text-blue-700 rounded-full px-3 py-1 text-sm font-medium">Admin</span>
                                        @elseif($emp->role === 'pemilik')
                                            <span class="badge-green">Pemilik</span>
                                        @else
                                            <span class="badge-gray">{{ ucfirst($emp->role) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-slate-500 font-mono text-sm">
                                        {{ $emp->created_at ? $emp->created_at->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="text-right">
                                        <div class="inline-flex gap-2">
                                            <!-- Ganti Password Button -->
                                            <button type="button" @click="openPasswordModal('{{ route('karyawan.change-password', $emp->user_id) }}', '{{ addslashes($emp->username) }}')" class="bg-white border border-green-300 hover:bg-green-50 text-green-700 px-3 py-1.5 text-sm min-h-[36px] rounded-lg cursor-pointer items-center inline-flex gap-1.5 font-medium transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H3.75v-2.25A1.5 1.5 0 0 0 2.25 18V15M9 9H9.008v.008H9V9Z" />
                                                </svg>
                                                <span>Ubah Password</span>
                                            </button>

                                            @if($emp->role !== 'pemilik' && $emp->user_id !== auth()->id())
                                                <button type="button" @click="confirmDelete('{{ route('karyawan.destroy', $emp->user_id) }}', '{{ addslashes($emp->username) }}')" class="btn-danger px-3 py-1.5 text-sm min-h-[36px] cursor-pointer items-center inline-flex gap-1.5">
                                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"></path>
                                                    </svg>
                                                    <span>Hapus</span>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-12 text-center">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"></path>
                    </svg>
                    <span class="text-slate-400 font-medium text-sm">Belum ada karyawan terdaftar</span>
                </div>
            @endif
        </div>

    </div>

    <!-- Attendance Section -->
    <div class="card p-0 overflow-hidden bg-white border border-slate-200 shadow-sm rounded-xl">
        <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Log Absensi Karyawan</h2>
                <p class="text-xs text-slate-400 mt-0.5">Mencatat waktu kehadiran otomatis setiap kali karyawan melakukan login</p>
            </div>
            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-lg">Absen Masuk</span>
        </div>

        @if($attendances->count() > 0)
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Peran</th>
                            <th>Jam & Tanggal Login</th>
                            <th>Rentang Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendances as $att)
                            <tr>
                                <td class="font-bold text-slate-900">
                                    {{ $att->user?->username ?? 'Dihapus' }}
                                </td>
                                <td>
                                    @if($att->user)
                                        @if($att->user->role === 'kasir')
                                            <span class="badge-yellow">Kasir</span>
                                        @elseif($att->user->role === 'admin')
                                            <span class="bg-blue-100 text-blue-700 rounded-full px-3 py-1 text-sm font-medium">Admin</span>
                                        @elseif($att->user->role === 'pemilik')
                                            <span class="badge-green">Pemilik</span>
                                        @else
                                            <span class="badge-gray">{{ ucfirst($att->user->role) }}</span>
                                        @endif
                                    @else
                                        <span class="badge-gray">-</span>
                                    @endif
                                </td>
                                <td class="font-semibold text-slate-800 font-mono text-base">
                                    {{ $att->login_at ? $att->login_at->translatedFormat('l, d F Y — H:i:s') : '-' }} WIB
                                </td>
                                <td class="text-slate-500 font-medium text-sm">
                                    {{ $att->login_at ? $att->login_at->diffForHumans() : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Attendance Pagination -->
            <div class="px-6 py-4 flex flex-col md:flex-row items-center justify-between border-t border-slate-100 bg-slate-50/50 gap-4">
                <div class="text-sm text-slate-500 font-medium">
                    Menampilkan {{ $attendances->firstItem() ?? 0 }}–{{ $attendances->lastItem() ?? 0 }} dari {{ $attendances->total() }} riwayat absen
                </div>
                <div>
                    {{ $attendances->links() }}
                </div>
            </div>
        @else
            <div class="py-16 text-center">
                <svg class="w-20 h-20 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                </svg>
                <h3 class="text-lg font-bold text-slate-800">Tidak ada riwayat absen</h3>
                <p class="text-slate-500 mt-1 text-sm">Absensi akan otomatis tercatat saat karyawan masuk/login ke dalam sistem</p>
            </div>
        @endif
    </div>

    <!-- Beautiful Delete Confirmation Modal -->
    <div x-show="showDeleteModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display: none;"
         x-cloak>
        
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-6" @click.away="showDeleteModal = false">
            
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <!-- warning SVG -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"></path>
                    </svg>
                </div>
                <div class="space-y-1.5">
                    <h3 class="text-lg font-bold text-slate-900">Hapus Akun Karyawan?</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Apakah Anda yakin ingin menghapus akun karyawan <span class="font-bold text-slate-950" x-text="employeeName"></span>? Karyawan ini tidak akan bisa login lagi ke sistem.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" @click="showDeleteModal = false" class="btn-secondary min-h-[38px] px-4 py-2 text-sm cursor-pointer">
                    Batal
                </button>
                <form :action="deleteRoute" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger bg-red-600 hover:bg-red-700 text-white min-h-[38px] px-4 py-2 text-sm cursor-pointer rounded-lg transition-colors font-medium">
                        Ya, Hapus Akun
                    </button>
                </form>
            </div>
            
        </div>
    </div>

    <!-- Beautiful Password Change Modal -->
    <div x-show="showPasswordModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display: none;"
         x-cloak>
        
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-6" @click.away="showPasswordModal = false">
            
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-green-50 text-green-700 flex items-center justify-center shrink-0">
                    <!-- key icon -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H3.75v-2.25A1.5 1.5 0 0 0 2.25 18V15M9 9H9.008v.008H9V9Z" />
                    </svg>
                </div>
                <div class="space-y-1.5 flex-1">
                    <h3 class="text-lg font-bold text-slate-900">Ubah Password Akun</h3>
                    <p class="text-sm text-slate-500">
                        Ubah kata sandi untuk pengguna <span class="font-bold text-slate-950" x-text="targetUsername"></span>.
                    </p>
                </div>
            </div>

            <form :action="passwordRoute" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="new_password" class="block text-sm font-semibold text-slate-700 mb-1">Password Baru</label>
                    <input type="password" id="new_password" name="new_password" x-model="newPassword" required placeholder="Masukkan password baru..." class="min-height 44px text-base w-full px-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="showPasswordModal = false" class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 min-h-[38px] px-4 py-2 text-sm rounded-lg font-medium transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white min-h-[38px] px-4 py-2 text-sm rounded-lg font-medium transition-colors cursor-pointer">
                        Simpan Password
                    </button>
                </div>
            </form>
            
        </div>
    </div>

</div>
@endsection
