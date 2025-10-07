<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use App\Models\Categorie;
use App\Models\Institution;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    
    protected static ?string $navigationLabel = 'Services';
    
    protected static ?string $modelLabel = 'Service';
    
    protected static ?string $pluralModelLabel = 'Services';
    
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du service')
                    ->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(255)
                            ->label('Titre'),
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->rows(4)
                            ->label('Description'),
                        Forms\Components\Select::make('categorie_id')
                            ->relationship('categorie', 'nom')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('nom')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('description')
                                    ->rows(3),
                            ])
                            ->label('Catégorie'),
                        Forms\Components\Select::make('institution_id')
                            ->relationship('institution', 'nom')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Institution'),
                        Forms\Components\SpatieMediaLibraryFileUpload::make('document')
                            ->collection('document')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->label('Document PDF'),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('titre')
                    ->searchable()
                    ->sortable()
                    ->label('Titre'),
                Tables\Columns\TextColumn::make('categorie.nom')
                    ->searchable()
                    ->sortable()
                    ->label('Catégorie'),
                Tables\Columns\TextColumn::make('institution.nom')
                    ->searchable()
                    ->sortable()
                    ->label('Institution'),
                Tables\Columns\IconColumn::make('has_document')
                    ->boolean()
                    ->getStateUsing(fn ($record) => $record->getFirstMedia('document') !== null)
                    ->label('Document'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Créé le'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('categorie')
                    ->relationship('categorie', 'nom')
                    ->label('Catégorie'),
                Tables\Filters\SelectFilter::make('institution')
                    ->relationship('institution', 'nom')
                    ->label('Institution'),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
