<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HostResource\Pages;
use App\Models\Host;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HostResource extends Resource
{
    protected static ?string $model = Host::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-server';

    protected static ?string $navigationLabel = 'Virtual Hosts';

    protected static string|\UnitEnum|null $navigationGroup = 'Infrastructure';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('domain')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            TextInput::make('full_path')
                ->label('Project Path')
                ->required()
                ->maxLength(500),

            TextInput::make('document_root')
                ->required()
                ->maxLength(500),

            Select::make('php_version')
                ->options([
                    '5.6' => 'PHP 5.6',
                    '7.4' => 'PHP 7.4',
                    '8.1' => 'PHP 8.1',
                    '8.2' => 'PHP 8.2',
                    '8.4' => 'PHP 8.4',
                ])
                ->nullable(),

            Select::make('web_server')
                ->options([
                    'apache2' => 'Apache 2',
                    'nginx'   => 'Nginx',
                ])
                ->required()
                ->default('apache2'),

            Toggle::make('ssl')
                ->label('Enable SSL')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('domain')->searchable()->sortable(),
                TextColumn::make('php_version')->label('PHP')->badge(),
                TextColumn::make('web_server')->label('Server')->badge(),
                IconColumn::make('ssl')->label('SSL')->boolean(),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListHosts::route('/'),
            'create' => Pages\CreateHost::route('/create'),
            'edit'   => Pages\EditHost::route('/{record}/edit'),
        ];
    }
}
