<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PenjualanResource\Pages;
use App\Models\Penjualan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Builder;

class PenjualanResource extends Resource
{
    protected static ?string $model = Penjualan::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    
    protected static ?string $navigationGroup = 'Laporan';
    
    protected static ?string $navigationLabel = 'Penjualan';
    
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('nomor_struk')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->label('Nomor Struk'),
                Forms\Components\DateTimePicker::make('tanggal')
                    ->required()
                    ->default(now())
                    ->label('Tanggal'),
                Forms\Components\Select::make('pengguna_id')
                    ->relationship('pengguna', 'name')
                    ->label('Kasir'),
                Forms\Components\TextInput::make('total')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled()
                    ->label('Total'),
                Forms\Components\TextInput::make('diskon_total')
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Diskon Total'),
                Forms\Components\TextInput::make('bayar')
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Bayar'),
                Forms\Components\TextInput::make('kembalian')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled()
                    ->label('Kembalian'),
                Forms\Components\Select::make('metode_pembayaran')
                    ->options([
                        'tunai' => 'Tunai',
                        'non_tunai' => 'Non Tunai',
                    ])
                    ->label('Metode Pembayaran'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_struk')
                    ->searchable()
                    ->sortable()
                    ->label('Nomor Struk'),
                Tables\Columns\TextColumn::make('tanggal')
                    ->dateTime()
                    ->sortable()
                    ->label('Tanggal'),
                Tables\Columns\TextColumn::make('pengguna.name')
                    ->searchable()
                    ->sortable()
                    ->label('Kasir'),
                Tables\Columns\TextColumn::make('total')
                    ->money('IDR')
                    ->sortable()
                    ->label('Total'),
                Tables\Columns\TextColumn::make('diskon_total')
                    ->money('IDR')
                    ->label('Diskon'),
                Tables\Columns\TextColumn::make('bayar')
                    ->money('IDR')
                    ->label('Bayar'),
                Tables\Columns\TextColumn::make('kembalian')
                    ->money('IDR')
                    ->label('Kembalian'),
                Tables\Columns\TextColumn::make('metode_pembayaran')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'tunai' => 'Tunai',
                        'non_tunai' => 'Non Tunai',
                    })
                    ->label('Metode'),
            ])
            ->filters([
                Filter::make('tanggal')
                    ->form([
                        Forms\Components\DatePicker::make('dari')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('sampai')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['sampai'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '<=', $date),
                            );
                    }),
                Tables\Filters\SelectFilter::make('pengguna_id')
                    ->relationship('pengguna', 'name')
                    ->label('Kasir'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DetailPenjualanRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPenjualan::route('/'),
            'view' => Pages\ViewPenjualan::route('/{record}'),
        ];
    }
}

