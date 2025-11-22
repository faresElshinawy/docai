<?php

namespace App\Filament\Consumer\Resources\DocumentTemplates\Pages;

use App\Filament\Consumer\Resources\DocumentTemplates\DocumentTemplateResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDocumentTemplate extends CreateRecord
{
    protected static string $resource = DocumentTemplateResource::class;
}
