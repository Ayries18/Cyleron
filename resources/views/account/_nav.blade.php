<div class="flex flex-wrap items-center gap-2 pb-5 mb-6 rule-bottom">
    <a href="{{ route('account.profile') }}" class="btn btn--sm {{ request()->routeIs('account.profile') ? '' : 'btn--quiet' }}">
        Profil dan password
    </a>
    <a href="{{ route('account.addresses') }}" class="btn btn--sm {{ request()->routeIs('account.addresses') ? '' : 'btn--quiet' }}">
        Alamat tersimpan
    </a>
    <a href="{{ route('account.orders') }}" class="btn btn--sm {{ request()->routeIs('account.orders*') ? '' : 'btn--quiet' }}">
        Riwayat pesanan
    </a>
    <a href="{{ route('account.wishlist') }}" class="btn btn--sm {{ request()->routeIs('account.wishlist') ? '' : 'btn--quiet' }}">
        Wishlist
    </a>
    <form method="POST" action="{{ route('logout') }}" class="ml-auto">
        @csrf
        <button type="submit" class="btn btn--quiet btn--sm text-error">
            Keluar akun
        </button>
    </form>
</div>
