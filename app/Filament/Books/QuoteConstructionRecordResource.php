<?php

namespace App\Filament\Books;

use App\Filament\Books\QuoteConstructionRecordResource\Pages;
use App\Models\QuoteConstructionRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuoteConstructionRecordResource extends Resource
{
    protected static ?string $model = QuoteConstructionRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Quote Construction';

    protected static ?string $modelLabel = 'Quote Construction';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('quote_no')->label('Quote number')->required()->maxLength(180),
                Forms\Components\TextInput::make('prospect_name')->label('Prospect')->required()->maxLength(180),
                Forms\Components\DatePicker::make('valid_until')->label('Valid until'),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quote_no')->label('Quote number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prospect_name')->label('Prospect')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('valid_until')->label('Valid until')->date()->sortable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
