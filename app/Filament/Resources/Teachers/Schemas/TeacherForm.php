<?php

namespace App\Filament\Resources\Teachers\Schemas;

use App\Enums\Municipios;
use App\Filament\Resources\Helpers\FormHelper;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(null)
            ->components([
                Section::make('Detalhes Pessoais')
                    ->schema([
                        Grid::make(12)
                            ->schema([
                                FormHelper::inputImageUpload(default: 'no-foto2.png', width: '400')->columnSpan(4)->columnStart(5),
                            ]),
                        Group::make([
                            FormHelper::inputGender()
                                ->extraAttributes([
                                    'class' => 'flex flex-row items-center justify-center text-center',
                                ])->extraFieldWrapperAttributes([
                                    // 'class' => 'flex flex-col items-center justify-center text-center w-full' // centraliza a label
                                    'class' => 'items-center justify-center text-center w-full' // A label fica na esquerda e o input centralizado
                                ])->columnSpan(2),
                            FormHelper::inputName(),
                            FormHelper::inputCpf(),
                            FormHelper::inputDate('birth', 'Data de Nascimento'),
                            FormHelper::inputPhone(),

                        ])->columns(2),
                    ]),
                Section::make('Dados Profissionais')
                    ->schema([
                        Group::make([
                            FormHelper::inputDefault('institution', 'Instituição'),
                            FormHelper::inputDefault('profession', 'Profissão'),
                            FormHelper::inputSelectDefault('city', 'Cidade', Municipios::class)
                        ])->columns(3)
                    ]),
                Section::make('Informações de Acesso')
                    ->schema([
                        Group::make([
                            FormHelper::inputEmail(),
                            FormHelper::inputsActive(),
                        ])->columns(2),

                    ]),
                FormHelper::inputPasswordEmail(),
            ]);
    }
}
