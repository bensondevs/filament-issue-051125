<?php

namespace App\Models\Concerns;

use App\Services\Google\GoogleSpreadsheetService;
use Google\Exception;
use Illuminate\Database\Eloquent\Builder;

trait SpreadsheetRecorder
{
    /**
     * Create a dynamic method of `unappendedIntoSpreadsheet()` for filter query.
     */
    public function scopeUnappendedIntoSpreadsheet(Builder $query): Builder
    {
        return $query->whereNull('google_sheet_cell');
    }

    /**
     * Append the record to the spreadsheet.
     *
     * @throws Exception
     */
    public function appendToSpreadsheet(bool $force = false): void
    {
        if ($this->hasAppendedToSpreadsheet() && ! $force) {
            return;
        }

        $record = (new GoogleSpreadsheetService)
            ->setSpreadsheetId($this->spreadsheetId())
            ->setSheetName($this->spreadsheetName())
            ->appendRow($this->asSpreadsheetRow());

        $this->google_sheet_id = $this->spreadsheetId();
        $this->google_sheet_cell = $record->getUpdates()->getUpdatedRange();
        $this->save();
    }

    /**
     * Get the current record's cell in the spreadsheet.
     */
    public function getSpreadsheetCell(): ?string
    {
        return $this->google_sheet_cell;
    }

    /**
     * Check whether the current record has been appended to the spreadsheet.
     */
    public function hasAppendedToSpreadsheet(): bool
    {
        return filled($this->getSpreadsheetCell());
    }
}
