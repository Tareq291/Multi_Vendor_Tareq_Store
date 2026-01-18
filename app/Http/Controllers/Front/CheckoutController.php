<?php

namespace App\Http\Controllers\Front;

use App\Events\OrderCreated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Repositories\Cart\CartRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Intl\Countries;
use Throwable;

class CheckoutController extends Controller
{
    public function create(CartRepository $cart)
    {



        if ($cart->get()->count() == 0) {
            return redirect()->route('home');
        }

        return view('front.checkout', [
            'cart' => $cart,
            'countries' => Countries::getNames()
        ]);
    }

    public function store(Request $request, CartRepository $cart)
    {

        $request->validate([
            'addr.billing.first_name' => ['required', 'string', 'max:255'],
            'addr.billing.last_name' => ['required', 'string', 'max:255'],
            'addr.billing.email' => ['required', 'string', 'max:255'],
            'addr.billing.phone_number' => ['required', 'string', 'max:255'],
            'addr.billing.city' => ['required', 'string', 'max:255'],
        ]);

        $items = $cart->get()->groupBy('product.store_id')->all();

        DB::beginTransaction();

        try {
            foreach ($items as $store_id => $cart_items) {

                $order = Order::create([
                    'store_id' => $store_id,
                    'user_id' => Auth::id(),
                    'payment_method' => 'cod',
                ]);


                foreach ($request->post('addr') as $type => $address) {
                    $address['type'] = $type;
                    $order->addresses()->create($address);
                }
                foreach ($cart_items as $cart_item) {
                    $order->products()->attach($cart_item->product_id, [
                        'product_name' => $cart_item->product->name,
                        'price'        => $cart_item->product->price,
                        'quantity'     => $cart_item->quantity,
                        'options'      => json_encode($cart_item->options ?? []),
                    ]);
                }
               // event('order.created', $order, Auth::user());
              // event(new OrderCreated($order));
                 event(new OrderCreated($order));
            }

            $cart->empty();

            DB::commit();

            //  event(new OrderCreated($order));


        } catch (Throwable $e) {
            DB::rollback();
            throw $e;
        }
       return redirect()->route('orders.payments.create', $order->id);
    }
}
