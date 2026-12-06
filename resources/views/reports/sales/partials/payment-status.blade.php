@if ($sale->order)
    @if ($sale->order->payment)
        {{ $sale->order->payment->methodLabel() }}
        <br>
        {{ $sale->order->payment->statusLabel() }}
    @else
        Belum Tercatat
    @endif
@elseif ($sale->directPayment)
    Tunai
    <br>
    Lunas
@elseif ((string) $sale->total_amount === '0.00')
    Tidak Memerlukan Pembayaran
@else
    Belum Tercatat
@endif
