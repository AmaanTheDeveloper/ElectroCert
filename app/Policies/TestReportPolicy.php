<?php

namespace App\Policies;

use App\Models\TestReport;
use App\Models\User;

class TestReportPolicy
{
    public function view(User $user, TestReport $testReport): bool
    {
        return $user->role === 'engineer'
            && (int) $testReport->engineer_id === (int) $user->id;
    }

    public function update(User $user, TestReport $testReport): bool
    {
        return $this->view($user, $testReport)
            && ! in_array($testReport->status, ['submitted', 'approved'], true);
    }

    public function resubmit(User $user, TestReport $testReport): bool
    {
        return $this->view($user, $testReport)
            && $testReport->status === 'revision_required';
    }
}
