<?php

namespace App\Models\Contracts;

interface SpreadsheetRecord
{
    /**
     * Determine the spreadsheet ID of the current record.
     */
    public function spreadsheetId(): string;

    /**
     * Determine the spreadsheet name of the current record.
     */
    public function spreadsheetName(): string;

    /**
     * Get the model instance as a spreadsheet row input array.
     */
    public function asSpreadsheetRow(): array;

    /**
     * Get the model instance inserted spreadsheet cell.
     */
    public function getSpreadsheetCell(): ?string;
}
