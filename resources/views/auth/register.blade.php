<x-layouts.app title="Daftar Akun | Cyleron">
    <div class="max-w-md mx-auto px-4 py-12 sm:py-16">
        <div class="studio-sheet crop p-6 sm:p-8 space-y-6">
            <div class="space-y-1.5">
                <h1 class="section-head-ink" style="font-size: var(--text-section);">Buat akun Cyleron</h1>
                <p class="text-sm muted-copy">Simpan alamat pengiriman, wishlist, dan pantau pesanan dalam satu akun.</p>
            </div>

            @if ($errors->any())
                <div class="p-3.5 text-xs space-y-1" style="background: var(--color-status-cancel-bg); color: var(--color-status-cancel-ink); border-radius: var(--radius-card);">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium mb-1">Nama lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap Anda" class="field">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="field">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium mb-1">Nomor WhatsApp / HP</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx" class="field">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1">Password (minimal 8 karakter, huruf dan angka)</label>
                    <input id="password" type="password" name="password" required class="field">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium mb-1">Konfirmasi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="field">
                </div>

                <button type="submit" class="btn btn--primary w-full">
                    Daftar sekarang
                </button>
            </form>

            <p class="text-center text-sm muted-copy">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="underline font-medium" style="color: var(--color-ink);">Masuk</a>
            </p>
        </div>
    </div>
</x-layouts.app>
