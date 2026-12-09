<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PromoReviewUserController extends Controller
{
    public function promos(): View
    {
        $promos = Promo::latest()->get();

        return view('admin.promos.index', compact('promos'));
    }

    public function storePromo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:promos,code'],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:percentage,fixed,free_shipping,buy_2_get_1'],
            'value' => ['required', 'integer', 'min:0'],
            'min_purchase' => ['required', 'integer', 'min:0'],
            'max_discount' => ['nullable', 'integer', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
        ]);

        Promo::create([
            'code' => strtoupper(trim($validated['code'])),
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'value' => (int) $validated['value'],
            'min_purchase' => (int) $validated['min_purchase'],
            'max_discount' => $validated['max_discount'] ? (int) $validated['max_discount'] : null,
            'usage_limit' => $validated['usage_limit'] ? (int) $validated['usage_limit'] : null,
            'starts_at' => $validated['starts_at'] ?? now(),
            'ends_at' => $validated['ends_at'] ?? now()->addMonths(3),
            'is_active' => true,
        ]);

        return back()->with('success', 'Kode promo berhasil dibuat.');
    }

    public function togglePromo(Promo $promo): RedirectResponse
    {
        $promo->update(['is_active' => ! $promo->is_active]);

        return back()->with('success', 'Status promo diperbarui.');
    }

    public function destroyPromo(Promo $promo): RedirectResponse
    {
        $promo->delete();

        return back()->with('success', 'Promo dihapus.');
    }

    public function reviews(): View
    {
        $reviews = Review::query()
            ->with(['user', 'product', 'order'])
            ->latest()
            ->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function replyReview(Request $request, Review $review): RedirectResponse
    {
        $validated = $request->validate([
            'admin_reply' => ['required', 'string', 'max:1000'],
        ]);

        $review->update([
            'admin_reply' => strip_tags($validated['admin_reply']),
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan ulasan berhasil disimpan.');
    }

    public function toggleHideReview(Review $review): RedirectResponse
    {
        $review->update(['is_hidden' => ! $review->is_hidden]);

        return back()->with('success', 'Visibilitas ulasan diperbarui.');
    }

    public function users(): View
    {
        $users = User::withCount('orders')->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function toggleUserRole(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $newRole = $user->isAdmin() ? UserRole::Customer : UserRole::Admin;
        $user->forceFill(['role' => $newRole])->save();

        return back()->with('success', "Peran {$user->name} diubah menjadi {$newRole->label()}.");
    }
}
