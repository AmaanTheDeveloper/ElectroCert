<?php

namespace App\Policies;

use App\Models\TestRequest;
use App\Models\User;

class TestRequestPolicy
{
    public function viewEngineer(User $user, TestRequest $testRequest): bool
    {
        if ($user->role !== 'engineer') {
            return false;
        }

        if ((int) $testRequest->assigned_engineer_id === (int) $user->id) {
            return true;
        }

        if ($testRequest->relationLoaded('assignment')) {
            return (int) ($testRequest->assignment?->engineer_id) === (int) $user->id;
        }

        return $testRequest->assignment()
            ->where('engineer_id', $user->id)
            ->exists();
    }

    public function start(User $user, TestRequest $testRequest): bool
    {
        return $this->viewEngineer($user, $testRequest)
            && ! in_array($testRequest->report?->status, ['submitted', 'approved'], true);
    }

    public function updateEngineerReport(User $user, TestRequest $testRequest): bool
    {
        return $this->viewEngineer($user, $testRequest);
    }

    public function revise(User $user, TestRequest $testRequest): bool
    {
        return $this->viewEngineer($user, $testRequest)
            && $testRequest->report?->status === 'revision_required';
    }
}
