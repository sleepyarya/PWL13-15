<?php

namespace App\Filament\Resources\Posts\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Actions\ReplicateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Checkbox;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(),

                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->circular()
                    ->toggleable(),

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('category.category_name')
                    ->label('Category')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('color')
                    ->label('Color')
                    ->formatStateUsing(fn ($state) => '<span style="display:inline-block;width:20px;height:20px;background:' . $state . ';border-radius:4px;border:1px solid #333;"></span>')
                    ->html()
                    ->sortable()
                    ->toggleable(),

                // Ganti ToggleColumn dengan IconColumn (read-only, status diubah via action)
                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'category_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('is_published')
                    ->label('Published Status')
                    ->options([
                        '1' => 'Published',
                        '0' => 'Draft',
                    ]),

                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')->label('Dari'),
                        DatePicker::make('created_until')->label('Sampai'),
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
                    }),
            ])
            ->actions([
                // Ganti ViewAction → ReplicateAction
                ReplicateAction::make()
                    ->label('Replicate')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Duplikasi Post')
                    ->modalDescription('Post ini akan diduplikasi. Slug akan otomatis diberi suffix agar unik.')
                    ->beforeReplicaSaved(function ($replica): void {
                        $replica->slug         = $replica->slug . '-copy-' . now()->format('His');
                        $replica->title        = $replica->title . ' (Salinan)';
                        $replica->is_published = false; // Salinan default draft
                        $replica->published_at = null;
                    }),

                EditAction::make(),

                DeleteAction::make()
                    ->requiresConfirmation(),

                // Custom Action – status change (modal dengan checkbox Published)
                Action::make('status_change')
                    ->label('status change')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->modalHeading('status change')
                    ->modalSubmitActionLabel('Submit')
                    ->form(fn ($record): array => [
                        Checkbox::make('is_published')
                            ->label('Published')
                            ->default((bool) $record->is_published),
                    ])
                    ->action(function ($record, array $data): void {
                        $record->update([
                            'is_published' => $data['is_published'],
                            'published_at' => $data['is_published'] ? now() : null,
                        ]);
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}