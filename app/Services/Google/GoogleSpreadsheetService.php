<?php

namespace App\Services\Google;

use App\Services\Google\Concerns\GoogleApiAuthenticator;
use Google\Exception;
use Google\Service\Drive;
use Google\Service\Sheets\AppendValuesResponse;
use Google_Service_Sheets as Sheets;
use Google_Service_Sheets_ValueRange as ValueRange;

class GoogleSpreadsheetService
{
    use GoogleApiAuthenticator;

    /**
     * Sheet instance container.
     */
    protected ?Sheets $sheet = null;

    /**
     * Spreadsheet ID container.
     */
    protected string $spreadsheetId = '';

    /**
     * Sheet name container.
     */
    protected string $sheetName = 'Sheet1';

    /**
     * Scopes for the Google API.
     */
    protected array $scopes = [Drive::DRIVE, Sheets::SPREADSHEETS];

    /**
     * @throws Exception
     */
    public function sheet(): Sheets
    {
        if ($this->sheet instanceof Sheets) {
            return $this->sheet;
        }

        $client = $this->client($this->scopes);

        return $this->sheet = new Sheets($client);
    }

    /**
     * Set the spreadsheet id for the service operation.
     *
     * @return $this
     */
    public function setSpreadsheetId(string $spreadsheetId): GoogleSpreadsheetService
    {
        $this->spreadsheetId = $spreadsheetId;

        return $this;
    }

    /**
     * Set the spreadsheet name for the service operation.
     *
     * @return $this
     */
    public function setSheetName(string $sheetName): GoogleSpreadsheetService
    {
        $this->sheetName = $sheetName;

        return $this;
    }

    /**
     * Append a row to the spreadsheet.
     *
     * @throws Exception
     */
    public function appendRow(array $values): AppendValuesResponse
    {
        return $this->sheet()->spreadsheets_values->append(
            $this->spreadsheetId,
            $this->sheetName,
            new ValueRange(['values' => [$values]]),
            ['valueInputOption' => 'RAW'],
        );
    }

    /**
     * @throws Exception
     * @throws \Google\Service\Exception
     */
    public function readRows(string $range): array
    {
        return $this->sheet()
            ->spreadsheets_values
            ->get($this->spreadsheetId, $range)
            ->values;
    }
}
