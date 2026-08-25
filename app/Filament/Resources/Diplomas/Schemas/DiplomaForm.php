<?php

namespace App\Filament\Resources\Diplomas\Schemas;

use App\Filament\Resources\Helpers\FormHelper;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DiplomaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        ->columns(null)
            ->components([
                Section::make()
                ->schema([
                    Grid::make(12)
                            ->schema([
                                FormHelper::inputImageUpload(default: 'no-foto2.png', width: '400')->columnSpan(4)->columnStart(5),
                            ]),
                            Group::make([
                                FormHelper::inputName()
                            ])->columns(1)

                ])
            ]);
    }
}
