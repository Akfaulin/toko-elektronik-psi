<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\DiskonResource\Pages;
use App\Models\Diskon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;

class DiskonResource extends Resource
{
    protected static ?string $model = Diskon::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    
    protected static ?string $navigationGroup = 'Master Data';
    
    protected static ?string $navigationLabel = 'Diskon';
    
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Diskon'),
                Forms\Components\Select::make('tipe')
                    ->options([
                        'persen' => 'Persen (%)',
                        'nominal' => 'Nominal (Rp)',
                    ])
                    ->required()
                    ->label('Tipe Diskon'),
                Forms\Components\TextInput::make('nilai')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix(fn ($get) => $get('tipe') === 'persen' ? null : 'Rp')
                    ->suffix(fn ($get) => $get('tipe') === 'persen' ? '%' : null)
                    ->label('Nilai Diskon'),
                Forms\Components\DatePicker::make('mulai')
                    ->label('Tanggal Mulai'),
                Forms\Components\DatePicker::make('berakhir')
                    ->label('Tanggal Berakhir')
                    ->after('mulai'),
                Forms\Components\Toggle::make('aktif')
                    ->default(true)
                    ->label('Aktif'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->label('Nama'),
                Tables\Columns\TextColumn::make('tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'persen' => 'success',
                        'nominal' => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'persen' => 'Persen',
                        'nominal' => 'Nominal',
                    })
                    ->label('Tipe'),
                Tables\Columns\TextColumn::make('nilai')
                    ->money('IDR')
                    ->formatStateUsing(fn ($record) => $record->tipe === 'persen' ? $record->nilai . '%' : 'Rp ' . number_format($record->nilai, 0, ',', '.'))
                    ->label('Nilai'),
                Tables\Columns\TextColumn::make('mulai')
                    ->date()
                    ->label('Mulai'),
                Tables\Columns\TextColumn::make('berakhir')
                    ->date()
                    ->label('Berakhir'),
                Tables\Columns\IconColumn::make('aktif')
                    ->boolean()
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tipe')
                    ->options([
                        'persen' => 'Persen',
                        'nominal' => 'Nominal',
                    ]),
                Tables\Filters\TernaryFilter::make('aktif')
                    ->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDiskon::route('/'),
            'create' => Pages\CreateDiskon::route('/create'),
            'edit' => Pages\EditDiskon::route('/{record}/edit'),
        ];
    }
}

