@props(['amount' => '0.00'])

@php
    $parts = explode('.', (string) $amount, 2);

    $whole = preg_replace(
        '/\B(?=(\d{3})+(?!\d))/',
        '.',
        $parts[0]
    );

    $fraction = str_pad(
        $parts[1] ?? '',
        2,
        '0',
        STR_PAD_RIGHT
    );
@endphp

<span {{ $attributes }}>
    Rp {{ $whole }},{{ $fraction }}
</span>
