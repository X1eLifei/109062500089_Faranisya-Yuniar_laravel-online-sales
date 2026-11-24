@extends('layouts.admin')
@section('title', 'Ringkasan')
@section('content')
<h1>Ringkasan Toko</h1>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px">
    <div class="card" style="margin:0">
        <span class="eyebrow">TOTAL OMZET</span>
        <div style="font-size:20px;font-weight:700;color:#23644d;margin-top:6px">Rp{{ number_format($totalRevenue, 2, ',', '.') }}</div>
        <div class="muted" style="font-size:12px;text-align:left;margin-top:4px">Pesanan aktif & selesai</div>
    </div>
    <div class="card" style="margin:0">
        <span class="eyebrow">TOTAL PESANAN</span>
        <div style="font-size:22px;font-weight:700;margin-top:6px">{{ $totalOrders }}</div>
        <div class="muted" style="font-size:12px;text-align:left;margin-top:4px">{{ $pendingOrders }} menunggu konfirmasi</div>
    </div>
    <div class="card" style="margin:0">
        <span class="eyebrow">PRODUK AKTIF</span>
        <div style="font-size:22px;font-weight:700;margin-top:6px">{{ $activeProducts }}</div>
        <div class="muted" style="font-size:12px;text-align:left;margin-top:4px">Dalam {{ $totalCategories }} kategori</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px;align-items:start">
    <div class="card" style="margin:0">
        <div class="row" style="justify-content:space-between;align-items:center;margin-bottom:12px">
            <h2 style="font-size:18px;margin:0">Pesanan Terbaru</h2>
            <a class="btn-light" href="{{ route('admin.orders.index') }}">Semua Transaksi</a>
        </div>
        @if($recentOrders->isEmpty())
            <p class="muted" style="text-align:left">Belum ada transaksi masuk.</p>
        @else
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>No. Order</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}"><strong>{{ $order->order_number }}</strong></a></td>
                                <td>{{ $order->recipient_name }}</td>
                                <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                                <td>{{ $order->statusLabel() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card" style="margin:0">
        <div class="row" style="justify-content:space-between;align-items:center;margin-bottom:12px">
            <h2 style="font-size:18px;margin:0">Stok Menipis (≤ 5)</h2>
            <a class="btn-light" href="{{ route('admin.stock.create') }}">+ Stok Masuk</a>
        </div>
        @if($lowStockProducts->isEmpty())
            <p class="muted" style="text-align:left">Semua stok produk dalam kondisi aman.</p>
        @else
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Produk</th>
                            <th>Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->sku }}</td>
                                <td>{{ $product->name }}</td>
                                <td style="font-weight:700;color:#ae3c32">{{ $product->stock }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection