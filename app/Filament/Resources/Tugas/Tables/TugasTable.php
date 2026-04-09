<?php

namespace App\Filament\Resources\Tugas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

use Filament\Tables\Table;

class TugasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->searchable(),
                TextColumn::make('file_tugas')
                    ->label('File Tugas')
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
                TextColumn::make('file_jawaban')
                    ->label('File Tugas')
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
                TextColumn::make('catatan')
                    ->searchable(),
                TextColumn::make('deadline')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge(),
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
                Filter::make('created_at')
    ->schema([
        DatePicker::make('created_from'),
        DatePicker::make('created_until'),
    ])
    ->query(function (Builder $query, array $data): Builder {
        return $query
            ->when(
                $data['created_from'],
                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
            )
            ->when(
                $data['created_until'],
                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
            );
    })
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
