@extends('layouts.account')

@section('account-content')
    <h1 class="text-2xl font-bold mb-4">Mis cupones</h1>
    <div class="overflow-x-auto">
        <table class="table table-striped w-full">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Descripción/promoción</th>
                    <th>Fecha de expiración</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                    <tr>
                        <td class="font-mono">{{ $coupon['code'] ?? '-' }}</td>
                        <td>{{ $coupon['name'] ?? '-' }}</td>
                        <td>
                            {{ isset($coupon['end_date']) ? \Carbon\Carbon::parse($coupon['end_date'])->format('d/m/Y') : '—' }}
                        </td>
                        <td>
                            @php
                                $now = \Carbon\Carbon::now();
                                $endDate = isset($coupon['end_date'])
                                    ? \Carbon\Carbon::parse($coupon['end_date'])
                                    : null;

                                if (($coupon['estado'] ?? null) === 'usado') {
                                    $status = 'usado';
                                } elseif ($endDate && $endDate->lt($now)) {
                                    $status = 'expirado';
                                } else {
                                    $status = 'activo';
                                }

                                $badge = match ($status) {
                                    'activo' => 'bg-success',
                                    'usado' => 'bg-warning',
                                    'expirado' => 'bg-danger',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ ucfirst($status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No tienes cupones disponibles.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
