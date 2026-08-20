<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum StatusCourse: string implements HasLabel, HasColor
{
    case Oculto = '0';
    case EmBreve = '1';
    case Iniciado = '2';
    case Finalizado = '3';

    // Define o texto amigável que aparece na tela
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Oculto => 'Oculto',
            self::EmBreve => 'Em breve',
            self::Iniciado => 'Iniciado',
            self::Finalizado => 'Finalizado',
        };
    }

    // Define a cor de cada status (classes de cores do Tailwind/Filament)
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Oculto => 'danger',  // Vermelho
            self::EmBreve => 'success',   // Verde
            self::Iniciado => 'warning',   // Amarelo
            self::Finalizado => 'info',  // Azul
        };
    }
}
