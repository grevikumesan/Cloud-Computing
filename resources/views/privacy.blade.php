@extends('layouts.app')

@section('title', 'Kebijakan Privasi')

@section('content')
<article class="w-full max-w-2xl space-y-4 rounded-2xl bg-white p-6 text-sm leading-relaxed shadow-sm ring-1 ring-slate-200 sm:p-8">
    <h1 class="text-2xl font-semibold text-slate-900">Kebijakan Privasi</h1>
    <p>Website ini adalah tugas mata kuliah Cloud Computing untuk simulasi registrasi tiket konser. Tidak ada transaksi atau pembayaran sungguhan.</p>

    <h2 class="pt-2 text-base font-semibold text-slate-900">Data yang dikumpulkan</h2>
    <ul class="list-disc space-y-1 pl-5">
        <li>Saat login dengan Google: nama, alamat email, dan ID akun yang diberikan Google.</li>
        <li>Saat daftar dengan email: nama, email, dan password (password dikelola Supabase Auth dan tidak pernah disimpan oleh website ini).</li>
        <li>Saat memesan tiket: nama, email, nomor HP, kategori, dan jumlah tiket.</li>
    </ul>

    <h2 class="pt-2 text-base font-semibold text-slate-900">Penggunaan data</h2>
    <p>Data hanya dipakai untuk login, menampilkan tiket milik kamu sendiri, dan mengirim email konfirmasi registrasi. Data tidak dijual atau dibagikan ke pihak lain.</p>

    <h2 class="pt-2 text-base font-semibold text-slate-900">Penyimpanan</h2>
    <p>Akun dan data tiket disimpan di Supabase (database PostgreSQL). Setiap pengguna hanya bisa membaca tiketnya sendiri (Row Level Security).</p>

    <h2 class="pt-2 text-base font-semibold text-slate-900">Penghapusan data</h2>
    <p>Untuk menghapus akun atau data tiket, hubungi pemilik website melalui email yang tercantum di halaman persetujuan Google.</p>

    <p class="pt-2"><a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-700">← Kembali</a></p>
</article>
@endsection
