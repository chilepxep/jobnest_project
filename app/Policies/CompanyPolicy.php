<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function update(User $user, Company $company): bool
    {
        return $user->employer !== null
            && (int) $user->employer->company_id === (int) $company->id;
    }
}