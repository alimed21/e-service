<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActualiteResource\Pages;
use App\Models\Actualite;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ActualiteResource extends Resource
{
    protected static ?string $model = Actualite::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    
    protected static ?string $navigationLabel = 'Actualités';
    
    protected static ?string $modelLabel = 'Actualité';
    
    protected static ?string $pluralModelLabel = 'Actualités';
    
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de l\'actualité')
                    ->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(255)
                            ->label('Titre'),
                        Forms\Components\DatePicker::make('date_publication')
                            ->required()
                            ->default(now())
                            ->label('Date de publication'),
                        Forms\Components\Select::make('institution_id')
                            ->relationship('institution', 'nom')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('Institution'),
                        Forms\Components\SpatieMediaLibraryFileUpload::make('image')
                            ->collection('image')
                            ->image()
                            ->maxSize(5120)
                            ->label('Image'),
                        Forms\Components\RichEditor::make('contenu')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'link',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'blockquote',
                                'codeBlock',
                            ])
                            ->label('Contenu')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('image')
                    ->collection('image')
                    ->label('Image'),
                Tables\Columns\TextColumn::make('titre')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->label('Titre'),
                Tables\Columns\TextColumn::make('institution.nom')
                    ->searchable()
                    ->sortable()
                    ->label('Institution'),
                Tables\Columns\TextColumn::make('date_publication')
                    ->date('d/m/Y')
                    ->sortable()
                    ->label('Date de publication'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Créé le'),
            ])
            ->filters([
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
            ])
            ->defaultSort('date_publication', 'desc');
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
            'index' => Pages\ListActualites::route('/'),
            'create' => Pages\CreateActualite::route('/create'),
            'edit' => Pages\EditActualite::route('/{record}/edit'),
        ];
    }
}
