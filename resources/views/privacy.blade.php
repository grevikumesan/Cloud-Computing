@extends('layouts.app')

@section('title', 'Kebijakan Privasi')

@section('content')
<article class="card mx-4 my-10 max-w-2xl space-y-4 p-6 leading-relaxed sm:mx-auto sm:p-10">
    <h1 class="text-3xl font-semibold tracking-tight">Kebijakan Privasi</h1>
    <p>Website ini adalah tugas mata kuliah Cloud Computing untuk simulasi registrasi tiket konser. Tidak ada transaksi atau pembayaran sungguhan.</p>

    <h2 class="pt-3 text-lg font-semibold">Data yang dikumpulkan</h2>
    <ul class="list-disc space-y-1 pl-5 marker:text-muted-foreground">
        <li>Saat login dengan Google: nama, alamat email, dan ID akun yang diberikan Google.</li>
        <li>Saat daftar dengan email: nama, email, dan password (password dikelola Supabase Auth dan tidak pernah disimpan oleh website ini).</li>
        <li>Saat memesan tiket: nama, email, nomor HP, kategori, dan jumlah tiket.</li>
    </ul>

    <h2 class="pt-3 text-lg font-semibold">Penggunaan data</h2>
    <p>Data hanya dipakai untuk login, menampilkan tiket milik kamu sendiri, dan mengirim email konfirmasi registrasi. Data tidak dijual atau dibagikan ke pihak lain.</p>

    <h2 class="pt-3 text-lg font-semibold">Penyimpanan</h2>
    <p>Akun dan data tiket disimpan di Supabase (database PostgreSQL). Setiap pengguna hanya bisa membaca tiketnya sendiri (Row Level Security).</p>

    <h2 class="pt-3 text-lg font-semibold">Penghapusan data</h2>
    <p>Untuk menghapus akun atau data tiket, hubungi pemilik website melalui email yang tercantum di halaman persetujuan Google.</p>

    <p class="pt-2"><a href="{{ route('login') }}" class="font-medium text-primary underline-offset-4 hover:underline">Kembali ke halaman masuk</a></p>
</article>
@endsection
