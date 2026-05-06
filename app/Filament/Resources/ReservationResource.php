<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReservationResource\Pages;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationLabel = 'Reservations';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')
                ->label('Guest')
                ->options(User::all()->pluck('name', 'id'))
                ->searchable()
                ->required(),
            Forms\Components\Select::make('room_id')
                ->label('Room')
                ->options(Room::all()->pluck('name', 'id'))
                ->searchable()
                ->required(),
            Forms\Components\DatePicker::make('check_in')
                ->required(),
            Forms\Components\DatePicker::make('check_out')
                ->required(),
            Forms\Components\TextInput::make('guests')
                ->numeric()
                ->required(),
            Forms\Components\Select::make('status')
                ->options([
                    'pending' => '⏳ Pending',
                    'approved' => '✅ Approved',
                    'rejected' => '❌ Rejected',
                ])
                ->default('pending')
                ->required(),
            Forms\Components\Textarea::make('notes')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.name')->label('Guest')->searchable(),
            Tables\Columns\TextColumn::make('room.name')->label('Room')->searchable(),
            Tables\Columns\TextColumn::make('check_in')->date(),
            Tables\Columns\TextColumn::make('check_out')->date(),
            Tables\Columns\TextColumn::make('guests'),
            Tables\Columns\TextColumn::make('status')->badge()
                ->color(fn (string $state): string => match ($state) {
                    'pending' => 'warning',
                    'approved' => 'success',
                    'rejected' => 'danger',
                }),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReservations::route('/'),
            'create' => Pages\CreateReservation::route('/create'),
            'edit' => Pages\EditReservation::route('/{record}/edit'),
        ];
    }
}