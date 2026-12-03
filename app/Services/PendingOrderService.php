<?php

namespace App\Services;

use App\Models\BarOrder;
use App\Models\Bill;
use App\Models\Booking;
use App\Models\KitchenOrder;
use App\Models\LaundryOrder;
use Illuminate\Support\Collection;

class PendingOrderService
{
    /**
     * Completed or cancelled statuses that no longer require an alert.
     */
    private const COMPLETED_LAUNDRY_STATUSES = ['done', 'delivered', 'cancelled'];
    private const COMPLETED_SERVICE_STATUSES = ['served', 'cancelled'];

    /**
     * Get all pending/incomplete laundry, kitchen, and bar orders for a booking
     * (including unlinked orders belonging to the same guest).
     *
     * @return array<int, array<string, mixed>>
     */
    public function forBooking(Booking $booking): array
    {
        return $this->collectPendingOrders(
            customerId: $booking->customer_id,
            bookingId: $booking->id,
            includeOnlyUnlinkedForCustomer: true
        );
    }

    /**
     * Get all pending/incomplete laundry, kitchen, and bar orders for a bill.
     *
     * @return array<int, array<string, mixed>>
     */
    public function forBill(Bill $bill): array
    {
        if ($bill->booking_id) {
            return $this->collectPendingOrders(
                customerId: $bill->customer_id,
                bookingId: $bill->booking_id,
                includeOnlyUnlinkedForCustomer: true
            );
        }

        return $this->collectPendingOrders(
            customerId: $bill->customer_id,
            bookingId: null,
            includeOnlyUnlinkedForCustomer: false
        );
    }

    /**
     * Build a map of bill ID => pending orders array for a collection of bills
     * without issuing per-bill N+1 queries.
     *
     * @param  Collection<int, Bill>  $bills
     * @return array<int, array<int, array<string, mixed>>>
     */
    public function forBills(Collection $bills): array
    {
        if ($bills->isEmpty()) {
            return [];
        }

        $customerIds = $bills->pluck('customer_id')->filter()->unique()->values();
        $bookingIds = $bills->pluck('booking_id')->filter()->unique()->values();

        $allOrders = collect();
        foreach ($this->orderConfigs() as $cfg) {
            $fetched = $this->queryOrders($cfg['model'], $cfg['completed'], $customerIds, $bookingIds)
                ->map(fn ($o) => $this->formatOrder($o, $cfg['category'], $cfg['type'], $cfg['route']));
            $allOrders = $allOrders->concat($fetched);
        }

        $result = [];
        foreach ($bills as $bill) {
            $result[$bill->id] = $allOrders->filter(function (array $item) use ($bill) {
                if ($bill->booking_id) {
                    return $item['booking_id'] === $bill->booking_id
                        || ($item['booking_id'] === null && $item['customer_id'] === $bill->customer_id);
                }

                return $item['customer_id'] === $bill->customer_id;
            })->values()->all();
        }

        return $result;
    }

    /**
     * Format a human-readable summary string for flash/server-side alert messages.
     *
     * @param  array<int, array<string, mixed>>  $pendingOrders
     */
    public function summarize(array $pendingOrders): string
    {
        return collect($pendingOrders)
            ->map(function (array $order) {
                $amount = number_format($order['amount'], 2);
                $linkNote = $order['linked_to_booking'] ? '' : ' [Not linked to booking]';
                return "{$order['type']} #{$order['order_number']} ({$order['status_label']} — GH₵{$amount}{$linkNote})";
            })
            ->implode('; ');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function orderConfigs(): array
    {
        return [
            [
                'model' => LaundryOrder::class,
                'completed' => self::COMPLETED_LAUNDRY_STATUSES,
                'category' => 'laundry',
                'type' => 'Laundry',
                'route' => 'laundry.show',
            ],
            [
                'model' => KitchenOrder::class,
                'completed' => self::COMPLETED_SERVICE_STATUSES,
                'category' => 'kitchen',
                'type' => 'Food / Kitchen',
                'route' => 'kitchen.show',
            ],
            [
                'model' => BarOrder::class,
                'completed' => self::COMPLETED_SERVICE_STATUSES,
                'category' => 'bar',
                'type' => 'Bar',
                'route' => 'bar.show',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function collectPendingOrders(?int $customerId, ?int $bookingId, bool $includeOnlyUnlinkedForCustomer): array
    {
        $items = [];
        foreach ($this->orderConfigs() as $cfg) {
            $query = $cfg['model']::query()->whereNotIn('status', $cfg['completed']);

            $query->where(function ($q) use ($customerId, $bookingId, $includeOnlyUnlinkedForCustomer) {
                if ($bookingId) {
                    $q->where('booking_id', $bookingId);
                    if ($customerId) {
                        $q->orWhere(function ($q2) use ($customerId, $includeOnlyUnlinkedForCustomer) {
                            $q2->where('customer_id', $customerId);
                            if ($includeOnlyUnlinkedForCustomer) {
                                $q2->whereNull('booking_id');
                            }
                        });
                    }
                } elseif ($customerId) {
                    $q->where('customer_id', $customerId);
                } else {
                    $q->whereRaw('1 = 0');
                }
            });

            foreach ($query->latest()->get() as $order) {
                $items[] = $this->formatOrder($order, $cfg['category'], $cfg['type'], $cfg['route']);
            }
        }

        return $items;
    }

    private function queryOrders(string $modelClass, array $completedStatuses, Collection $customerIds, Collection $bookingIds): Collection
    {
        return $modelClass::query()
            ->whereNotIn('status', $completedStatuses)
            ->where(function ($q) use ($customerIds, $bookingIds) {
                if ($bookingIds->isNotEmpty()) {
                    $q->whereIn('booking_id', $bookingIds);
                }
                if ($customerIds->isNotEmpty()) {
                    $q->orWhereIn('customer_id', $customerIds);
                }
            })
            ->latest()
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatOrder(object $order, string $category, string $type, string $routeName): array
    {
        return [
            'id' => $order->id,
            'customer_id' => $order->customer_id,
            'booking_id' => $order->booking_id,
            'category' => $category,
            'type' => $type,
            'order_number' => $order->order_number,
            'status' => $order->status,
            'status_label' => ucfirst(str_replace('_', ' ', $order->status)),
            'amount' => (float) $order->total_amount,
            'linked_to_booking' => $order->booking_id !== null,
            'url' => route($routeName, $order->id),
        ];
    }
}
