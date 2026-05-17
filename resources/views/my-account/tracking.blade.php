@extends('layouts.account')

@section('account-content')
    <h1 class="h4 fw-bold mb-4">Seguimiento de pedidos</h1>

    <form method="POST" action="{{ route('account.tracking.search') }}" class="row g-2 align-items-center mb-4">
        @csrf
        <div class="col-12 col-md">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa fa-truck"></i>
                </span>
                <input type="text" name="order_number" value="{{ old('order_number', $order_number ?? '') }}"
                    placeholder="Número de pedido" class="form-control" required>
            </div>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success">
                <i class="fa fa-search"></i>
            </button>
        </div>
    </form>

    @error('order_number')
        <div class="alert alert-danger mb-2">{{ $message }}</div>
    @enderror

    @if (isset($searched))
        @if ($order)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-base font-semibold text-gray-700 dark:text-gray-200">Estado:</span>
                        <span class="badge badge-lg px-4 py-2 rounded-full text-white
                            @if(strtolower($order->status_name) === 'entregado') bg-success
                            @elseif(strtolower($order->status_name) === 'pendiente') bg-warning text-gray-900
                            @elseif(strtolower($order->status_name) === 'cancelado') bg-error
                            @else bg-primary @endif
                        ">
                            {{ __($order->status_name) }}
                        </span>
                    </div>
                    @if (isset($order->tracking_url))
                        <a href="{{ $order->tracking_url }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            Ver seguimiento en la empresa de transporte
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="alert alert-warning">Pedido no encontrado.</div>
        @endif
    @endif
@endsection
