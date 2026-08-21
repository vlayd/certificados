<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Enums\StatusCourse;
use App\Filament\Resources\Helpers\FormHelper;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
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
                        Group::make([
                            FormHelper::inputImageUpload(default: 'no-image.jpg'),
                            FormHelper::inputImageUpload(default: 'no-image.jpg', label: 'Diploma'),
                            FormHelper::inputName(),
                            FormHelper::inputSelectTeachers(),
                            FormHelper::inputDescription()->columnSpan(2),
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
                            ->options(User::where('type', 0)->all('name', 'id'))
                                ->multiple()
                                ->preload(),
                        ])->relationship('courses')->columns(1)
                    ])
            ]);
    }
}
