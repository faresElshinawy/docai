<?php

namespace App\Filament\Resources\DocumentTemplates\Schemas;

use App\Enums\DocumentTemplateType;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DocumentTemplateInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Name'),

                TextEntry::make('version')
                    ->label('Version'),

                IconEntry::make('is_system_template')
                    ->boolean()
                    ->label('System Template'),

                TextEntry::make('reference_template.name')
                ->label('Reference Template')
                    ->default('-'),

                TextEntry::make('author.name')
                ->label('Author')
                    ->default('-'),

                TextEntry::make('document_type')
                    ->label('Document Type')
                    ->formatStateUsing(fn ($state) => DocumentTemplateType::tryFrom($state)?->formatted() ?? $state)
                    ->default('-'),

                TextEntry::make('deleted_at')
                    ->label('Deleted At')
                    ->dateTime('d M Y, h:i A'),

                TextEntry::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M Y, h:i A'),

                TextEntry::make('updated_at')
                    ->label('Updated At')
                    ->dateTime('d M Y, h:i A'),

                Textarea::make('content')
                ->label('Content')
                    ->rows(15)
                    ->columnSpanFull()
                    ->disabled(),
            ]);
    }
}
