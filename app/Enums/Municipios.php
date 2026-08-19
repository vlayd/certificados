<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum BrazilianState: string implements HasLabel
{
    case RioBranco = '1';
    case Acrelandia = '2';
    case AssisBrasil = '3';
    case Brasileia = '4';
    case Bujari = '5';
    case Capixaba = '6';
    case CruzeiroDoSul = '7';
    case Epitaciolandia = '8';
    case Feijo = '9';
    case Jordao = '10';
    case MancioLima = '11';
    case ManoelUrbano = '12';
    case MarechalThaumaturgo = '13';
    case PlácidoDeCastro = '14';
    case PortoAcre = '15';
    case PortoWalter = '16';
    case RodriguesAlves = '17';
    case SantaRosaDoPurus = '18';
    case SenaMadureira = '19';
    case SenadorGuiomard = '20';
    case Tarauaca = '21';
    case Xapuri = '22';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::RioBranco => 'Rio Branco',
            self::Acrelandia => 'Acrelândia',
            self::AssisBrasil => 'Assis Brasil',
            self::Brasileia => 'Brasileia',
            self::Bujari => 'Bujari',
            self::Capixaba => 'Capixaba',
            self::CruzeiroDoSul => 'Cruzeiro do Sul',
            self::Epitaciolandia => 'Epitaciolândia',
            self::Feijo => 'Feijo',
            self::Jordao => 'Jordao',
            self::MancioLima => 'Mâncio Lima',
            self::ManoelUrbano => 'Manoel Urbano',
            self::MarechalThaumaturgo => 'Marechal Thaumaturgo',
            self::PlácidoDeCastro => 'Plácido de Castro',
            self::PortoAcre => 'Porto Acre',
            self::PortoWalter => 'Porto Walter',
            self::RodriguesAlves => 'Rodrigues Alves',
            self::SantaRosaDoPurus => 'Santa Rosa do Purus',
            self::SenaMadureira => 'Sena Madureira',
            self::SenadorGuiomard => 'Senador Guiomard',
            self::Tarauaca => 'Tarauaca',
            self::Xapuri => 'Xapuri',
        };
    }
}
