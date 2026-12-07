<x-layout title="Profil">
    <x-page-header title="Profil" subtitle="Informasi akun KampusLMS Anda." />

    <div class="profile-layout">
        <x-card title="Informasi pengguna">
            <dl>
                <div class="profile-detail">
                    <dt>Nama</dt>
                    <dd>{{ $user->name }}</dd>
                </div>
                <div class="profile-detail">
                    <dt>Email</dt>
                    <dd>{{ $user->email }}</dd>
                </div>
                <div class="profile-detail">
                    <dt>Peran</dt>
                    <dd>{{ ucfirst($user->role) }}</dd>
                </div>
            </dl>
        </x-card>

        <x-card title="Pengaturan akun">
            <p class="muted">Pengaturan profil tambahan belum tersedia.</p>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="button button--secondary" type="submit">Keluar dari akun</button>
            </form>
        </x-card>
    </div>
</x-layout>
