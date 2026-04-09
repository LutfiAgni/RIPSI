<?php

namespace App\Filament\Resources\Tugas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class TugasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->required(),
                FileUpload::make('file_tugas')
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
                    ->directory('tugas/soal')
                    ->disk('public')
                    ->openable()
                    ->required()
                    ->downloadable(),
                FileUpload::make('file_jawaban')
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
                    ->directory('tugas/jawaban')
                    ->disk('public')
                    ->openable()
                    ->downloadable(),
                TextInput::make('catatan')
                    ->required(),
                DatePicker::make('deadline')
                    ->required(),
                Select::make('status')
                    ->options(['proses' => 'Proses', 'selesai' => 'Selesai', 'terlambat' => 'Terlambat'])
                    ->default('proses')
                    ->required(),
            ]);
    }
}
