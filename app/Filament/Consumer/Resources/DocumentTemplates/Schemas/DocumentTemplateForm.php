<?php

namespace App\Filament\Consumer\Resources\DocumentTemplates\Schemas;

use App\Enums\DocumentTemplateType;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DocumentTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->disabled(fn ($get) => $get('is_system_template')),

                TextInput::make('version')
                    ->required()
                    ->disabled(),

                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull()
                    ->placeholder('Enter the full content of the document here...')
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'link',
                        'bulletList',
                        'orderedList',
                        'blockquote',
                        'redo',
                        'undo',
                    ])
                    ->extraAttributes([
                        'style' => '
                            min-height: 400px;
                            padding: 12px;
                            border-radius: 6px;
                            border: 1px solid #d1d5db;
                            font-family: ui-monospace, monospace;
                            font-size: 0.95rem;
                            line-height: 1.5;
                            overflow-x: auto;
                        '
                    ])
                    ->disabled(fn ($get) => $get('is_system_template')),

                Toggle::make('is_system_template')
                    ->required()
                    ->disabled(),

                Select::make('author_id')
                    ->label('Author')
                    ->relationship('author', 'name')
                    ->searchable()
                    ->preload()
                    ->default(null)
                    ->disabled(fn ($get) => $get('is_system_template')),

                Select::make('document_type')
                    ->label('Document Type')
                    ->options(DocumentTemplateType::toArrayWithFormattedKeys())
                    ->required()
                    ->searchable()
                    ->disabled(fn ($get) => $get('is_system_template'))
            ]);
    }
}
