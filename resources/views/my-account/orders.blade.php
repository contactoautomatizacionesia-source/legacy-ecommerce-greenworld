@extends('layouts.account')

@section('account-content')
    <h1 class="text-2xl font-bold mb-4">Mis pedidos</h1>
    <div class="overflow-x-auto table-responsive">
        <table class="table table-striped w-full">
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Fecha</th>
                    <th>Método de pago</th>
                    <th>Estado</th>
                    <th>Importe</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $appApi = config('config_page.app_crm') . '/';
                    // dd($appApi);
                @endphp
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <span class="font-mono">#{{ $order['id'] }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($order['created_at'])->format('d/m/Y') }}</td>
                        <td>{{ $order['payment'] }}</td>
                        <td>
                            <span class="badge bg-success">{{ ucfirst($order['status_name']) }}</span>
                        </td>
                        <td class="font-bold">{{ number_format($order['total'], 2) }} €</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="bg-base-100">
                            <div class="row row-cols-2 row-cols-lg-5 g-2 g-lg-3">
                                @foreach ($order['products'] as $item)
                                    @php
                                        $images = explode(',', $item['image'] ?? '');
                                        $firstImage = trim($images[0] ?? '');
                                        $imageUrl = $firstImage
                                            ? $appApi . ltrim($firstImage, '/')
                                            : asset('/assets/img/products/product-trans.png');
                                    @endphp
                                    <div class="flex flex-col items-center w-20">
                                        <img src="{{ $imageUrl }}" alt="{{ $item['name'] ?? 'Producto' }}"
                                            class="w-32 h-32 object-cover rounded shadow border" />
                                        <span class="text-xs text-center mt-1 truncate w-full"
                                            title="{{ $item['name'] ?? '' }}">
                                            {{ \Illuminate\Support\Str::limit($item['name'] ?? 'Producto', 18) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No tienes pedidos aún.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

