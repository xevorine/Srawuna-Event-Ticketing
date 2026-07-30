<?php

namespace App\Policies;

use App\Enums\OrganizationRole;
use App\Models\Order;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RefundPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        // Admin global has full access. For organizer, they can access the endpoint
        // and filtering should be done in controller.
        return true;
    }

    public function view(User $user, Refund $refund)
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        $order = $refund->order;
        $event = $order->event;

        $member = $event->organization->members()->where('user_id', $user->id)->first();
        if ($member) {
            return $member->hasCapability('refund.request');
        }

        return false;
    }

    public function requestRefund(User $user, Order $order)
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        $event = $order->event;
        $member = $event->organization->members()->where('user_id', $user->id)->first();
        
        if ($member) {
            return $member->hasCapability('refund.request');
        }

        return false;
    }

    public function review(User $user, Refund $refund)
    {
        return $user->hasRole('admin');
    }

    public function initiateAdminRefund(User $user, Order $order)
    {
        return $user->hasRole('admin');
    }
}
