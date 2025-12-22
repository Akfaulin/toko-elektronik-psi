<?php

namespace App\Filament\Admin\Resources\PenjualanResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;

class DetailPenjualanRelationManager extends RelationManager
{
    protected static string $relationship = 'detailPenjualan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\Select::make('barang_id')
                    ->relationship('barang', 'nama')
                    ->disabled()
                    ->label('Barang'),
                Forms\Components\TextInput::make('jumlah')
                    ->numeric()
                    ->disabled()
                    ->label('Jumlah'),
                Forms\Components\TextInput::make('harga_jual')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled()
                    ->label('Harga Jual'),
                Forms\Components\TextInput::make('subtotal')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled()
                    ->label('Subtotal'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('barang.nama')
            ->columns([
                Tables\Columns\TextColumn::make('barang.nama')
                    ->searchable()
                    ->label('Barang'),
                Tables\Columns\TextColumn::make('jumlah')
                    ->numeric()
                    ->label('Jumlah'),
                Tables\Columns\TextColumn::make('harga_jual')
                    ->money('IDR')
                    ->label('Harga Jual'),
                Tables\Columns\TextColumn::make('subtotal')
                    ->money('IDR')
                    ->label('Subtotal'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->actions([
                //
            ])
            ->bulkActions([
                //
            ]);
    }
}



