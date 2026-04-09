<?php

namespace App\Filament\Resources\Materis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;


class MateriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('topik')
                    ->required(),

                FileUpload::make('file_materi')
                    ->acceptedFileTypes([
                        'application/pdf',

                        // Word
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',

                        // Excel
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

                        // Image
                        'image/jpeg',
                        'image/png',
                        'image/jpg',
                        'image/webp',
                    ])
                    ->directory('materi')
                    ->disk('public')
                    ->openable()
                    ->required(),

                TextInput::make('catatan')
                    ->required(),
            ]);
    }
}