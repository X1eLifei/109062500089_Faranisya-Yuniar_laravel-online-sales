@extends('layouts.app')
@section('title', 'Katalog Produk')
@section('content')
<div class="card" style="margin-bottom:24px">
    <span class="eyebrow">KATALOG PRODUK</span>
    <h1>Temukan kebutuhanmu hari ini</h1>
    <p class="muted" style="text-align:left;max-width:600px">Jelajahi produk pilihan dengan informasi stok yang transparan dan pengiriman ke seluruh wilayah.</p>

    <form method="GET" action="{{ route('shop.index') }}" style="margin-top:20px;display:grid;gap:12px">
        <div class="row" style="gap:12px;flex-wrap:wrap">
            <input class="input" style="flex:2;min-width:220px" type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk atau SKU...">
            <select class="input" style="flex:1;min-width:180px" name="category">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select class="input" style="flex:1;min-width:180px" name="sort">
                <option value="latest" @selected(request('sort', 'latest') === 'latest')>Urutkan: Terbaru</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga: Termurah</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga: Termahal</option>
                <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama: A - Z</option>
            </select>
        </div>

        <div class="row" style="gap:12px;flex-wrap:wrap;align-items:center">
            <input class="input" style="max-width:180px" type="number" min="0" name="min_price" value="{{ request('min_price') }}" placeholder="Harga minimum">
            <input class="input" style="max-width:180px" type="number" min="0" name="max_price" value="{{ request('max_price') }}" placeholder="Harga maksimum">
            <label style="display:flex;align-items:center;gap:6px;margin:0;cursor:pointer">
                <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))> Hanya stok tersedia
            </label>
            <button class="btn" type="submit">Terapkan Filter</button>
            @if(request()->hasAny(['q', 'category', 'min_price', 'max_price', 'in_stock', 'sort']))
                <a class="btn-light" href="{{ route('shop.index') }}">Reset</a>
            @endif
        </div>
    </form>
</div>

@if($products->isEmpty())
    <div class="card">
        <p class="muted">Produk tidak ditemukan. Coba ubah kata kunci atau filter kategori.</p>
    </div>
@else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:20px">
        @foreach($products as $product)
            <article class="card" style="display:flex;flex-direction:column;justify-content:space-between;margin:0">
                <div>
                    <a href="{{ route('shop.show', $product) }}" style="display:block;margin-bottom:14px;border-radius:12px;overflow:hidden;background:#e4eee6;aspect-ratio:4/3">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;display:block">
                        @else
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#66756b;font-size:13px">Tanpa Gambar</div>
                        @endif
                    </a>
                    <span class="eyebrow">{{ $product->category->name }}</span>
                    <h2 style="font-size:18px;margin:6px 0 8px">
                        <a href="{{ route('shop.show', $product) }}" style="text-decoration:none;color:inherit">{{ $product->name }}</a>
                    </h2>
                    <p style="font-weight:700;font-size:17px;color:#23644d;margin:0 0 6px">Rp{{ number_format($product->price, 2, ',', '.') }}</p>
                    <p class="muted" style="font-size:13px;text-align:left;margin:0 0 16px">
                        @if($product->stock > 0)
                            Stok tersedia: {{ $product->stock }}
                        @else
                            <span style="color:#ae3c32;font-weight:600">Stok habis</span>
                        @endif
                    </p>
                </div>
                <a class="btn" href="{{ route('shop.show', $product) }}" style="text-align:center">Lihat Detail</a>
            </article>
        @endforeach
    </div>

    <div style="margin-top:24px">
        {{ $products->links() }}
    </div>
@endif
@endsection