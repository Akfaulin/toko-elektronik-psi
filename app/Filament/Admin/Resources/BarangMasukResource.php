<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BarangMasukResource\Pages;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class BarangMasukResource extends Resource
{
    protected static ?string $model = BarangMasuk::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-down-tray';
    
    protected static ?string $navigationGroup = 'Transaksi';
    
    protected static ?string $navigationLabel = 'Barang Masuk';
    
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\Select::make('supplier_id')
                    ->relationship('supplier', 'nama')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Supplier'),
                Forms\Components\DatePicker::make('tanggal')
                    ->required()
                    ->default(now())
                    ->label('Tanggal'),
                Forms\Components\Textarea::make('catatan')
                    ->rows(3)
                    ->label('Catatan'),
                Forms\Components\Repeater::make('detailBarangMasuk')
                    ->relationship('detailBarangMasuk')
                    ->schema([
                        Forms\Components\Select::make('barang_id')
                            ->relationship('barang', 'nama')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Barang')
                            ->live()
                            ->afterStateUpdated(function ($state, $set, $get) {
                                if ($state) {
                                    $barang = \App\Models\Barang::find($state);
                                    if ($barang) {
                                        $set('harga_beli', $barang->harga_beli);
                                    }
                                }
                            }),
                        Forms\Components\TextInput::make('jumlah')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->live()
                            ->afterStateUpdated(function ($state, $set, $get) {
                                $jumlah = $state ?? 0;
                                $harga = $get('harga_beli') ?? 0;
                                $set('subtotal', $jumlah * $harga);
                            })
                            ->label('Jumlah'),
                        Forms\Components\TextInput::make('harga_beli')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->live()
                            ->afterStateUpdated(function ($state, $set, $get) {
                                $jumlah = $get('jumlah') ?? 0;
                                $harga = $state ?? 0;
                                $set('subtotal', $jumlah * $harga);
                            })
                            ->label('Harga Beli'),
                        Forms\Components\TextInput::make('subtotal')
                            ->disabled()
                            ->prefix('Rp')
                            ->label('Subtotal'),
                    ])
                    ->columns(4)
                    ->defaultItems(1)
                    ->minItems(1)
                    ->label('Detail Barang'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('supplier.nama')
                    ->searchable()
                    ->sortable()
                    ->label('Supplier'),
                Tables\Columns\TextColumn::make('tanggal')
                    ->date()
                    ->sortable()
                    ->label('Tanggal'),
                Tables\Columns\TextColumn::make('total')
                    ->money('IDR')
                    ->sortable()
                    ->label('Total'),
                Tables\Columns\TextColumn::make('pengguna.name')
                    ->label('Dibuat Oleh'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('supplier_id')
                    ->relationship('supplier', 'nama')
                    ->label('Supplier'),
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
            'index' => Pages\ListBarangMasuk::route('/'),
            'create' => Pages\CreateBarangMasuk::route('/create'),
            'edit' => Pages\EditBarangMasuk::route('/{record}/edit'),
        ];
    }
}

