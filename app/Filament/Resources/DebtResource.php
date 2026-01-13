<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DebtResource\Pages;
use App\Models\Debt;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DebtResource extends Resource
{
    protected static ?string $model = Debt::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Borçlar & Alacaklar';
    protected static ?string $modelLabel = 'Borç/Alacak';
    protected static ?string $pluralModelLabel = 'Borçlar & Alacaklar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('counterparty')
                    ->label('Kişi / Kurum')
                    ->required(),
                Forms\Components\Select::make('type')
                    ->label('Tür')
                    ->options([
                        'receivable' => 'Alacak',
                        'payable' => 'Borç (Verecek)',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('amount')
                    ->label('Miktar')
                    ->numeric()
                    ->prefix('₺')
                    ->required(),
                Forms\Components\DatePicker::make('due_date')
                    ->label('Son Ödeme Tarihi'),
                Forms\Components\Toggle::make('is_settled')
                    ->label('Ödendi / Tahsil Edildi')
                    ->default(false),
                Forms\Components\Textarea::make('notes')
                    ->label('Notlar')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('counterparty')
                    ->label('Kişi / Kurum')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tür')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'receivable' => 'success',
                        'payable' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'receivable' => 'Alacak',
                        'payable' => 'Borç',
                    }),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Miktar')
                    ->money('try')
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Vade')
                    ->date('d.m.Y')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_settled')
                    ->label('Kapandı')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'receivable' => 'Alacak',
                        'payable' => 'Borç',
                    ]),
                Tables\Filters\TernaryFilter::make('is_settled')
                    ->label('Durum'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDebts::route('/'),
            'create' => Pages\CreateDebt::route('/create'),
            'edit' => Pages\EditDebt::route('/{record}/edit'),
        ];
    }
}
