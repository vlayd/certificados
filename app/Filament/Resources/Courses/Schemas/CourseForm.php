<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Enums\StatusCourse;
use App\Filament\Resources\Helpers\FormHelper;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SelectColumn;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(null)
            ->components([
                Section::make('Informações')
                    ->schema([
                        Grid::make(12)
                            ->schema([
                                FormHelper::inputImageUpload(default: 'no-foto2.png', width: '400')->columnSpan(4)->columnStart(5),
                                Select::make('diploma')
                                ->label('Diploma')
                                ->relationship('diploma','name')
                                ->preload()->columnSpan(4)->columnStart(5),
                            ]),
                        Group::make([
                            FormHelper::inputName(),
                            FormHelper::inputSelectTeachers(),
                            FormHelper::inputRitchDescription()->columnSpan(2),
                            FormHelper::inputRitchDescription(label: 'Conteúdos no diploma', make: 'conteudo_diploma')->columnSpan(2),
                            FormHelper::inputRitchDescription(label: 'Texto no diploma ##nome##', make: 'desc_diploma', initValue: true)->columnSpan(2),
                            DatePicker::make('start_date')->label('Data de Início'),
                            DatePicker::make('last_date')->label('Data de Término'),
                            FormHelper::inputDefault('location', 'local'),
                            FormHelper::inputDefault('duration', 'Duração')->placeholder('Quantidade de horas do curso'),
                            FormHelper::inputsActive(),
                            Select::make('status')->options(StatusCourse::class),
                        ])->columns(2),
                    ]),
                Section::make('Inscritos')
                    ->schema([
                        Group::make([
                            Select::make('students')
                                // ->options(User::where('type', 0)->all('name', 'id'))
                                ->multiple()
                                ->label('Participantes')
                                ->relationship(
                                    'students',
                                    'name',
                                    modifyQueryUsing: fn($query) => $query->where('type', 0)
                                )
                                ->preload(),
                        ])
                            // ->relationship('courses')
                            ->columns(1)
                    ])
            ]);
    }
}
