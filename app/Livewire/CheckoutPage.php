<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\PaymentMethod;
use App\Models\Address;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PromoService;
use App\Services\Shipping\ShippingServiceInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Checkout | Cyleron')]
class CheckoutPage extends Component
{
    public ?int $selectedAddressId = null;

    public bool $useNewAddress = false;

    public string $recipientName = '';

    public string $phone = '';

    public string $addressLine = '';

    public int $provinceId = 0;

    public string $provinceName = '';

    public int $cityId = 0;

    public string $cityName = '';

    public string $postalCode = '';

    public bool $saveNewAddress = true;

    public array $provinces = [];

    public array $cities = [];

    public array $shippingRates = [];

    public string $selectedRateKey = '';

    public string $paymentMethod = 'midtrans';

    public string $promoCode = '';

    public string $appliedPromoCode = '';

    public string $promoLabel = '';

    public int $discountAmount = 0;

    public string $promoError = '';

    public string $notes = '';

    public string $checkoutError = '';

    public function mount(CartService $cartService, ShippingServiceInterface $shippingService): void
    {
        if ($cartService->getItems()->isEmpty()) {
            $this->redirectRoute('cart.index');

            return;
        }

        $this->provinces = $shippingService->provinces();

        $user = Auth::user();
        $addresses = $user->addresses()->orderByDesc('is_default')->get();

        if ($addresses->isNotEmpty()) {
            $default = $addresses->first();
            $this->selectSavedAddress($default->id);
        } else {
            $this->useNewAddress = true;
            $this->recipientName = $user->name;
            $this->phone = (string) ($user->phone ?? '');
        }

        $savedPromo = (string) session('checkout_promo_code', '');
        if ($savedPromo !== '') {
            $this->promoCode = $savedPromo;
            $this->applyPromo();
        }
    }

    public function selectSavedAddress(int $addressId): void
    {
        $address = Address::query()
            ->where('user_id', Auth::id())
            ->where('id', $addressId)
            ->first();

        if (! $address) {
            return;
        }

        $this->useNewAddress = false;
        $this->selectedAddressId = $address->id;
        $this->recipientName = $address->recipient_name;
        $this->phone = $address->phone;
        $this->addressLine = $address->address_line;
        $this->provinceId = $address->province_id;
        $this->provinceName = $address->province_name;
        $this->cityId = $address->city_id;
        $this->cityName = $address->city_name;
        $this->postalCode = $address->postal_code;

        $this->loadShippingRates();
    }

    public function enableNewAddress(): void
    {
        $this->useNewAddress = true;
        $this->selectedAddressId = null;
        $this->recipientName = Auth::user()->name;
        $this->phone = (string) (Auth::user()->phone ?? '');
        $this->addressLine = '';
        $this->provinceId = 0;
        $this->provinceName = '';
        $this->cityId = 0;
        $this->cityName = '';
        $this->postalCode = '';
        $this->cities = [];
        $this->shippingRates = [];
        $this->selectedRateKey = '';
    }

    public function updatedProvinceId(int $value): void
    {
        $shippingService = app(ShippingServiceInterface::class);
        $matchedProvince = collect($this->provinces)->firstWhere('province_id', $value);
        $this->provinceName = $matchedProvince['province'] ?? '';
        $this->cities = $value > 0 ? $shippingService->cities($value) : [];
        $this->cityId = 0;
        $this->cityName = '';
        $this->shippingRates = [];
        $this->selectedRateKey = '';
    }

    public function updatedCityId(int $value): void
    {
        $matchedCity = collect($this->cities)->firstWhere('city_id', $value);
        $this->cityName = $matchedCity['city_name'] ?? '';
        if ($this->postalCode === '' && ! empty($matchedCity['postal_code'])) {
            $this->postalCode = $matchedCity['postal_code'];
        }

        $this->loadShippingRates();
    }

    public function updatedSelectedRateKey(): void
    {
        if ($this->appliedPromoCode !== '') {
            $this->applyPromo();
        }
    }

    public function loadShippingRates(): void
    {
        if ($this->cityId <= 0) {
            $this->shippingRates = [];
            $this->selectedRateKey = '';

            return;
        }

        $weight = app(CartService::class)->totalWeightGrams();
        $this->shippingRates = app(ShippingServiceInterface::class)->calculateRates($this->cityId, $weight);

        if ($this->shippingRates !== []) {
            $first = $this->shippingRates[0];
            $this->selectedRateKey = $first['courier'].'|'.$first['service'];
        } else {
            $this->selectedRateKey = '';
        }

        if ($this->appliedPromoCode !== '') {
            $this->applyPromo();
        }
    }

