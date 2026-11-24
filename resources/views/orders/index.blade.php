@extends('layouts.app')
@section('title', 'Riwayat Pesanan')
@section('content')
<span class="eyebrow">TRANSAKSI SAYA</span>
<h1 style="margin:4px 0 20px">Riwayat Pesanan</h1>

@if($orders->isEmpty())
    <div class="card">
        <p class="muted" style="text-align:left;margin-bottom:16px">Kamu belum memiliki riwayat pesanan.</p>
        <a class="btn" href="{{ route('shop.index') }}">Mulai Belanja</a>
    </div>
@else
    <div class="card">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Tanggal</th>
                        <th>Ekspedisi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                            <td>{{ $order->shippingService->courier }} {{ $order->shippingService->service }}</td>
                            <td style="font-weight:600">Rp{{ number_format($order->total, 2, ',', '.') }}</td>
                            <td><span style="background:#e4eee6;color:#143c2e;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600">{{ $order->statusLabel() }}</span></td>
                            <td><a class="btn-light" href="{{ route('orders.show', $order) }}">Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px">{{ $orders->links() }}</div>
    </div>
@endif
@endsection