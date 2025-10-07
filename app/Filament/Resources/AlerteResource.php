<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlerteResource\Pages;
use App\Models\Alerte;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AlerteResource extends Resource
{
    protected static ?string $model = Alerte::class;

    protected static ?string $navigationIcon = 'heroicon-o-bell-alert';
    
    protected static ?string $navigationLabel = 'Alertes';
    
    protected static ?string $modelLabel = 'Alerte';
    
    protected static ?string $pluralModelLabel = 'Alertes';
    
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de l\'alerte')
                    ->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(255)
                            ->label('Titre'),
                        Forms\Components\Select::make('type')
                            ->options([
                                'info' => 'Information',
                                'warning' => 'Avertissement',
                                'urgent' => 'Urgent',
                            ])
                            ->required()
                            ->default('info')
                            ->label('Type'),
                        Forms\Components\DateTimePicker::make('date')
                            ->required()
                            ->default(now())
                            ->label('Date et heure'),
                        Forms\Components\Select::make('institution_id')
                            ->relationship('institution', 'nom')
                            ->searchable()
                            ->preload()
                            ->label('Institution (optionnel)'),
                        Forms\Components\Textarea::make('message')
                            ->required()
                            ->rows(4)
                            ->label('Message')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('titre')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->label('Titre'),
                Tables\Columns\BadgeColumn::make('type')
                    ->colors([
                        'primary' => 'info',
                        'warning' => 'warning',
                        'danger' => 'urgent',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'info' => 'Information',
                        'warning' => 'Avertissement',
                        'urgent' => 'Urgent',
                        default => $state,
                    })
                    ->label('Type'),
                Tables\Columns\TextColumn::make('institution.nom')
                    ->searchable()
                    ->sortable()
                    ->label('Institution')
                    ->default('—'),
                Tables\Columns\TextColumn::make('date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->label('Date'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Créé le'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'info' => 'Information',
                        'warning' => 'Avertissement',
                        'urgent' => 'Urgent',
                    ])
                    ->label('Type'),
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
            ->defaultSort('date', 'desc');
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
            'index' => Pages\ListAlertes::route('/'),
            'create' => Pages\CreateAlerte::route('/create'),
            'edit' => Pages\EditAlerte::route('/{record}/edit'),
        ];
    }
}
