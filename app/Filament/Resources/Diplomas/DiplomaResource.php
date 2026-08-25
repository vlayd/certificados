<?php

namespace App\Filament\Resources\Diplomas;

use App\Filament\Resources\Diplomas\Pages\CreateDiploma;
use App\Filament\Resources\Diplomas\Pages\EditDiploma;
use App\Filament\Resources\Diplomas\Pages\ListDiplomas;
use App\Filament\Resources\Diplomas\Pages\ViewDiploma;
use App\Filament\Resources\Diplomas\Schemas\DiplomaForm;
use App\Filament\Resources\Diplomas\Schemas\DiplomaInfolist;
use App\Filament\Resources\Diplomas\Tables\DiplomasTable;
use App\Models\Diploma;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Override;
use UnitEnum;

class DiplomaResource extends Resource
{
    protected static ?string $model = Diploma::class;

    protected static string|BackedEnum|null $navigationIcon = 'fas-user-graduate';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|UnitEnum|null $navigationGroup = 'Gerenciar';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return DiplomaForm::configure($schema);
    }

    #[Override]
    public static function getModelLabel(): string
    {
        return 'Diploma';
    }

    public static function infolist(Schema $schema): Schema
    {
        return DiplomaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DiplomasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDiplomas::route('/'),
            'create' => CreateDiploma::route('/create'),
            'view' => ViewDiploma::route('/{record}'),
            'edit' => EditDiploma::route('/{record}/edit'),
        ];
    }
}
