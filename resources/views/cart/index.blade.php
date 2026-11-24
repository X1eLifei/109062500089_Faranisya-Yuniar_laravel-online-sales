@extends('layouts.app')
@section('title', 'Keranjang Belanja')
@section('content')
<div class="row" style="justify-content:space-between;align-items:center;margin-bottom:20px">
    <div>
        <span class="eyebrow">RINGKASAN BELANJA</span>
        <h1 style="margin:4px 0 0">Keranjang Belanja</h1>
    </div>
    <a class="btn-light" href="{{ route('shop.index') }}">← Lanjut Belanja</a>
</div>

@if(empty($items))
    <div class="card">
        <p class="muted" style="text-align:left;margin-bottom:16px">Keranjang belanjamu masih kosong. Yuk pilih produk terlebih dahulu.</p>
        <a class="btn" href="{{ route('shop.index') }}">Jelajahi Produk</a>
    </div>
@else
    <div class="card">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        @php($product = $item['product'])
                        <tr>
                            <td>
                                <a href="{{ route('shop.show', $product) }}" style="font-weight:600;text-decoration:none;color:inherit">{{ $product->name }}</a>
                                <div class="muted" style="font-size:12px;text-align:left">SKU: {{ $product->sku }} · Stok: {{ $product->stock }}</div>
                            </td>
                            <td>Rp{{ number_format($product->price, 2, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.update', $product) }}" class="row" style="gap:8px">
                                    @csrf
                                    @method('PUT')
                                    <input class="input" style="max-width:85px" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $product->stock }}" required>
                                    <button class="btn-light" type="submit">Ubah</button>
                                </form>
                            </td>
                            <td style="font-weight:600">Rp{{ number_format($item['subtotal'], 2, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.destroy', $product) }}" data-confirm="Hapus produk ini dari keranjang?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="border-top:1px solid #e0e5dc;margin-top:20px;padding-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
            <div>
                <span class="muted" style="font-size:13px">Total Sementara</span>
                <div style="font-size:22px;font-weight:700;color:#23644d">Rp{{ number_format($total, 2, ',', '.') }}</div>
            </div>

            {{-- [SEMENTARA M5 - Tombol checkout aktif otomatis saat route checkout.index dibuat di M6] --}}
            @if(Route::has('checkout.index'))
                <a class="btn" href="{{ route('checkout.index') }}">Lanjut ke Checkout →</a>
            @endif
        </div>
    </div>
@endif
@endsection