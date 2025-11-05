<?php

namespace App\Actions\LeadCapture\Contracts;

use App\Models\LeadCapture;

interface SavesLeadCapture
{
    /**
     * Perform the action invocation.
     */
    public function __invoke(array $leadCaptureData): LeadCapture;
}
