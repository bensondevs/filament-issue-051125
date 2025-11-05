<?php

namespace App\Filament\Imports;

use App\Models\PostBlock;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class PostBlockImporter extends Importer
{
    protected static ?string $model = PostBlock::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('type')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('content')
                ->rules(['required']),
            ImportColumn::make('image_alt')
                ->rules(['max:255']),
            ImportColumn::make('image_title')
                ->rules(['max:255']),
            ImportColumn::make('image_height')
                ->rules(['max:255']),
            ImportColumn::make('image_width')
                ->rules(['max:255']),
        ];
    }

    public function resolveRecord(): PostBlock
    {
        $record = new PostBlock;

        $postId = $this->options['post_id'] ?? null;

        $record->post()->associate($postId);
        $lastSort = PostBlock::query()
            ->where('post_id', $postId)
            ->max('sort');
        $record->sort = $lastSort + 1;

        return $record;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your post block import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
