<?php

namespace App\Filament\Resources\Libros\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;




class LibroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titulo')
                    ->required(),
                TextInput::make('autor')
                    ->required(),
                Select::make('editorial')
                    ->options([
                    'Alfa' => 'Alfa',
                    'Esfinge' => 'Esfinge',
                    'Santillana' => 'Santillana',
    ])                    ->required(),
                FileUpload::make('portada')
                    ->required(),
                DatePicker::make('fecha_publicacion')
                    ->required(),
            ]);
    }
}
