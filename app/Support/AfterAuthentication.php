<?php

namespace App\Support;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AfterAuthentication
{
    public static function redirect(Request $request): RedirectResponse
    {
        $intended = $request->session()->pull('url.intended');

        $user = $request->user();

        if (
            !$user ||
            !$user->hasRole('customer') ||
            !$user->can('view orders') ||
            !is_string($intended)
        ) {
            return redirect('/');
        }

        $path = parse_url($intended, PHP_URL_PATH);

        if ($path !== route('orders.create', [], false)) {
            return redirect('/');
        }

        $query = parse_url($intended, PHP_URL_QUERY);

        $parameters = [];

        if (is_string($query)) {
            parse_str($query, $parameters);
        }

        if (!array_key_exists('product_id', $parameters)) {
            return redirect()->route('orders.create');
        }

        $productId = $parameters['product_id'];

        if (!is_string($productId) && !is_int($productId)) {
            return redirect('/');
        }

        $productId = filter_var(
            $productId,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                ],
            ]
        );

        if ($productId === false) {
            return redirect('/');
        }

        return redirect()->route('orders.create', [
            'product_id' => $productId,
        ]);
    }
}
