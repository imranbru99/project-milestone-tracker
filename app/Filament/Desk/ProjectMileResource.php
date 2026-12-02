<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ProjectMileResource\Pages;
use App\Models\ProjectMile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectMileResource extends Resource
{
    protected static ?string $model = ProjectMile::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Milestones';

    protected static ?string $modelLabel = 'Project Milestone Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('project')->label('Project')->required()->maxLength(180),
                Forms\Components\TextInput::make('milestone')->label('Milestone')->required()->maxLength(180),
                Forms\Components\DatePicker::make('promised')->label('Promised'),
                Forms\Components\Toggle::make('landed')->label('Landed'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project')->label('Project')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('milestone')->label('Milestone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('promised')->label('Promised')->date()->sortable(),
                Tables\Columns\IconColumn::make('landed')->label('Landed')->boolean(),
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
