<?php

namespace App\Filament\Consumer\Resources\DocumentTemplates;

use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\DocumentTemplate;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Consumer\Resources\DocumentTemplates\Pages\EditDocumentTemplate;
use App\Filament\Consumer\Resources\DocumentTemplates\Pages\ViewDocumentTemplate;
use App\Filament\Consumer\Resources\DocumentTemplates\Pages\ListDocumentTemplates;
use App\Filament\Consumer\Resources\DocumentTemplates\Pages\CreateDocumentTemplate;
use App\Filament\Consumer\Resources\DocumentTemplates\Schemas\DocumentTemplateForm;
use App\Filament\Consumer\Resources\DocumentTemplates\Tables\DocumentTemplatesTable;
use App\Filament\Consumer\Resources\DocumentTemplates\Schemas\DocumentTemplateInfolist;

class DocumentTemplateResource extends Resource
{
    protected static ?string $model = DocumentTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'DocumentTemplate';

    public static function form(Schema $schema): Schema
    {
        return DocumentTemplateForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DocumentTemplateInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentTemplatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDocumentTemplates::route('/'),
            'create' => CreateDocumentTemplate::route('/create'),
            'view' => ViewDocumentTemplate::route('/{record}'),
            'edit' => EditDocumentTemplate::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
            ->where(function ($query) {
                $query->where('author_id', Auth::id())
                    ->orWhere('is_system_template', true);
            });
    }
}
