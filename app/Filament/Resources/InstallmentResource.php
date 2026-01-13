<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InstallmentResource\Pages;
use App\Models\Installment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InstallmentResource extends Resource
{
    protected static ?string $model = Installment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Taksitler';
    protected static ?string $modelLabel = 'Taksit';
    protected static ?string $pluralModelLabel = 'Taksitler';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Taksit Adı')
                    ->required(),
                Forms\Components\TextInput::make('total_amount')
                    ->label('Toplam Tutar')
                    ->numeric()
                    ->prefix('₺')
                    ->required(),
                Forms\Components\TextInput::make('installment_count')
                    ->label('Taksit Sayısı')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('paid_installments')
                    ->label('Ödenen Taksit Sayısı')
                    ->numeric()
                    ->default(0),
                Forms\Components\DatePicker::make('start_date')
                    ->label('Başlangıç Tarihi')
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->label('Açıklama')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Taksit Adı')
                    ->searchable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Toplam Tutar')
                    ->money('try'),
                Tables\Columns\TextColumn::make('installment_status')
                    ->label('Durum')
                    ->state(function (Installment $record): string {
                        return "{$record->paid_installments} / {$record->installment_count}";
                    }),
                Tables\Columns\TextColumn::make('remaining_amount')
                    ->label('Kalan Borç')
                    ->money('try')
                    ->state(fn (Installment $record) => $record->remaining_amount),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInstallments::route('/'),
            'create' => Pages\CreateInstallment::route('/create'),
            'edit' => Pages\EditInstallment::route('/{record}/edit'),
        ];
    }
}
