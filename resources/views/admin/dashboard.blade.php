@extends('layouts.app-admin')
@section('title', 'Dashboard')

@section('content')
<div class="p-6 space-y-6">

    {{-- HEADER --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            Dashboard Admin
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Ringkasan pengelolaan KRISI PARKIR
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-blue-100 p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Pengguna</p>
                    <h3 class="text-2xl font-bold dark:text-white">
                        {{ $total_Users }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-green-100 p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center text-xl">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Area Parkir</p>
                    <h3 class="text-2xl font-bold dark:text-white">
                        {{ $total_area }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-amber-100 p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                    <i class="fas fa-car"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Kendaraan</p>
                    <h3 class="text-2xl font-bold dark:text-white">
                        {{ $total_kendaraan }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-purple-100 p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Transaksi</p>
                    <h3 class="text-2xl font-bold dark:text-white">
                        {{ $total_transaksi }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-teal-100 p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-600 flex items-center justify-center text-xl">
                    <i class="fas fa-parking"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Parkir Aktif</p>
                    <h3 class="text-2xl font-bold dark:text-white">
                        {{ $parkir_aktif }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-rose-100 p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pendapatan Hari Ini</p>
                    <h3 class="text-xl font-bold dark:text-white">
                        Rp{{ number_format($pendapatan_hari_ini, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>


    {{-- DAFTAR AREA PARKIR --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm">

        <div class="p-5 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                <i class="fas fa-map-marker-alt text-green-500 mr-2"></i>
                Daftar Area Parkir
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Informasi kapasitas dan ketersediaan slot setiap area.
            </p>
        </div>

        <div class="p-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

            @forelse($areas ?? [] as $area)

                @php
                    $kapasitas = max(0, (int) $area->kapasitas);
                    $terisi = max(0, (int) $area->terisi);
                    $sisa = max(0, $kapasitas - $terisi);
                    $persen = $kapasitas > 0
                        ? min(100, ($terisi / $kapasitas) * 100)
                        : 0;

                    $penuh = $sisa == 0;
                    $terbatas = !$penuh && $sisa / max(1, $kapasitas) <= 0.2;
                @endphp

                <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4">

                    <div class="flex items-start justify-between gap-2 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                                <i class="fas fa-parking"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 dark:text-white">
                                    {{ $area->nama_area }}
                                </h4>
                                <p class="text-xs text-gray-500">Area parkir</p>
                            </div>
                        </div>

                        @if($penuh)
                            <span class="text-xs font-semibold bg-red-100 text-red-600 px-2 py-1 rounded-full">
                                Penuh
                            </span>
                        @elseif($terbatas)
                            <span class="text-xs font-semibold bg-amber-100 text-amber-600 px-2 py-1 rounded-full">
                                Terbatas
                            </span>
                        @else
                            <span class="text-xs font-semibold bg-green-100 text-green-600 px-2 py-1 rounded-full">
                                Tersedia
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-3 gap-2 mb-4">

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <p class="text-xs text-gray-500">Kapasitas</p>
                            <p class="text-xl font-bold text-gray-800 dark:text-white">
                                {{ $kapasitas }}
                            </p>
                        </div>

                        <div class="bg-rose-50 dark:bg-gray-700 rounded-lg p-3">
                            <p class="text-xs text-rose-500">Terisi</p>
                            <p class="text-xl font-bold text-rose-600">
                                {{ $terisi }}
                            </p>
                        </div>

                        <div class="bg-green-50 dark:bg-gray-700 rounded-lg p-3">
                            <p class="text-xs text-green-600">Kosong</p>
                            <p class="text-xl font-bold text-green-600">
                                {{ $sisa }}
                            </p>
                        </div>

                    </div>

                    <div class="flex justify-between text-xs text-gray-500 mb-2">
                        <span>Penggunaan kapasitas</span>
                        <span>{{ number_format($persen, 0) }}%</span>
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                        <div
                            class="h-2 rounded-full {{ $penuh ? 'bg-red-500' : ($terbatas ? 'bg-amber-400' : 'bg-green-500') }}"
                            style="width: {{ $persen }}%">
                        </div>
                    </div>

                    <a href="{{ route('landing.area.detail', $area->id) }}"
                       class="mt-4 block text-center text-sm font-semibold text-blue-600 hover:text-blue-800">
                        Lihat Denah &rarr;
                    </a>

                </div>

            @empty

                <div class="col-span-full text-center py-8 text-gray-500">
                    <i class="fas fa-map-marked-alt text-3xl mb-3"></i>
                    <p>Belum ada data area parkir.</p>
                </div>

            @endforelse

        </div>
    </div>


    {{-- DAFTAR KENDARAAN --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm">

        <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                    <i class="fas fa-car text-blue-500 mr-2"></i>
                    Daftar Kendaraan
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Kendaraan yang sudah terdaftar dalam sistem.
                </p>
            </div>
            <span class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                {{ $total_kendaraan }} kendaraan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700 text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">No.</th>
                        <th class="px-5 py-3 font-semibold">Nomor Polisi</th>
                        <th class="px-5 py-3 font-semibold">Jenis Kendaraan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">

                    @forelse($kendaraans ?? [] as $kendaraan)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-5 py-3 text-gray-500">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-5 py-3 font-semibold text-gray-800 dark:text-white">
                                {{ $kendaraan->nomor_polisi ?? $kendaraan->plat_nomor ?? '-' }}
                            </td>
                            <td class="px-5 py-3 text-gray-600 dark:text-gray-300">
                                {{ $kendaraan->jenis_kendaraan ?? $kendaraan->jenis ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-gray-500">
                                Belum ada data kendaraan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>


    {{-- DAFTAR PENGGUNA --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm">

        <div class="p-5 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                <i class="fas fa-users text-purple-500 mr-2"></i>
                Pengguna Terdaftar
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Daftar pengguna yang terdaftar dalam sistem.
            </p>
        </div>

        <div class="divide-y divide-gray-100 dark:divide-gray-700">

            @forelse($users ?? [] as $user)
                <div class="px-5 py-4 flex items-center gap-3">

                    <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center">
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 dark:text-white">
                            {{ $user->name ?? $user->nama ?? 'Nama tidak tersedia' }}
                        </p>
                        <p class="text-sm text-gray-500">
                            {{ $user->email ?? '-' }}
                        </p>
                    </div>

                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                        {{ $user->role ?? 'Pengguna' }}
                    </span>

                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    Belum ada data pengguna.
                </div>
            @endforelse

        </div>
    </div>


    {{-- AKSES CEPAT --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm p-5">

        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-1">
            Akses Cepat
        </h3>
        <p class="text-sm text-gray-500 mb-5">
            Pilih menu untuk menambahkan data.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">

            <a href="{{ route('admin.total_user.create') }}"
               class="flex items-center gap-3 p-4 rounded-lg bg-blue-50 hover:bg-blue-100 transition">
                <i class="fas fa-user-plus text-blue-600 text-xl"></i>
                <div>
                    <p class="font-semibold text-gray-800">Tambah Pengguna</p>
                    <p class="text-xs text-gray-500">Daftarkan pengguna</p>
                </div>
            </a>

            <a href="{{ route('admin.tarif.create') }}"
               class="flex items-center gap-3 p-4 rounded-lg bg-rose-50 hover:bg-rose-100 transition">
                <i class="fas fa-tags text-rose-600 text-xl"></i>
                <div>
                    <p class="font-semibold text-gray-800">Tambah Tarif</p>
                    <p class="text-xs text-gray-500">Atur tarif parkir</p>
                </div>
            </a>

            <a href="{{ route('admin.area_parkir.create') }}"
               class="flex items-center gap-3 p-4 rounded-lg bg-green-50 hover:bg-green-100 transition">
                <i class="fas fa-map-marker-alt text-green-600 text-xl"></i>
                <div>
                    <p class="font-semibold text-gray-800">Tambah Area</p>
                    <p class="text-xs text-gray-500">Buat area parkir</p>
                </div>
            </a>

            <a href="{{ route('admin.kendaraan.create') }}"
               class="flex items-center gap-3 p-4 rounded-lg bg-amber-50 hover:bg-amber-100 transition">
                <i class="fas fa-car text-amber-600 text-xl"></i>
                <div>
                    <p class="font-semibold text-gray-800">Tambah Kendaraan</p>
                    <p class="text-xs text-gray-500">Daftarkan kendaraan</p>
                </div>
            </a>

        </div>
    </div>

</div>
@endsection