@extends('layouts.app')

@section('title', 'Keranjang Belanja - Pustaka Ilmu')

@section('content')
<div style="max-width: 1120px; margin: 0 auto; padding: 32px 24px;">
    <h1 style="font-size: 24px; font-weight: 700; color: #0f172a; margin: 0 0 20px;">Keranjang Belanja</h1>

    @if(session('success'))
        <div style="margin-bottom: 16px; padding: 12px 16px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="margin-bottom: 16px; padding: 12px 16px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 14px;">
            {{ session('error') }}
        </div>
    @endif

    @if(count($items) > 0)
        <div style="display: flex; flex-wrap: wrap; gap: 24px; align-items: flex-start;">
            {{-- Daftar Buku --}}
            <div style="flex: 1; min-width: 300px; background: #ffffff; border: 1px solid #e5e7eb;">
                @foreach($items as $item)
                    @php
                        $book = $item['book'];
                        $coverUrl = null;
                        if ($book->cover) {
                            if (\Illuminate\Support\Str::startsWith($book->cover, ['http://', 'https://'])) {
                                $coverUrl = $book->cover;
                            } elseif (file_exists(public_path($book->cover))) {
                                $coverUrl = asset($book->cover);
                            } else {
                                $coverUrl = asset('storage/' . $book->cover);
                            }
                        }
                    @endphp
                    <div style="display: flex; gap: 16px; padding: 16px; border-bottom: 1px solid #e5e7eb; align-items: center;">
                        <a href="{{ route('books.show', $book) }}" style="width: 64px; height: 86px; flex-shrink: 0; border: 1px solid #e5e7eb; background: #f3f4f6; overflow: hidden; display: block;">
                            @if($coverUrl)
                                <img src="{{ $coverUrl }}" alt="{{ $book->title }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            @endif
                        </a>

                        <div style="flex: 1; min-width: 0;">
                            <a href="{{ route('books.show', $book) }}" style="font-size: 15px; font-weight: 700; color: #0f172a; text-decoration: none; display: block;">
                                {{ $book->title }}
                            </a>
                            <p style="font-size: 12px; color: #6b7280; margin: 2px 0 6px;">{{ $book->author }}</p>
                            <p style="font-size: 14px; font-weight: 600; color: #0f172a; margin: 0;">
                                Rp {{ number_format($book->price, 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- Update Jumlah --}}
                        <form action="{{ route('cart.update', $book) }}" method="POST" style="display: flex; align-items: center; gap: 6px;">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ $book->stock }}"
                                   style="width: 56px; height: 34px; text-align: center; border: 1px solid #d1d5db; font-size: 13px;">
                            <button type="submit" style="height: 34px; padding: 0 10px; border: 1px solid #d1d5db; background: #f9fafb; font-size: 12px; cursor: pointer;">
                                Ubah
                            </button>
                        </form>

                        {{-- Subtotal Item --}}
                        <div style="width: 110px; text-align: right; font-size: 14px; font-weight: 700; color: #0f172a;">
                            Rp {{ number_format($item['line_total'], 0, ',', '.') }}
                        </div>

                        {{-- Hapus --}}
                        <form action="{{ route('cart.remove', $book) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border: none; background: transparent; color: #dc2626; font-size: 13px; cursor: pointer; padding: 4px 6px;">
                                Hapus
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan Belanja --}}
            <div style="width: 300px; flex-shrink: 0; background: #ffffff; border: 1px solid #e5e7eb; padding: 20px;">
                <h2 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 14px;">Ringkasan Belanja</h2>
                <div style="display: flex; justify-content: space-between; font-size: 14px; color: #374151; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e5e7eb;">
                    <span>Subtotal</span>
                    <span style="font-weight: 700; color: #0f172a;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('checkout.index') }}" style="display: block; text-align: center; padding: 10px 16px; background: #2563eb; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 500;">
                    Lanjut ke Checkout
                </a>
                <a href="{{ route('catalog') }}" style="display: block; text-align: center; padding: 10px 16px; margin-top: 8px; border: 1px solid #d1d5db; color: #374151; text-decoration: none; font-size: 13px;">
                    &larr; Lanjut Belanja
                </a>
            </div>
        </div>
    @else
        <div style="background: #ffffff; border: 1px solid #e5e7eb; padding: 48px 24px; text-align: center;">
            <p style="font-size: 15px; color: #6b7280; margin: 0 0 16px;">Keranjang belanja kamu masih kosong.</p>
            <a href="{{ route('catalog') }}" style="display: inline-block; padding: 10px 20px; background: #2563eb; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 500;">
                Jelajahi Katalog
            </a>
        </div>
    @endif
</div>
@endsection