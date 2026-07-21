<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = [
            [
                'nama' => 'iPhone 15 Pro',
                'harga' => 18000000,
                'qty' => 1,
                'foto' => 'iphone15pro.jpg'
            ],
            [
                'nama' => 'Samsung Galaxy S24 Ultra',
                'harga' => 21000000,
                'qty' => 1,
                'foto' => 's24ultra.jpg'
            ]
        ];

        $total = collect($cart)->sum(function ($item) {
            return $item['harga'] * $item['qty'];
        });

        return view('cart.index', compact('cart', 'total'));
    }
}