    public function applyPromo(): void
    {
        $this->promoError = '';
        $cartService = app(CartService::class);
        $items = $cartService->getItems();

        if ($items->isEmpty()) {
            return;
        }

        try {
            $result = app(PromoService::class)->validateAndCalculate(
                $this->promoCode,
                $items,
                $cartService->subtotal(),
                $this->selectedShippingCost()
            );

            $this->appliedPromoCode = $result['promo']->code;
            $this->discountAmount = $result['discount'];
            $this->promoLabel = $result['label'];
            session(['checkout_promo_code' => $this->appliedPromoCode]);
        } catch (\InvalidArgumentException $e) {
            $this->appliedPromoCode = '';
            $this->discountAmount = 0;
            $this->promoLabel = '';
            $this->promoError = $e->getMessage();
        }
    }

    public function removePromo(): void
    {
        $this->reset(['promoCode', 'appliedPromoCode', 'promoLabel', 'discountAmount', 'promoError']);
        session()->forget('checkout_promo_code');
    }

    public function placeOrder(OrderService $orderService)
    {
        $this->checkoutError = '';

        $this->validate([
            'recipientName' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'addressLine' => ['required', 'string', 'max:500'],
            'provinceId' => ['required', 'integer', 'min:1'],
            'cityId' => ['required', 'integer', 'min:1'],
            'postalCode' => ['required', 'string', 'max:15'],
            'selectedRateKey' => ['required', 'string'],
            'paymentMethod' => ['required', 'in:midtrans,manual_transfer,cod'],
        ], [
            'provinceId.min' => 'Pilih provinsi tujuan pengiriman.',
            'cityId.min' => 'Pilih kota/kabupaten tujuan pengiriman.',
            'selectedRateKey.required' => 'Pilih layanan kurir pengiriman.',
        ]);

        [$courier, $service] = explode('|', $this->selectedRateKey) + ['', ''];

        if ($this->useNewAddress && $this->saveNewAddress) {
            Address::create([
                'user_id' => Auth::id(),
                'label' => 'Alamat Baru',
                'recipient_name' => $this->recipientName,
                'phone' => $this->phone,
                'address_line' => $this->addressLine,
                'province_id' => $this->provinceId,
                'province_name' => $this->provinceName,
                'city_id' => $this->cityId,
                'city_name' => $this->cityName,
                'postal_code' => $this->postalCode,
                'is_default' => Auth::user()->addresses()->count() === 0,
            ]);
        }

        try {
            $order = $orderService->createOrder(Auth::user(), [
                'recipient_name' => $this->recipientName,
                'phone' => $this->phone,
                'address_line' => $this->addressLine,
                'province_id' => $this->provinceId,
                'province_name' => $this->provinceName,
                'city_id' => $this->cityId,
                'city_name' => $this->cityName,
                'postal_code' => $this->postalCode,
                'courier' => $courier,
                'courier_service' => $service,
                'payment_method' => $this->paymentMethod,
                'promo_code' => $this->appliedPromoCode ?: null,
                'notes' => $this->notes ?: null,
            ]);

            session()->forget('checkout_promo_code');
            $this->dispatch('cart-updated');

            return $this->redirectRoute('orders.pay', ['orderNumber' => $order->order_number]);
        } catch (\Throwable $e) {
            $this->checkoutError = $e->getMessage();

            return null;
        }
    }

    public function selectedRate(): ?array
    {
        if ($this->selectedRateKey === '') {
            return null;
        }

        [$courier, $service] = explode('|', $this->selectedRateKey) + ['', ''];

        return collect($this->shippingRates)->first(
            fn (array $r): bool => $r['courier'] === $courier && $r['service'] === $service
        );
    }

    public function selectedShippingCost(): int
    {
        return (int) ($this->selectedRate()['cost'] ?? 0);
    }

    public function render(CartService $cartService)
    {
        $items = $cartService->getItems();
        $subtotal = $cartService->subtotal();
        $shippingCost = $this->selectedShippingCost();
        $codFee = $this->paymentMethod === PaymentMethod::Cod->value
            ? (int) config('cyleron.cod.fee', 5000)
            : 0;
        $totalAmount = max(0, $subtotal + $shippingCost + $codFee - $this->discountAmount);

        return view('livewire.checkout-page', [
            'savedAddresses' => Auth::user()->addresses()->orderByDesc('is_default')->get(),
            'items' => $items,
            'subtotal' => $subtotal,
            'totalWeight' => $cartService->totalWeightGrams(),
            'shippingCost' => $shippingCost,
            'codFee' => $codFee,
            'totalAmount' => $totalAmount,
            'codMaxTotal' => (int) config('cyleron.cod.max_total', 1500000),
        ]);
    }
}
