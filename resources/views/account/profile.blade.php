<x-layouts.app title="Akun Saya — Cyleron">
    <div class="studio-shell py-8 sm:py-12">
        <h1 class="section-head-ink mb-4" style="font-size: var(--text-section);">Akun saya</h1>
        @include('account._nav')

        @if ($errors->any())
            <div class="mb-5 p-4 text-xs" style="background: var(--color-status-cancel-bg); color: var(--color-status-cancel-ink); border-radius: var(--radius-card);">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <form method="POST" action="{{ route('account.profile.update') }}" class="p-6 studio-card space-y-4">
                @csrf
                @method('PUT')
                <h2 class="font-display text-xl" style="color: var(--color-ink);">Informasi profil</h2>
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Email</label>
                    <input type="email" value="{{ $user->email }}" disabled class="field field--sm opacity-65">
                </div>
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Nama lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="field field--sm">
                </div>
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="field field--sm">
                </div>
                <button type="submit" class="btn btn--quiet">
                    Simpan profil
                </button>
            </form>

            <form method="POST" action="{{ route('account.password.update') }}" class="p-6 studio-card space-y-4">
                @csrf
                @method('PUT')
                <h2 class="font-display text-xl" style="color: var(--color-ink);">Ganti password</h2>
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Password saat ini</label>
                    <input type="password" name="current_password" required class="field field--sm">
                </div>
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Password baru</label>
                    <input type="password" name="password" required class="field field--sm">
                </div>
                <div>
                    <label class="block text-xs font-medium muted-copy mb-1">Ulangi password baru</label>
                    <input type="password" name="password_confirmation" required class="field field--sm">
                </div>
                <button type="submit" class="btn btn--primary">
                    Perbarui password
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
