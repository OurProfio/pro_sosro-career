@extends('auth.admin.layouts.index')

@section('title', 'Tambah Akun User')

@section('content')
    <div class="bg-white border-b border-slate-300 px-3 py-1.5 flex items-center justify-between shrink-0 select-none">
        <div class="flex items-center gap-2 text-[11px]">
            <a href="{{ route('user.index') }}" class="text-slate-500 hover:text-blue-600 flex items-center gap-1">
                <x-icon name="users" class="w-3.5 h-3.5" />
                <span>Kelola User</span>
            </a>
            <span class="text-slate-400">/</span>
            <span class="font-bold text-slate-800">Tambah Akun User Baru</span>
        </div>

        <a href="{{ route('user.index') }}"
            class="px-2 py-0.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded text-[10px] font-semibold flex items-center gap-1 transition-colors hover:cursor-pointer">
            <x-icon name="arrow-left" class="w-3 h-3" /> Kembali ke Daftar
        </a>
    </div>

    <div class="flex-1 p-3 overflow-y-auto">
        <div class="max-w-4xl mx-auto bg-white border border-slate-300 rounded shadow-sm overflow-hidden">
            <div class="bg-slate-800 text-white px-3 py-2 border-b border-slate-700 flex items-center gap-2">
                <x-icon name="user-plus" class="w-4 h-4 text-blue-400" />
                <h1 class="font-bold text-xs tracking-wide">FORMULIR REGISTRASI AKUN USER BARU</h1>
            </div>

            <form action="{{ route('user.store') }}" method="POST" class="p-4 space-y-4">
                @csrf

                <div class="space-y-3">
                    <div class="border-b border-slate-200 pb-1 flex items-center justify-between">
                        <span class="font-bold text-[11px] text-slate-700 uppercase tracking-tight font-mono">
                            Informasi Akun & Kredensial
                        </span>
                        <span class="text-xs text-rose-600 font-medium">* Wajib Diisi</span>
                    </div>

                    <div class="grid grid-cols-1 gap-2 text-[11px]">
                        <div class="grid grid-cols-1 sm:grid-cols-4 items-center gap-2">
                            <label for="email" class="font-semibold text-slate-700 sm:text-right">
                                Alamat Email <span class="text-rose-600">*</span>
                            </label>
                            <div class="sm:col-span-3">
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    placeholder="contoh: user@perusahaan.com"
                                    class="w-full px-2 py-1 bg-slate-50 border border-slate-300 rounded text-[11px] font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 @error('email') border-rose-500 @enderror"
                                    required>
                                @error('email')
                                    <x-input-error :message="$message" />
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-4 items-center gap-2">
                            <label for="password" class="font-semibold text-slate-700 sm:text-right">
                                Password <span class="text-rose-600">*</span>
                            </label>
                            <div class="sm:col-span-3">
                                <div class="relative">
                                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter..."
                                        class="w-full px-2 pr-9 py-1 bg-slate-50 border border-slate-300 rounded text-[11px] font-mono text-slate-900 focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 @error('password') border-rose-500 @enderror"
                                        required>
                                    <x-password-toggle target="password" class="px-2" />
                                </div>
                                @error('password')
                                    <x-input-error :message="$message" />
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
                    <a href="{{ route('user.index') }}"
                        class="px-3 py-1 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded text-[11px] font-semibold transition-colors hover:cursor-pointer">
                        Batal
                    </a>
                    <button type="reset"
                        class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-300 rounded text-[11px] font-semibold transition-colors hover:cursor-pointer">
                        Reset Form
                    </button>
                    <button type="submit"
                        class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-[11px] font-semibold flex items-center gap-1 shadow-sm transition-colors hover:cursor-pointer">
                        <x-icon name="save" class="w-3.5 h-3.5" /> Simpan Akun User
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
