@extends('layouts.app')
@section('title', 'Detail Pesanan '.$order->order_number)
@section('content')
<div style="margin-bottom:16px">
    <a href="{{ route('orders.index') }}" class="muted" style="text-decoration:none">← Kembali ke Riwayat Pesanan</a>
</div>

<div class="card" style="margin-bottom:20px">
    <div class="row" style="justify-content:space-between;align-items:start;flex-wrap:wrap;gap:16px">
        <div>
            <span class="eyebrow">DETAIL TRANSAKSI</span>
            <h1 style="margin:4px 0">{{ $order->order_number }}</h1>
            <p class="muted" style="text-align:left;margin:0">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <span style="background:#e4eee6;color:#143c2e;padding:6px 14px;border-radius:999px;font-size:13px;font-weight:700">
            Status: {{ $order->statusLabel() }}
        </span>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;border-top:1px solid #e0e5dc;margin-top:20px;padding-top:20px">
        <div>
            <strong style="display:block;margin-bottom:6px">Informasi Penerima</strong>
            <div>{{ $order->recipient_name }} ({{ $order->recipient_phone }})</div>
            <div class="muted" style="text-align:left;margin-top:4px">{{ $order->shipping_address }}</div>
            @if($order->note)
                <div class="muted" style="text-align:left;margin-top:4px;font-style:italic">Catatan: {{ $order->note }}</div>
            @endif
        </div>
        <div>
            <strong style="display:block;margin-bottom:6px">Pengiriman</strong>
            <div>{{ $order->shippingService->courier }} - {{ $order->shippingService->service }}</div>
            @if($order->shippingService->eta)
                <div class="muted" style="text-align:left">Estimasi: {{ $order->shippingService->eta }}</div>
            @endif
            @if($order->tracking_number)
                <div style="margin-top:6px">No. Resi: <strong>{{ $order->tracking_number }}</strong></div>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <h2 style="font-size:18px;margin-top:0">Daftar Item Pesanan</h2>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_sku }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td>Rp{{ number_format($item->price, 2, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td style="font-weight:600">Rp{{ number_format($item->subtotal, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="max-width:340px;margin-left:auto;margin-top:20px;display:grid;gap:8px">
        <div style="display:flex;justify-content:space-between">
            <span class="muted">Subtotal Produk</span>
            <strong>Rp{{ number_format($order->subtotal, 2, ',', '.') }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between">
            <span class="muted">Ongkos Kirim</span>
            <strong>Rp{{ number_format($order->shipping_cost, 2, ',', '.') }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;border-top:1px solid #e0e5dc;padding-top:10px;font-size:18px;color:#23644d">
            <strong>Total Bayar</strong>
            <strong>Rp{{ number_format($order->total, 2, ',', '.') }}</strong>
        </div>
    </div>
</div>
@endsection