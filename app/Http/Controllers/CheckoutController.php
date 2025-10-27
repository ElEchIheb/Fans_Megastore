<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Notifications\LoyaltyReward;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        $customer = \App\Models\User::findOrFail(Auth::id());

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        DB::beginTransaction();

        try {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['quantity'] * $item['price'];
            }

            // Initialisation
            $discount = 0;
            $pointsToDeduct = 0;

            // ✅ Utilisation des points si demandé
            if ($request->has('use_points') && $customer->points >= 100) {
                $validated = Validator::make($request->all(), [
                    'points_to_use' => 'required|integer|min:100|max:' . $customer->points,
                ])->validate();

                $pointsToDeduct = $validated['points_to_use'];
                $discount = $pointsToDeduct * 0.1;

                if ($discount > $total) {
                    $pointsToDeduct = floor($total * 10); // Adapter au total max
                    $discount = $pointsToDeduct * 0.1;
                }

                $customer->decrement('points', $pointsToDeduct);
            }

            $finalTotal = max($total - $discount, 0);

            // Création commande
            $order = Order::create([
                'customer_id' => $customer->id,
                'total' => $finalTotal,
            ]);

            foreach ($cart as $productId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            // Gagner des points (1 point chaque 10 DT)
            $pointsEarned = floor($finalTotal / 10);
            $customer->increment('points', $pointsEarned);

            if ($customer->points >= 500) {
                $customer->notify(new \App\Notifications\LoyaltyReward());
            }

            session()->forget('cart');
            DB::commit();

            return redirect()->route('orders.index')->with('success',
                "Commande validée. Réduction de {$discount} DT avec {$pointsToDeduct} points. Points gagnés : {$pointsEarned}");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erreur lors du checkout : ' . $e->getMessage());
        }
    }


}
