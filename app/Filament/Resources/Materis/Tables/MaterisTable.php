<?php

namespace App\Filament\Resources\Materis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
// use Filament\Tables\Columns\ImageColumn;
// use Filament\Tables\Columns\FileColumn;

use Filament\Tables\Table;

class MaterisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('topik')
                    ->searchable(),
                TextColumn::make('file_materi')
                    ->label('File Materi')
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '-';
                
                        $ext = pathinfo($state, PATHINFO_EXTENSION);
                
                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp'])) {
                            return '🖼️ Image';
                        }
                
                        return '📄 Document';
                    })
                    ->url(fn ($record) => asset('storage/' . $record->file_tugas))
                    ->openUrlInNewTab(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
