<?php

namespace App\Filament\Consumer\Resources\DocumentTemplates\Pages;

use Filament\Actions\EditAction;
use App\Filament\Actions\CloneAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Consumer\Resources\DocumentTemplates\DocumentTemplateResource;

class ViewDocumentTemplate extends ViewRecord
{
    protected static string $resource = DocumentTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
        ];
    }
}
