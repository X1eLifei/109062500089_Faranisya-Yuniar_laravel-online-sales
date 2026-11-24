@extends('layouts.admin')
@section('title', 'Transaksi')
@section('content')
<h1>Daftar Transaksi Pesanan</h1>

<div class="card">
    <form method="GET" class="row" style="gap:12px;flex-wrap:wrap">
        <input class="input" style="max-width:280px" type="text" name="q" value="{{ request('q') }}" placeholder="Cari no. pesanan / penerima">
        <select class="input" style="max-width:220px" name="status">
            <option value="">Semua Status</option>
            @foreach(['pending' => 'Menunggu Konfirmasi', 'paid' => 'Dibayar', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Filter</button>
        @if(request()->hasAny(['q', 'status']))
            <a class="btn-light" href="{{ route('admin.orders.index') }}">Reset</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Waktu</th>
                    <th>Penerima</th>
                    <th>Ekspedisi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                        <td>
                            {{ $order->recipient_name }}
                            <div class="muted" style="font-size:12px;text-align:left">{{ $order->user->email }}</div>
                        </td>
                        <td>{{ $order->shippingService->courier }} {{ $order->shippingService->service }}</td>
                        <td style="font-weight:600">Rp{{ number_format($order->total, 2, ',', '.') }}</td>
                        <td>{{ $order->statusLabel() }}</td>
                        <td><a class="btn" href="{{ route('admin.orders.show', $order) }}">Kelola</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">Belum ada transaksi ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px">{{ $orders->links() }}</div>
</div>
@endsection