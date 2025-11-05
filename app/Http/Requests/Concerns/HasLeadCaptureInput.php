<?php

namespace App\Http\Requests\Concerns;

use App\Models\LeadCapture;

trait HasLeadCaptureInput
{
    protected ?LeadCapture $leadCapture = null;

    public function getLeadCaptureInputRule(): array
    {
        return [
            'lead_capture_id' => [
                'required',
                'exists:lead_captures,id',
            ],
        ];
    }

    public function getLeadCapture(): LeadCapture
    {
        if ($this->leadCapture instanceof LeadCapture) {
            return $this->leadCapture;
        }

        $leadCaptureId = $this->input('lead_capture_id');

        return $this->leadCapture = LeadCapture::query()
            ->findOrFail($leadCaptureId);
    }
}
