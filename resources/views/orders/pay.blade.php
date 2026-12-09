<x-layouts.app :title="'Pembayaran #' . $order->order_number . ' | Cyleron'">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6">
        <div class="studio-sheet p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-5 rule-bottom">
                <div class="space-y-1">
                    <div class="caption-copy">Nomor pesanan</div>
                    <h1 class="section-head-ink" style="font-size: var(--text-section);">{{ $order->order_number }}</h1>
                    <p class="caption-copy">
                        Metode: <strong style="color: var(--color-ink);">{{ $order->payment_method->label() }}</strong>
                    </p>
                </div>

                <div class="text-left sm:text-right space-y-2">
                    <span class="badge">{{ $order->order_status->label() }}</span>
                    <div class="font-display text-3xl num" style="color: var(--color-ink);">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            @if ($order->payment_method->value === 'cod')
                <div class="p-5 space-y-2" style="background: var(--color-status-done-bg); color: var(--color-status-done-ink); border-radius: var(--radius-card);">
                    <div class="font-display text-lg">Pesanan COD Anda sedang diproses</div>
                    <p class="text-sm">
                        Siapkan uang tunai sebesar <strong class="num">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong> untuk dibayarkan langsung kepada kurir {{ strtoupper($order->courier) }} saat paket tiba.
                    </p>
                </div>
            @elseif ($order->payment_status->value === 'paid')
                <div class="p-5" style="background: var(--color-status-done-bg); color: var(--color-status-done-ink); border-radius: var(--radius-card);">
                    <div class="font-display text-lg">Pembayaran lunas</div>
                    <p class="text-sm mt-1">Terima kasih, pembayaran Anda telah diterima dan pesanan sedang diproses.</p>
                </div>
            @elseif ($order->payment_method->value === 'midtrans')
                @if ($order->expires_at)
                    <div class="p-3.5 text-xs font-medium" style="background: var(--color-status-pending-bg); color: var(--color-status-pending-ink); border-radius: var(--radius-card);">
                        Selesaikan pembayaran sebelum {{ $order->expires_at->format('d M Y, H:i') }} WIB agar pesanan tidak otomatis dibatalkan.
                    </div>
                @endif

                @if ($midtransClientKey !== '' && $order->payment?->snap_token && ! str_starts_with($order->payment->snap_token, 'SIM-SNAP-'))
                    <div class="space-y-4">
                        <p class="text-sm muted-copy">Klik tombol di bawah untuk membuka jendela Midtrans (QRIS, Virtual Account, GoPay, DANA, OVO).</p>
                        <button id="pay-button" type="button" class="btn btn--primary w-full">
                            Bayar via Midtrans sekarang
                        </button>
                    </div>
                    <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
                    <script>
                        document.getElementById('pay-button').addEventListener('click', function () {
                            window.snap.pay(@js($order->payment->snap_token), {
                                onSuccess: function () { window.location.href = @js(route('account.orders.show', $order->order_number)); },
                                onPending: function () { window.location.reload(); },
                                onError: function () { alert('Pembayaran gagal, silakan coba lagi.'); }
                            });
                        });
                    </script>
                @else
                    {{-- Midtrans Sandbox / Local Simulation --}}
                    <div class="proof-ink p-5 sm:p-6 space-y-4" style="border-radius: var(--radius-card);">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="text-xs" style="color: var(--color-paper-3);">Midtrans Sandbox Mode</div>
                                <h2 class="font-display text-xl" style="color: var(--color-paper);">Pembayaran QRIS, Virtual Account, dan E-Wallet</h2>
                            </div>
                            <span class="badge num">{{ $order->payment?->snap_token }}</span>
                        </div>

                        <div class="p-4 flex flex-col sm:flex-row items-center gap-5" style="background: var(--color-paper-hi); color: var(--color-ink); border-radius: var(--radius-card);">
                            <div class="w-28 h-28 p-2 flex items-center justify-center shrink-0" style="border: var(--rule-hair) solid var(--color-ink); border-radius: var(--radius-card);">
                                <svg viewBox="0 0 100 100" class="w-full h-full" aria-hidden="true">
                                    <rect width="100" height="100" fill="currentColor" opacity="0.04"/>
                                    <rect x="6" y="6" width="28" height="28" fill="currentColor"/><rect x="12" y="12" width="16" height="16" fill="white"/><rect x="16" y="16" width="8" height="8" fill="currentColor"/>
                                    <rect x="66" y="6" width="28" height="28" fill="currentColor"/><rect x="72" y="12" width="16" height="16" fill="white"/><rect x="76" y="16" width="8" height="8" fill="currentColor"/>
                                    <rect x="6" y="66" width="28" height="28" fill="currentColor"/><rect x="12" y="72" width="16" height="16" fill="white"/><rect x="16" y="76" width="8" height="8" fill="currentColor"/>
                                    <rect x="42" y="12" width="14" height="14" fill="currentColor"/>
                                    <rect x="42" y="42" width="18" height="18" fill="currentColor"/>
                                    <rect x="66" y="42" width="26" height="12" fill="currentColor"/>
                                    <rect x="42" y="68" width="22" height="24" fill="currentColor"/>
                                    <rect x="72" y="66" width="20" height="26" fill="currentColor"/>
                                </svg>
                            </div>
                            <div class="space-y-1.5 text-sm">
                                <div class="font-medium">Pindai QRIS atau pilih simulasi lokal</div>
                                <p class="caption-copy">
                                    MIDTRANS_SERVER_KEY belum diisi di .env, sehingga simulasi webhook lokal aktif untuk pengujian alur otomatis.
                                </p>
                                <div class="caption-copy num">Nomor VA Demo BCA: 8801{{ substr(preg_replace('/\D/', '', $order->order_number), -8) }}</div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <form method="POST" action="{{ route('orders.simulate', $order->order_number) }}">
                                @csrf
                                <input type="hidden" name="action" value="settle">
                                <input type="hidden" name="channel" value="qris">
                                <button type="submit" class="btn btn--primary">
                                    Simulasikan pembayaran berhasil (QRIS)
                                </button>
                            </form>
                            <form method="POST" action="{{ route('orders.simulate', $order->order_number) }}">
                                @csrf
                                <input type="hidden" name="action" value="expire">
                                <button type="submit" class="btn btn--quiet">
                                    Simulasikan kedaluwarsa
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @else
                {{-- Manual Bank Transfer --}}
                <div class="space-y-4">
                    <div class="text-sm font-medium" style="color: var(--color-ink);">Transfer ke salah satu rekening resmi Cyleron:</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach ($banks as $bank)
                            <div class="p-4 studio-well">
                                <div class="font-display text-lg" style="color: var(--color-ink);">{{ $bank['bank'] }}</div>
                                <div class="font-medium text-sm num mt-1" style="color: var(--color-ink);">{{ $bank['account_number'] }}</div>
                                <div class="caption-copy mt-0.5">a.n. {{ $bank['account_name'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('orders.proof', $order->order_number) }}" enctype="multipart/form-data" class="p-5 studio-well space-y-3">
                        @csrf
                        <div class="font-medium text-sm" style="color: var(--color-ink);">Unggah bukti transfer</div>
                        @if ($errors->any())
                            <div class="text-xs text-error">{{ $errors->first() }}</div>
                        @endif
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium muted-copy mb-1">Bank pengirim</label>
                                <select name="bank_name" class="field field--sm">
                                    <option value="BCA">BCA</option>
                                    <option value="BRI">BRI</option>
                                    <option value="Mandiri">Mandiri</option>
                                    <option value="Bank Lainnya">Bank lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium muted-copy mb-1">Foto bukti transfer (maksimal 2 MB)</label>
                                <input type="file" name="proof_image" accept="image/*" required class="w-full text-xs muted-copy">
                            </div>
                        </div>
                        <button type="submit" class="btn btn--primary">
                            Kirim bukti pembayaran
                        </button>
                    </form>
                </div>
            @endif

            <div class="pt-4 rule-top flex flex-wrap items-center justify-between gap-3 text-sm">
                <a href="{{ route('account.orders.show', $order->order_number) }}" class="nav-link">
                    Lihat detail dan lacak pesanan
                </a>
                <a href="{{ route('catalog.index') }}" class="nav-link">
                    Kembali belanja
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
