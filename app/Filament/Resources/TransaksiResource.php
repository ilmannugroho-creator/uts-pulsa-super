<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransaksiResource\Pages;
use App\Models\Transaksi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Transaksi';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'kasir']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('pelanggan_id')
                    ->label('Pelanggan')
                    ->relationship('pelanggan', 'nomor_hp')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('produk_id')
                    ->label('Produk')
                    ->relationship('produk', 'nama_paket')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\DateTimePicker::make('tanggal_transaksi')
                    ->label('Tanggal Transaksi')
                    ->default(now())
                    ->required(),
                Forms\Components\TextInput::make('nomor_tujuan')
                    ->label('Nomor Tujuan')
                    ->tel()
                    ->required()
                    ->maxLength(20),
                Forms\Components\Select::make('status_transaksi')
                    ->label('Status Transaksi')
                    ->options([
                        'pending' => 'Pending',
                        'berhasil' => 'Berhasil',
                        'gagal' => 'Gagal',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['pelanggan', 'produk', 'pembayaran']))
            ->columns([
                Tables\Columns\TextColumn::make('pelanggan.nomor_hp')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('produk.nama_paket')
                    ->label('Produk')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal_transaksi')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nomor_tujuan')
                    ->label('Nomor Tujuan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status_transaksi')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'berhasil' => 'success',
                        'gagal' => 'danger',
                        default => 'warning',
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pembayaran.total_bayar')
                    ->label('Total Bayar')
                    ->money('IDR')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_transaksi')
                    ->label('Status Transaksi')
                    ->options([
                        'pending' => 'Pending',
                        'berhasil' => 'Berhasil',
                        'gagal' => 'Gagal',
                    ]),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransaksis::route('/'),
            'create' => Pages\CreateTransaksi::route('/create'),
            'edit' => Pages\EditTransaksi::route('/{record}/edit'),
        ];
    }
}
