<?php

namespace App\Http\Controllers\Api;

use App\Actions\Refunds\InitiateAdminRefund;
use App\Actions\Refunds\RequestRefund;
use App\Actions\Refunds\ReviewRefundRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRefundRequest;
use App\Http\Requests\RequestRefundRequest;
use App\Http\Requests\ReviewRefundRequest as FormReviewRefundRequest;
use App\Models\Order;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RefundController extends Controller
{
    public function index(Request $request)
    {
        // This is a simplified index method.
        // In reality, you'd want robust filtering (by status, source, etc).
        $query = Refund::with(['order.event.organization', 'requestedBy', 'approvedBy']);

        if (! $request->user()->hasRole('admin')) {
            // Organizer sees refunds for events owned by their organizations
            $organizationIds = $request->user()->organizations()->pluck('organizations.id');
            $query->whereHas('order.event', function ($q) use ($organizationIds) {
                $q->whereIn('organization_id', $organizationIds);
            });
        }

        return response()->json($query->latest()->paginate());
    }

    public function show(Request $request, Refund $refund)
    {
        Gate::authorize('view', $refund);
        $refund->load(['order.items', 'order.event', 'requestedBy', 'approvedBy']);

        return response()->json($refund);
    }

    public function store(RequestRefundRequest $request, Order $order, RequestRefund $action)
    {
        Gate::authorize('requestRefund', [Refund::class, $order]);

        try {
            $refund = $action->execute($order, $request->user(), $request->validated('reason'));

            return response()->json($refund, 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function review(FormReviewRefundRequest $request, Refund $refund, ReviewRefundRequest $action)
    {
        Gate::authorize('review', $refund);

        try {
            $result = $action->execute(
                $refund,
                $request->user(),
                $request->validated('decision'),
                $request->validated('reject_reason')
            );

            return response()->json($result);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function adminRefund(AdminRefundRequest $request, Order $order, InitiateAdminRefund $action)
    {
        Gate::authorize('initiateAdminRefund', [Refund::class, $order]);

        try {
            $refund = $action->execute($order, $request->user(), $request->validated('reason'));

            return response()->json($refund, 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
