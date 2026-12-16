<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VaksinResource\Pages;
use App\Models\Vaksin;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;

class VaksinResource extends Resource
{
    protected static ?string $model = Vaksin::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = 'Kelola Vaksin';
    protected static ?string $pluralModelLabel = 'Data Vaksin';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama_vaksin')
                    ->label('Nama Layanan Vaksin')
                    ->placeholder('Contoh: Meningitis Meningokokus')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Toggle::make('is_aktif')
                    ->label('Status Tersedia (Aktif)')
                    ->helperText('Jika nonaktif, pilihan tidak akan muncul di form pendaftaran publik.')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->emptyStateIcon('heroicon-o-shield-check')
            ->emptyStateHeading('Belum Ada Data Layanan Vaksin')
            ->emptyStateDescription('Tambahkan jenis layanan vaksinasi internasional agar tersedia pada formulir pendaftaran publik')
            ->columns([
                TextColumn::make('nama_vaksin')
                    ->label('Nama Layanan Vaksin')
                    ->searchable()
                    ->weight('semibold'),

                // Sakelar on/off langsung di tabel
                ToggleColumn::make('is_aktif')
                    ->label('Ketersediaan Layanan')
                    ->onColor('success')
                    ->offColor('danger'),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->color('gray'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modalHeading('Ubah Data Vaksin')
                    ->modalWidth('md'),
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
            'index' => Pages\ListVaksins::route('/'),
        ];
    }
}