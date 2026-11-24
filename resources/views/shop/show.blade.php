@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div style="margin-bottom:16px">
    <a href="{{ route('shop.index') }}" class="muted" style="text-decoration:none">← Kembali ke Katalog</a>
</div>

<div class="card" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:32px;align-items:start">
    <div style="border-radius:14px;overflow:hidden;background:#e4eee6;aspect-ratio:4/3">
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;display:block">
        @else
            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#66756b">Tanpa Gambar</div>
        @endif
    </div>

    <div>
        <span class="eyebrow">{{ $product->category->name }} · SKU: {{ $product->sku }}</span>
        <h1 style="margin:8px 0 12px">{{ $product->name }}</h1>
        <p style="font-size:24px;font-weight:700;color:#23644d;margin:0 0 12px">Rp{{ number_format($product->price, 2, ',', '.') }}</p>

        <p style="margin:0 0 20px">
            @if($product->stock > 0)
                <span style="background:#e4eee6;color:#143c2e;padding:4px 10px;border-radius:999px;font-size:13px;font-weight:600">Stok Tersedia: {{ $product->stock }} unit</span>
            @else
                <span style="background:#fde8e8;color:#ae3c32;padding:4px 10px;border-radius:999px;font-size:13px;font-weight:600">Stok Habis</span>
            @endif
        </p>

        <div style="border-top:1px solid #e0e5dc;padding-top:16px;margin-bottom:24px">
            <strong style="display:block;margin-bottom:6px">Deskripsi Produk</strong>
            <p class="muted" style="text-align:left;white-space:pre-line;margin:0">{{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}</p>
        </div>

        {{-- [SEMENTARA M4 - Tombol keranjang aktif otomatis saat route cart.store dibuat di M5] --}}
        @if(Route::has('cart.store'))
            @auth
                @if(auth()->user()->role === 'customer')
                    @if($product->stock > 0)
                        <form method="POST" action="{{ route('cart.store') }}" class="row" style="gap:12px;align-items:end">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <label style="margin:0;max-width:110px">Jumlah
                                <input class="input" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" required>
                            </label>
                            <button class="btn" type="submit">Tambah ke Keranjang</button>
                        </form>
                    @else
                        <button class="btn-light" type="button" disabled>Stok Habis</button>
                    @endif
                @else
                    <p class="muted" style="text-align:left">Masuk sebagai pelanggan untuk menambahkan produk ke keranjang.</p>
                @endif
            @else
                <a class="btn" href="{{ route('login') }}">Masuk untuk Membeli</a>
            @endauth
        @endif
    </div>
</div>

@if($relatedProducts->isNotEmpty())
    <section style="margin-top:32px">
        <h2 style="font-size:20px;margin-bottom:16px">Produk Serupa di {{ $product->category->name }}</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px">
            @foreach($relatedProducts as $item)
                <article class="card" style="margin:0">
                    <span class="eyebrow">{{ $item->category->name }}</span>
                    <h3 style="font-size:16px;margin:6px 0">
                        <a href="{{ route('shop.show', $item) }}" style="text-decoration:none;color:inherit">{{ $item->name }}</a>
                    </h3>
                    <p style="font-weight:700;color:#23644d;margin:0 0 12px">Rp{{ number_format($item->price, 2, ',', '.') }}</p>
                    <a class="btn-light" href="{{ route('shop.show', $item) }}">Lihat</a>
                </article>
            @endforeach
        </div>
    </section>
@endif
@endsection