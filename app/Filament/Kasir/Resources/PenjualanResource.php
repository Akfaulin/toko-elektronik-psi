<?php

namespace App\Filament\Kasir\Resources;

use App\Filament\Kasir\Resources\PenjualanResource\Pages;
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

    protected static ?string $navigationIcon = 'heroicon-o-clock';
    
    protected static ?string $navigationGroup = 'Riwayat';
    
    protected static ?string $navigationLabel = 'Riwayat Transaksi';
    
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('nomor_struk')
                    ->disabled()
                    ->label('Nomor Struk'),
                Forms\Components\DateTimePicker::make('tanggal')
                    ->disabled()
                    ->label('Tanggal'),
                Forms\Components\TextInput::make('total')
                    ->disabled()
                    ->prefix('Rp')
                    ->label('Total'),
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
                            ->where('pengguna_id', auth()->id())
                            ->when(
                                $data['dari'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['sampai'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->where('pengguna_id', auth()->id()))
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

