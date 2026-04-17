<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WawasanResource\Pages;
use App\Models\Wawasan;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class WawasanResource extends Resource
{
    protected static ?string $model = Wawasan::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-light-bulb';

    protected static string | \UnitEnum | null $navigationGroup = 'Content Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $pluralModelLabel = 'Wawasan';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Grid::make()->schema([
                Section::make('Content')->schema([
                    TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),
                    TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),
                    Textarea::make('excerpt')
                        ->rows(3)
                        ->maxLength(500),
                    RichEditor::make('content')
                        ->required()
                        ->columnSpanFull(),
                ]),
            ])->columnSpan(['lg' => 2]),

            Grid::make()->schema([
                Section::make('Meta')->schema([
                    Select::make('category_id')
                        ->relationship('category', 'name', fn($query) => $query->where('type', 'wawasan'))
                        ->required()
                        ->createOptionForm([
                            TextInput::make('name')->required(),
                            TextInput::make('slug')->required(),
                            Hidden::make('type')->default('wawasan'),
                        ]),
                    Select::make('author_id')
                        ->relationship('author', 'name')
                        ->required(),
                    FileUpload::make('thumbnail')
                        ->image()
                        ->directory('wawasan')
                        ->disk('public'),
                    Toggle::make('is_published')
                        ->label('Published')
                        ->reactive()
                        ->afterStateUpdated(fn(Set $set, bool $state) => $state ? $set('published_at', now()) : $set('published_at', null)),
                    DateTimePicker::make('published_at')
                        ->visible(fn(Get $get) => $get('is_published')),
                ]),
            ])->columnSpan(['lg' => 1]),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')->square(),
                TextColumn::make('title')->searchable()->sortable()->limit(50),
                TextColumn::make('category.name')->sortable()->badge(),
                TextColumn::make('author.name')->sortable(),
                IconColumn::make('is_published')->boolean(),
                TextColumn::make('published_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('category_id')
                    ->relationship('category', 'name', fn($query) => $query->where('type', 'wawasan')),
                TernaryFilter::make('is_published')->label('Published'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWawasans::route('/'),
            'create' => Pages\CreateWawasan::route('/create'),
            'edit' => Pages\EditWawasan::route('/{record}/edit'),
        ];
    }
}
