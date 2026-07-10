@extends('template.layouts')

@section('title', 'Transaksi Berhasil')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-5">
                        <h1 class="h3 mb-3">Transaksi Berhasil</h1>
                        <p class="text-muted mb-1">Pesanan kamu berhasil dibuat.</p>
                        <p class="fw-semibold mb-4">{{ $order->order_number }}</p>

                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('orders.index') }}" class="btn btn-primary">
                                Lihat Pesanan
                            </a>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                Kembali Belanja
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
