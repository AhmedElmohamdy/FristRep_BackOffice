<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(): View
    {
        $orders = $this->orderService->getOrders(
            search:        request()->input('search'),
            status:        request()->input('status'),
            paymentStatus: request()->input('payment_status'),
            paymentMethod: request()->input('payment_method'),
            archived:      request()->input('Archived') == 'true',
        );

        $statuses        = $this->orderService->getStatuses();
        $paymentStatuses = $this->orderService->getPaymentStatuses();

        return view('Orders.Index', compact('orders', 'statuses', 'paymentStatuses'));
    }

    public function show(string $id): View
    {
        $order           = $this->orderService->findOrder($id);
        $statuses        = $this->orderService->getStatuses();
        $paymentStatuses = $this->orderService->getPaymentStatuses();

        return view('Orders.Show', compact('order', 'statuses', 'paymentStatuses'));
    }

    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,confirmed,processing,shipped,delivered,cancelled'],
        ]);

        $this->orderService->updateStatus($id, $request->input('status'));

        return back()->with('success', 'Order status updated successfully!');
    }

    public function updatePaymentStatus(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'payment_status' => ['required', 'in:pending,paid,failed,refunded'],
        ]);

        $this->orderService->updatePaymentStatus($id, $request->input('payment_status'));

        return back()->with('success', 'Payment status updated successfully!');
    }

    public function archive(string $id): RedirectResponse
    {
        $this->orderService->archiveOrder($id);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order archived successfully!');
    }

    public function restore(string $id): RedirectResponse
    {
        $this->orderService->restoreOrder($id);

        return redirect()
            ->route('orders.index', ['Archived' => 'true'])
            ->with('success', 'Order restored successfully!');
    }
}
