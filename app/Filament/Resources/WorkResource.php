<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WorkResource\Pages;
use App\Filament\Resources\WorkResource\RelationManagers;
use App\Models\Work;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WorkResource extends Resource
{
    protected static ?string $model = Work::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                ->placeholder('Masukan Judul Karya Tersebut...')
                ->required()
                ->maxLength(255),

                Forms\Components\Select::make('category')
                ->options([
                    'Image' => 'Image',
                    'Video' => 'Video'
                ])
                ->required(),

                
                Forms\Components\TextInput::make('artist')
                ->placeholder('Masukan Pemilik Karya Tersebut...')
                ->required(),

                Forms\Components\TextInput::make('nim')
                ->placeholder('Masukan NIM artist tersebut...')
                ->numeric()
                ->required(),

                Forms\Components\FileUpload::make('path_file')
                ->label('Upload Foto or Video')
                ->acceptedFileTypes([
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                    'image/gif',
                    'video/mp4',
                    'video/mkv',
                    'video/avi',
                    'video/quicktime',
                    'video/webm'
                    ])
                ->maxSize(2048000)
                ->required(),

                Forms\Components\TextArea::make('description')
                ->placeholder('Masukan Deskripsi Karya Tersebut...')
                ->required()
                ->rows(10)
                ->cols(10),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                ->searchable(),

                Tables\Columns\TextColumn::make('artist')
                ->searchable(),

                Tables\Columns\TextColumn::make('nim')
                ->searchable(),
                
                Tables\Columns\TextColumn::make('description')
                ->limit(50, end: '...'),
                
                Tables\Columns\TextColumn::make('category')
            ])
            ->filters([
                SelectFilter::make('category')
                ->options(['Image', 'Video']),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListWorks::route('/'),
            'create' => Pages\CreateWork::route('/create'),
            'edit' => Pages\EditWork::route('/{record}/edit'),
        ];
    }
}
