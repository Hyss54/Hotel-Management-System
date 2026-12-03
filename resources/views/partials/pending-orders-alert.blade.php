@if(!empty($pendingOrders))
    <div class="alert alert-warning border-warning shadow-sm d-print-none mb-4" role="alert">
        <div class="d-flex align-items-start gap-2">
            <i class="fas fa-exclamation-triangle fa-lg text-warning mt-1"></i>
            <div class="flex-grow-1">
                <h6 class="alert-heading fw-bold mb-1">
                    Pending Service Orders Detected ({{ count($pendingOrders) }})
                </h6>
                <p class="mb-2 small">
                    @if(($context ?? 'checkout') === 'bill')
                        This guest still has uncompleted laundry, food, or bar orders. Review and complete them before printing the final bill so no charges are missed.
                    @else
                        This guest still has uncompleted laundry, food, or bar orders. Please complete, link, or cancel them before checking the guest out.
                    @endif
                </p>
                <ul class="list-group list-group-flush rounded border border-warning-subtle">
                    @foreach($pendingOrders as $order)
                        <li class="list-group-item list-group-item-warning d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3">
                            <div>
                                <strong>{{ $order['type'] }}</strong> —
                                <span class="fw-semibold">#{{ $order['order_number'] }}</span>
                                <span class="badge bg-dark ms-1">{{ $order['status_label'] }}</span>
                                @if(!$order['linked_to_booking'])
                                    <span class="badge bg-danger ms-1">Not linked to booking</span>
                                @endif
                                <span class="ms-2 fw-semibold">GH₵{{ number_format($order['amount'], 2) }}</span>
                            </div>
                            <a href="{{ $order['url'] }}" class="btn btn-sm btn-outline-dark">
                                <i class="fas fa-external-link-alt me-1"></i> Review Order
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
