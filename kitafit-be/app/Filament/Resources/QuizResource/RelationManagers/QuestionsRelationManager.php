<?php

namespace App\Filament\Resources\QuizResource\RelationManagers;


use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Textarea::make('question')
                ->required()
                ->columnSpanFull(),
            TextInput::make('order')
                ->numeric()
                ->default(0),
            Repeater::make('options')
                ->relationship()
                ->schema([
                    TextInput::make('option_text')
                        ->required()
                        ->maxLength(255),
                    Toggle::make('is_correct')
                        ->label('Correct Answer'),
                ])
                ->minItems(2)
                ->maxItems(5)
                ->columnSpanFull()
                ->defaultItems(4),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order')->sortable(),
                TextColumn::make('question')->limit(80),
                TextColumn::make('options_count')->counts('options')->label('Options'),
            ])
            ->defaultSort('order')
            ->reorderable('order')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
