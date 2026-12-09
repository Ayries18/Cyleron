<x-layouts.admin title="Kelola Pengguna — Cyleron" heading="Pengguna dan Admin">
    <div class="studio-card overflow-x-auto">
        <table class="studio-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email dan HP</th>
                    <th>Pesanan</th>
                    <th>Peran</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $usr)
                    <tr>
                        <td class="font-medium" style="color: var(--color-ink);">{{ $usr->name }}</td>
                        <td>
                            <div>{{ $usr->email }}</div>
                            <div class="caption-copy num">{{ $usr->phone ?? '-' }}</div>
                        </td>
                        <td class="num">{{ $usr->orders_count }}</td>
                        <td>
                            <span class="badge {{ $usr->isAdmin() ? 'badge--accent' : '' }}">
                                {{ $usr->role->label() }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            @if ($usr->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.role', $usr) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn--quiet btn--sm">
                                        Ubah ke {{ $usr->isAdmin() ? 'Pelanggan' : 'Admin' }}
                                    </button>
                                </form>
                            @else
                                <span class="caption-copy">Akun aktif</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-layouts.admin>
