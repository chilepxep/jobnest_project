<?php

namespace App\Policies;

use App\Models\CompanyOrder;
use App\Models\User;

class CompanyOrderPolicy
{
    //chỉ hr chỉ thao tác trên đơn của mình 
    public function view(User $user, CompanyOrder $order): bool
    {
        return $user->employer !== null
            && (int) $user->employer->company_id === (int) $order->company_id;
    }

    public function update(User $user, CompanyOrder $order): bool
    {
        return $this->view($user, $order);
    }
}