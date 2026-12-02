<?php

namespace App\Filament\Desk;

use App\Filament\Desk\GurdwaraCardResource\Pages;
use App\Models\GurdwaraCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GurdwaraCardResource extends Resource
{
    protected static ?string $model = GurdwaraCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Gurdwaras';

    protected static ?string $modelLabel = 'Gurdwara Finder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('gurdwara_name')->label('Gurdwara')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\TextInput::make('diwan_time')->label('Diwan')->required()->maxLength(180),
                Forms\Components\Toggle::make('langar_daily')->label('Langar daily'),
                Forms\Components\DatePicker::make('checked_on')->label('Checked'),
                Forms\Components\Toggle::make('visited')->label('Visited'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('gurdwara_name')->label('Gurdwara')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('diwan_time')->label('Diwan')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('langar_daily')->label('Langar daily')->boolean(),
                Tables\Columns\TextColumn::make('checked_on')->label('Checked')->date()->sortable(),
                Tables\Columns\IconColumn::make('visited')->label('Visited')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
