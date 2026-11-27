<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label {{ $order->order_number }} | Lette Little</title>
    <style>
        @page { size: 100mm 150mm; margin: 6mm; }
        * { box-sizing: border-box; }
        body { margin: 0; font: 12px/1.5 system-ui, sans-serif; color: #161616; }
        main { max-width: 100mm; margin: 20px auto; padding: 16px; border: 1px solid #333; overflow-wrap: anywhere; }
        h1 { font-size: 20px; margin: 0; }
        h2 { font-size: 12px; margin: 16px 0 4px; }
        p { margin: 0; }
        .tracking { font-size: 22px; font-weight: 700; padding: 12px 0; border-block: 2px solid #161616; margin-top: 12px; }
        ul { margin: 4px 0; padding-left: 18px; }
        .hint { max-width: 100mm; margin: 20px auto; padding-inline: 16px; }
        @media print { main { margin: 0; padding: 0; border: 0; } .hint { display: none; } }
    </style>
</head>
<body>
    <p class="hint">Cetak melalui menu browser atau tekan Ctrl+P. Ukuran kertas: 100 × 150 mm.</p>
    <main>
        <header><h1>Lette Little</h1><p>{{ $order->order_number }}</p></header>
        <p class="tracking">{{ $order->courier }}<br>{{ $order->tracking_number }}</p>
        <h2>Penerima</h2>
        <p><strong>{{ $order->customer->name }}</strong><br>{{ $order->customer->phone }}</p>
        <p>{{ $order->address->address_line_1 }}</p>
        @if ($order->address->address_line_2)<p>{{ $order->address->address_line_2 }}</p>@endif
        <p>{{ $order->address->city }}, {{ $order->address->province }}, {{ $order->address->postal_code }}</p>
        <h2>Pengirim</h2>
        <p>{{ config('services.biteship.origin_contact_name') ?: config('app.name') }}</p>
        <p>{{ config('services.biteship.origin_contact_phone') }}</p>
        <p>{{ config('services.biteship.origin_address') }}</p>
        <h2>Isi paket</h2>
        <ul>@foreach ($order->items as $item)<li>{{ $item->quantity }} × {{ $item->product_name }} · {{ $item->variant_size }} {{ $item->variant_color }}</li>@endforeach</ul>
    </main>
</body>
</html>
