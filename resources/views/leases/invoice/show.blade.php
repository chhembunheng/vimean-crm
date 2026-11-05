<x-app-layout>
    <div class="container-fluid py-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">{{ __('global.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('leases.checkout.index') }}">{{ __('leases.checkout_list') }}</a></li>
                <li class="breadcrumb-item active">{{ __('leases.invoice') }} - {{ $invoice->invoice_number }}</li>
            </ol>
        </nav>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Invoice Header -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-file-invoice-dollar me-2"></i>{{ __('leases.invoice', [], 'en') }} / {{ __('leases.invoice', [], 'km') }} - {{ $invoice->invoice_number }}
                </h5>
                <div>
                    <a href="{{ route('leases.invoice.print', $invoice->id) }}" target="_blank" class="btn btn-light btn-sm me-2">
                        <i class="fas fa-print me-1"></i>{{ __('global.print', [], 'en') }} / {{ __('global.print', [], 'km') }}
                    </a>
                    @if($invoice->balance_amount > 0)
                        <a href="{{ route('leases.payment.process', $invoice->id) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-credit-card me-1"></i>{{ __('leases.process_payment', [], 'en') }} / {{ __('leases.process_payment', [], 'km') }}
                        </a>
                    @endif
                    <a href="{{ route('leases.checkout.index') }}" class="btn btn-light btn-sm ms-2">
                        <i class="fas fa-arrow-left me-1"></i>{{ __('global.back', [], 'en') }} / {{ __('global.back', [], 'km') }}
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row g-4">
                    <!-- Invoice Details -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3"><i class="fas fa-info-circle me-2"></i>{{ __('leases.invoice_details', [], 'en') }} / {{ __('leases.invoice_details', [], 'km') }}</h6>
                        <div class="mb-2">
                            <label class="form-label fw-bold">{{ __('leases.invoice_number', [], 'en') }} / {{ __('leases.invoice_number', [], 'km') }}</label>
                            <p class="mb-0">{{ $invoice->invoice_number }}</p>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold">{{ __('leases.invoice_date', [], 'en') }} / {{ __('leases.invoice_date', [], 'km') }}</label>
                            <p class="mb-0">{{ $invoice->invoice_date->format('d-m-Y') }}</p>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold">{{ __('leases.due_date', [], 'en') }} / {{ __('leases.due_date', [], 'km') }}</label>
                            <p class="mb-0">{{ $invoice->due_date ? $invoice->due_date->format('d-m-Y') : '-' }}</p>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold">{{ __('form.status', [], 'en') }} / {{ __('form.status', [], 'km') }}</label>
                            <p class="mb-0">{{ badge(__('leases.' . $invoice->status)) }}</p>
                        </div>
                    </div>

                    <!-- Guest & Room Details -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3"><i class="fas fa-user me-2"></i>{{ __('leases.guest_room_details', [], 'en') }} / {{ __('leases.guest_room_details', [], 'km') }}</h6>
                        <div class="mb-2">
                            <label class="form-label fw-bold">{{ __('clients.guest_name', [], 'en') }} / {{ __('clients.guest_name', [], 'km') }}</label>
                            <p class="mb-0">{{ $invoice->guest?->full_name ?? $invoice->checkIn?->guest_name ?? 'N/A' }}</p>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold">{{ __('properties.room', [], 'en') }} / {{ __('properties.room', [], 'km') }}</label>
                            <p class="mb-0">{{ $invoice->checkIn?->room?->room_number ?? 'Room' }} - {{ $invoice->checkIn?->room?->roomType?->localized_name ?? 'Standard' }}</p>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold">{{ __('tenancies.check_in_date', [], 'en') }} / {{ __('tenancies.check_in_date', [], 'km') }}</label>
                            <p class="mb-0">{{ $invoice->checkIn?->check_in_date?->format('d-m-Y') ?? '-' }}</p>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-bold">{{ __('tenancies.check_out_date', [], 'en') }} / {{ __('tenancies.check_out_date', [], 'km') }}</label>
                            <p class="mb-0">{{ $invoice->checkIn?->actual_check_out_at?->format('d-m-Y') ?? ($invoice->checkIn?->check_out_date?->format('d-m-Y') ?? '-') }}</p>
                        </div>
                    </div>

                    <!-- Invoice Items -->
                    <div class="col-12 mt-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-list me-2"></i>{{ __('leases.invoice_items', [], 'en') }} / {{ __('leases.invoice_items', [], 'km') }}</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('leases.description', [], 'en') }} / {{ __('leases.description', [], 'km') }}</th>
                                        <th class="text-center">{{ __('leases.quantity', [], 'en') }} / {{ __('leases.quantity', [], 'km') }}</th>
                                        <th class="text-end">{{ __('leases.unit_price', [], 'en') }} / {{ __('leases.unit_price', [], 'km') }}</th>
                                        <th class="text-end">{{ __('leases.total', [], 'en') }} / {{ __('leases.total', [], 'km') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($invoice->items)
                                        @foreach($invoice->items as $item)
                                            <tr>
                                                <td>{{ $item['description'] }}</td>
                                                <td class="text-center">{{ $item['quantity'] }}</td>
                                                <td class="text-end">${{ number_format($item['unit_price'], 2) }}</td>
                                                <td class="text-end">${{ number_format($item['total'], 2) }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="3" class="text-end">{{ __('leases.subtotal', [], 'en') }} / {{ __('leases.subtotal', [], 'km') }}</th>
                                        <th class="text-end">${{ number_format($invoice->subtotal, 2) }}</th>
                                    </tr>
                                    @if($invoice->tax_amount > 0)
                                        <tr>
                                            <th colspan="3" class="text-end">{{ __('leases.tax', [], 'en') }} / {{ __('leases.tax', [], 'km') }}</th>
                                            <th class="text-end">${{ number_format($invoice->tax_amount, 2) }}</th>
                                        </tr>
                                    @endif
                                    @if($invoice->discount_amount > 0)
                                        <tr>
                                            <th colspan="3" class="text-end">{{ __('leases.discount', [], 'en') }} / {{ __('leases.discount', [], 'km') }}</th>
                                            <th class="text-end">-${{ number_format($invoice->discount_amount, 2) }}</th>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th colspan="3" class="text-end">{{ __('leases.total_amount', [], 'en') }} / {{ __('leases.total_amount', [], 'km') }}</th>
                                        <th class="text-end">
                                            <div>${{ number_format($invoice->total_amount, 2) }}</div>
                                            <div class="badge bg-primary text-wrap mt-1 fs-6">{{ $invoice->formatted_total_khr }}</div>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end">{{ __('leases.paid_amount', [], 'en') }} / {{ __('leases.paid_amount', [], 'km') }}</th>
                                        <th class="text-end">
                                            <div>${{ number_format($invoice->paid_amount, 2) }}</div>
                                            <div class="badge bg-success text-wrap mt-1">{{ $invoice->formatted_paid_khr }}</div>
                                        </th>
                                    </tr>
                                    <tr class="table-warning">
                                        <th colspan="3" class="text-end">{{ __('leases.balance_amount', [], 'en') }} / {{ __('leases.balance_amount', [], 'km') }}</th>
                                        <th class="text-end">
                                            <div>${{ number_format($invoice->balance_amount, 2) }}</div>
                                            <div class="badge bg-danger text-wrap mt-1">{{ $invoice->formatted_balance_khr }}</div>
                                        </th>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-end py-1">
                                            <small class="text-muted"><i class="fas fa-coins me-1"></i>Exchange Rate: 1 USD = {{ number_format(active_exchange_rate()) }} KHR (៛)</small>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Payment History -->
                    @if($invoice->paid_amount > 0)
                        <div class="col-12 mt-4">
                            <h6 class="text-primary mb-3"><i class="fas fa-history me-2"></i>{{ __('leases.payment_history', [], 'en') }} / {{ __('leases.payment_history', [], 'km') }}</h6>
                            <div class="alert alert-info">
                                <strong>{{ __('leases.payment_method', [], 'en') }} / {{ __('leases.payment_method', [], 'km') }}:</strong>
                                <span class="badge bg-primary ms-1">{{ $invoice->payment_method_label }}</span><br>
                                <strong>{{ __('leases.last_payment', [], 'en') }} / {{ __('leases.last_payment', [], 'km') }}:</strong> {{ $invoice->updated_at?->format('d-m-Y H:i') }}
                            </div>
                        </div>
                    @endif

                    <!-- Notes -->
                    @if($invoice->notes)
                        <div class="col-12 mt-4">
                            <h6 class="text-primary mb-3"><i class="fas fa-sticky-note me-2"></i>{{ __('leases.notes', [], 'en') }} / {{ __('leases.notes', [], 'km') }}</h6>
                            <div class="alert alert-light">
                                {{ $invoice->notes }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
