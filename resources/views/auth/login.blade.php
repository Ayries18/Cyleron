<x-layouts.app title="Masuk | Cyleron">
    <div class="max-w-md mx-auto px-4 py-12 sm:py-16">
        <div class="studio-sheet crop p-6 sm:p-8 space-y-6">
            <div class="space-y-1.5">
                <h1 class="section-head-ink" style="font-size: var(--text-section);">Masuk akun Cyleron</h1>
                <p class="text-sm muted-copy">Masuk untuk checkout lebih cepat dan pantau pengiriman pesanan Anda.</p>
            </div>

            @if ($errors->any())
                <div class="p-3.5 text-xs" style="background: var(--color-status-cancel-bg); color: var(--color-status-cancel-ink); border-radius: var(--radius-card);">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="nama@email.com"
                        class="field"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="Password Anda"
                        class="field"
                    >
                </div>

                <label class="flex items-center gap-2 text-sm muted-copy">
                    <input type="checkbox" name="remember" class="w-4 h-4">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn btn--primary w-full">
                    Masuk sekarang
                </button>
            </form>

            <div class="flex items-center gap-3 caption-copy">
                <div class="flex-1 rule-top"></div>
                <span>atau</span>
                <div class="flex-1 rule-top"></div>
            </div>

            <a href="{{ route('auth.google') }}" class="btn btn--quiet w-full">
                Lanjutkan dengan Google
            </a>

            <p class="text-center text-sm muted-copy">
                Belum punya akun?
                <a href="{{ route('register') }}" class="underline font-medium" style="color: var(--color-ink);">Daftar gratis</a>
            </p>

            <div class="p-4 studio-well text-xs muted-copy space-y-1">
                <div class="font-medium" style="color: var(--color-ink);">Akun demo lokal</div>
                <div>Pelanggan: aris@cyleron.id (Customer123!)</div>
                <div>Admin toko: admin@cyleron.id (AdminCyleron123!)</div>
            </div>
        </div>
    </div>
</x-layouts.app>
