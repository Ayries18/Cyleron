<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    /**
     * @return Collection<int, CartItem>
     */
    public function getItems(?User $user = null): Collection
    {
        $user ??= Auth::user();

        $query = CartItem::query()->with(['product.images', 'variant']);

        if ($user) {
            $query->where('user_id', $user->id);
        } else {
            $query->whereNull('user_id')->where('session_id', session()->getId());
        }

        return $query->get()->filter(
            fn (CartItem $item): bool => $item->product !== null && $item->variant !== null && $item->product->is_active
        )->values();
    }

    public function addItem(ProductVariant $variant, int $quantity = 1, ?User $user = null): CartItem
    {
        $user ??= Auth::user();
        $quantity = max(1, $quantity);

        if ($variant->stock <= 0) {
            throw new \InvalidArgumentException('Stok varian produk ini sedang habis.');
        }

        $attributes = $user
            ? ['user_id' => $user->id, 'variant_id' => $variant->id]
            : ['user_id' => null, 'session_id' => session()->getId(), 'variant_id' => $variant->id];

        $existing = CartItem::query()->where($attributes)->first();
        $newQty = min($variant->stock, ($existing?->quantity ?? 0) + $quantity);

        if ($existing) {
            $existing->update(['quantity' => $newQty]);

            return $existing->fresh(['product', 'variant']);
        }

        return CartItem::create([
            'user_id' => $user?->id,
            'session_id' => $user ? null : session()->getId(),
            'product_id' => $variant->product_id,
            'variant_id' => $variant->id,
            'quantity' => $newQty,
        ]);
    }

    public function updateQuantity(int $cartItemId, int $quantity, ?User $user = null): void
    {
        $item = $this->findOwnedItem($cartItemId, $user);
        if (! $item) {
            return;
        }

        if ($quantity <= 0) {
            $item->delete();

            return;
        }

        $maxStock = max(1, $item->variant?->stock ?? 1);
        $item->update(['quantity' => min($quantity, $maxStock)]);
    }

    public function removeItem(int $cartItemId, ?User $user = null): void
    {
        $item = $this->findOwnedItem($cartItemId, $user);
        $item?->delete();
    }

    public function clear(?User $user = null): void
    {
        $user ??= Auth::user();

        if ($user) {
            CartItem::where('user_id', $user->id)->delete();
        } else {
            CartItem::whereNull('user_id')->where('session_id', session()->getId())->delete();
        }
    }

    public function mergeGuestCart(User $user, string $oldSessionId): void
    {
        $guestItems = CartItem::query()
            ->whereNull('user_id')
            ->where('session_id', $oldSessionId)
            ->with('variant')
            ->get();

        foreach ($guestItems as $guestItem) {
            if (! $guestItem->variant || $guestItem->variant->stock <= 0) {
                $guestItem->delete();
                continue;
            }

            $userItem = CartItem::query()
                ->where('user_id', $user->id)
                ->where('variant_id', $guestItem->variant_id)
                ->first();

            if ($userItem) {
                $userItem->update([
                    'quantity' => min($guestItem->variant->stock, $userItem->quantity + $guestItem->quantity),
                ]);
                $guestItem->delete();
            } else {
                $guestItem->update([
                    'user_id' => $user->id,
                    'session_id' => null,
                ]);
            }
        }
    }

    public function itemCount(?User $user = null): int
    {
        return (int) $this->getItems($user)->sum('quantity');
    }

    public function subtotal(?User $user = null): int
    {
        return (int) $this->getItems($user)->sum(fn (CartItem $item): int => $item->subtotal());
    }

    public function totalWeightGrams(?User $user = null): int
    {
        return (int) $this->getItems($user)->sum(
            fn (CartItem $item): int => ($item->product?->weight_grams ?? 300) * $item->quantity
        );
    }

    private function findOwnedItem(int $cartItemId, ?User $user = null): ?CartItem
    {
        $user ??= Auth::user();

        $query = CartItem::query()->with('variant')->where('id', $cartItemId);

        if ($user) {
            $query->where('user_id', $user->id);
        } else {
            $query->whereNull('user_id')->where('session_id', session()->getId());
        }

        return $query->first();
    }
}
