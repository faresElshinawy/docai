<?php

namespace App\Filament\Resources\DocumentTemplates\Schemas;

use App\Enums\DocumentTemplateType;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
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
                    ->disabled(fn ($get) => $get('is_system_template')),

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
                    ->extraAttributes(['style' => 'min-height: 400px'])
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
