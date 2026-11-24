@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<div style="margin-bottom:16px">
    <a href="{{ route('cart.index') }}" class="muted" style="text-decoration:none">← Kembali ke Keranjang</a>
</div>

<span class="eyebrow">PENYELESAIAN PESANAN</span>
<h1 style="margin:4px 0 20px">Checkout Pengiriman</h1>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px;align-items:start">
    <div class="card" style="margin:0">
        <h2 style="font-size:18px;margin-top:0">Alamat & Ekspedisi</h2>
        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf
            {{-- [SEMENTARA M6.6 - Dikosongkan agar tidak error Undefined variable $checkoutToken] --}}
            <input type="hidden" name="checkout_token" value="">

            <label>Nama Penerima
                <input class="input" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" maxlength="120" required>
            </label>

            <label>No. Telepon / WhatsApp
                <input class="input" name="recipient_phone" value="{{ old('recipient_phone') }}" maxlength="30" placeholder="08xxxxxxxxxx" required>
            </label>

            <label>Alamat Lengkap Pengiriman
                <textarea class="input" name="shipping_address" rows="4" required>{{ old('shipping_address') }}</textarea>
            </label>

            <label>Layanan Ekspedisi
                <select class="input" name="shipping_service_id" required>
                    <option value="" data-cost="0">Pilih ekspedisi...</option>
                    @foreach($shippingServices as $service)
                        <option value="{{ $service->id }}" data-cost="{{ $service->cost }}" @selected(old('shipping_service_id') == $service->id)>
                            {{ $service->courier }} - {{ $service->service }} ({{ $service->eta ?: 'Reguler' }}) · Rp{{ number_format($service->cost, 2, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>Catatan Pesanan (Opsional)
                <textarea class="input" name="note" rows="2" placeholder="Contoh: Titip di pos satpam">{{ old('note') }}</textarea>
            </label>

            <button class="btn" type="submit" style="width:100%;margin-top:8px">Buat Pesanan Sekarang</button>
        </form>
    </div>

    <div class="card" style="margin:0">
        <h2 style="font-size:18px;margin-top:0">Ringkasan Produk</h2>
        <div style="display:grid;gap:12px;border-bottom:1px solid #e0e5dc;padding-bottom:16px;margin-bottom:16px">
            @foreach($items as $item)
                <div style="display:flex;justify-content:space-between;gap:12px">
                    <div>
                        <strong>{{ $item['product']->name }}</strong>
                        <div class="muted" style="font-size:13px;text-align:left">{{ $item['quantity'] }} × Rp{{ number_format($item['product']->price, 2, ',', '.') }}</div>
                    </div>
                    <div style="font-weight:600">Rp{{ number_format($item['subtotal'], 2, ',', '.') }}</div>
                </div>
            @endforeach
        </div>

        <div style="display:grid;gap:8px">
            <div style="display:flex;justify-content:space-between">
                <span class="muted">Subtotal Produk</span>
                <strong data-subtotal="{{ $subtotal }}">Rp{{ number_format($subtotal, 2, ',', '.') }}</strong>
            </div>
            <div style="display:flex;justify-content:space-between">
                <span class="muted">Ongkos Kirim</span>
                <strong data-shipping-total>Pilih ekspedisi</strong>
            </div>
            <div style="display:flex;justify-content:space-between;border-top:1px solid #e0e5dc;padding-top:12px;margin-top:4px;font-size:18px;color:#23644d">
                <strong>Total Pembayaran</strong>
                <strong data-order-total>Rp{{ number_format($subtotal, 2, ',', '.') }}</strong>
            </div>
        </div>
    </div>
</div>
@endsection