<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Address;
use App\Models\Order;
use App\Models\Wishlist;
use App\Services\OrderService;
use App\Services\Shipping\ShippingServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function profile(): View
    {
        return view('account.profile', [
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password berhasil diganti.');
    }

    public function addresses(ShippingServiceInterface $shippingService): View
    {
        return view('account.addresses', [
            'addresses' => Auth::user()->addresses()->orderByDesc('is_default')->get(),
            'provinces' => $shippingService->provinces(),
        ]);
    }

    public function citiesByProvince(int $provinceId, ShippingServiceInterface $shippingService)
    {
        return response()->json($shippingService->cities($provinceId));
    }

    public function storeAddress(Request $request, ShippingServiceInterface $shippingService): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'address_line' => ['required', 'string', 'max:500'],
            'province_id' => ['required', 'integer', 'min:1'],
            'city_id' => ['required', 'integer', 'min:1'],
            'postal_code' => ['required', 'string', 'max:15'],
        ]);

        $province = collect($shippingService->provinces())->firstWhere('province_id', (int) $validated['province_id']);
        $city = collect($shippingService->cities((int) $validated['province_id']))->firstWhere('city_id', (int) $validated['city_id']);

        $isDefault = $request->boolean('is_default') || Auth::user()->addresses()->count() === 0;
        if ($isDefault) {
            Auth::user()->addresses()->update(['is_default' => false]);
        }

        Auth::user()->addresses()->create([
            'label' => $validated['label'],
            'recipient_name' => $validated['recipient_name'],
            'phone' => $validated['phone'],
            'address_line' => $validated['address_line'],
            'province_id' => (int) $validated['province_id'],
            'province_name' => $province['province'] ?? '',
            'city_id' => (int) $validated['city_id'],
            'city_name' => $city['city_name'] ?? '',
            'postal_code' => $validated['postal_code'],
            'is_default' => $isDefault,
        ]);

        return back()->with('success', 'Alamat baru berhasil disimpan.');
    }

    public function deleteAddress(Address $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();

        return back()->with('success', 'Alamat berhasil dihapus.');
    }

    public function orders(Request $request): View
    {
        $status = $request->string('status')->toString();

        $orders = Auth::user()->orders()
            ->with(['items.product.images'])
            ->when($status !== '' && OrderStatus::tryFrom($status), fn ($q) => $q->where('order_status', $status))
            ->latest()
            ->paginate(10);

        return view('account.orders', [
            'orders' => $orders,
            'activeStatus' => $status,
        ]);
    }

    public function showOrder(string $orderNumber, ShippingServiceInterface $shippingService): View
    {
        $order = Order::query()
            ->where('order_number', $orderNumber)
            ->with(['items.product.images', 'payment'])
            ->firstOrFail();

        Gate::authorize('view', $order);

        $tracking = $order->tracking_number
            ? $shippingService->trackWaybill($order->courier, $order->tracking_number)
            : null;

        return view('account.order-detail', [
            'order' => $order,
            'tracking' => $tracking,
        ]);
    }

    public function confirmOrder(string $orderNumber, OrderService $orderService): RedirectResponse
    {
        $order = Order::query()->where('order_number', $orderNumber)->firstOrFail();
        Gate::authorize('confirm', $order);

        if ($order->order_status !== OrderStatus::Shipped) {
            return back()->with('error', 'Pesanan hanya bisa dikonfirmasi selesai setelah dikirim.');
        }

        $orderService->confirmReceived($order);

        return back()->with('success', 'Pesanan ditandai selesai! Anda sekarang dapat menulis ulasan produk.');
    }

    public function wishlist(): View
    {
        $wishlists = Wishlist::query()
            ->where('user_id', Auth::id())
            ->with(['product.category', 'product.images', 'product.variants'])
            ->latest()
            ->get();

        return view('account.wishlist', compact('wishlists'));
    }

    public function removeWishlist(Wishlist $wishlist): RedirectResponse
    {
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }

        $wishlist->delete();

        return back()->with('success', 'Produk dihapus dari wishlist.');
    }
}
