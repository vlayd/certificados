<?php

namespace App\Filament\Resources\Courses\Tables;

use App\Enums\StatusCourse;
use App\Filament\Resources\Helpers\TableHelper;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TableHelper::columnImage(),
                TableHelper::columnName(),
                TableHelper::columnDefault('teacher.name', 'Professor', true),
                TableHelper::columnDate('start_date', 'Início'),
                TableHelper::columnDate('last_date', 'Término'),
                TableHelper::columnQtInscritos(),
                TableHelper::columnActiveToggle('active', 'Ativo'),
                SelectColumn::make('status')->options(StatusCourse::class)->alignCenter()->width(10),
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
