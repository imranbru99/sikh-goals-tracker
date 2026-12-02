<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SevaAimResource\Pages;
use App\Models\SevaAim;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SevaAimResource extends Resource
{
    protected static ?string $model = SevaAim::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Aims';

    protected static ?string $modelLabel = 'Sikh Goals Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('aim_name')->label('Aim')->required()->maxLength(180),
                Forms\Components\DatePicker::make('review_on')->label('Review Sunday'),
                Forms\Components\TextInput::make('proof')->label('Proof')->required()->maxLength(180),
                Forms\Components\Toggle::make('seen')->label('Seen'),
                Forms\Components\TextInput::make('weeks')->label('Weeks')->numeric(),
                Forms\Components\Select::make('limb')->label('Limb')->options(['nitnem' => 'Nitnem', 'seva' => 'Seva', 'gurbani' => 'Gurbani', 'family' => 'Family', 'work' => 'Work'])->required(),
                Forms\Components\Textarea::make('review')->label('Review')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('aim_name')->label('Aim')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('review_on')->label('Review Sunday')->date()->sortable(),
                Tables\Columns\TextColumn::make('proof')->label('Proof')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('seen')->label('Seen')->boolean(),
                Tables\Columns\TextColumn::make('weeks')->label('Weeks')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('limb')->label('Limb')->badge()->searchable(),
                Tables\Columns\TextColumn::make('review')->label('Review')->limit(40)->toggleable(),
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
