<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomResource\Pages;
use App\Models\Room;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Rooms';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->label('Room Name'),
            Forms\Components\Select::make('type')
                ->options([
                    'regular' => '💀 CRUSH (Regular)',
                    'deluxe' => '⚔️ DIE (Deluxe)',
                    'suite' => '👑 JUDGEMENT (Suite)',
                ])
                ->required(),
            Forms\Components\Textarea::make('description')
                ->required(),
            Forms\Components\TextInput::make('price')
                ->numeric()
                ->prefix('₱')
                ->required(),
            Forms\Components\TextInput::make('capacity')
                ->numeric()
                ->required(),
            Forms\Components\Toggle::make('is_available')
                ->label('Available')
                ->default(true),
            Forms\Components\FileUpload::make('image')
                ->image()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('type')->badge()
                ->color(fn (string $state): string => match ($state) {
                    'regular' => 'gray',
                    'deluxe' => 'warning',
                    'suite' => 'danger',
                }),
            Tables\Columns\TextColumn::make('price')->money('PHP'),
            Tables\Columns\TextColumn::make('capacity'),
            Tables\Columns\IconColumn::make('is_available')->boolean(),
        ])
        ->filters([])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRooms::route('/'),
            'create' => Pages\CreateRoom::route('/create'),
            'edit' => Pages\EditRoom::route('/{record}/edit'),
        ];
    }
}