<?php

namespace App\Filament\Resources\Diplomas\Tables;

use App\Filament\Resources\Helpers\TableHelper;
use Filament\Tables\Table;

class DiplomasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TableHelper::columnImage(),
                TableHelper::columnName(),
            ])
            ->filters([
                //
            ])
            ->recordActions(TableHelper::recordActions())
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
