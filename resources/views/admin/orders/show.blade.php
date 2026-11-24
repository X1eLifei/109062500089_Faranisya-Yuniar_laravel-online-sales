@extends('layouts.admin')
@section('title', 'Detail Transaksi '.$order->order_number)
@section('content')
<div style="margin-bottom:16px">
    <a href="{{ route('admin.orders.index') }}" class="muted" style="text-decoration:none">← Kembali ke Daftar Transaksi</a>
</div>

<div class="row" style="justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px">
    <div>
        <span class="eyebrow">PESANAN PELANGGAN</span>
        <h1 style="margin:4px 0">{{ $order->order_number }}</h1>
        <p class="muted" style="text-align:left;margin:0">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} oleh {{ $order->user->name }} ({{ $order->user->email }})</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;align-items:start;margin-bottom:20px">
    <div class="card" style="margin:0">
        <h2 style="font-size:18px;margin-top:0">Alamat & Pengiriman</h2>
        <p style="margin:0 0 6px"><strong>{{ $order->recipient_name }}</strong> ({{ $order->recipient_phone }})</p>
        <p class="muted" style="text-align:left;margin:0 0 12px">{{ $order->shipping_address }}</p>
        <p style="margin:0">Ekspedisi: <strong>{{ $order->shippingService->courier }} - {{ $order->shippingService->service }}</strong></p>
        @if($order->note)
            <p class="muted" style="text-align:left;margin-top:8px;font-style:italic">Catatan: {{ $order->note }}</p>
        @endif
    </div>

    <div class="card" style="margin:0">
        <h2 style="font-size:18px;margin-top:0">Perbarui Status Pesanan</h2>
        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
            @csrf
            @method('PUT')
            <label>Status Pesanan
                <select class="input" name="status" required>
                    @foreach(['pending' => 'Menunggu Konfirmasi', 'paid' => 'Dibayar', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan (Kembalikan Stok)'] as $value => $label)
                        <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>Nomor Resi Pengiriman
                <input class="input" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Contoh: JNE1234567890">
            </label>
            <button class="btn" type="submit">Simpan Perubahan</button>
        </form>
    </div>
</div>

<div class="card">
    <h2 style="font-size:18px;margin-top:0">Item dalam Pesanan</h2>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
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
            <strong>Total Pembayaran</strong>
            <strong>Rp{{ number_format($order->total, 2, ',', '.') }}</strong>
        </div>
    </div>
</div>
@endsection