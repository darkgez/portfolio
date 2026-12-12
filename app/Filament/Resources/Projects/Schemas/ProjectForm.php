<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),

            Textarea::make('description')
                ->label('Deskripsi')
                ->required()
                ->rows(6)
                ->columnSpanFull(),

            FileUpload::make('image')
                ->label('Gambar')
                ->image()
                ->disk('public')
                ->directory('projects')
                ->imageEditor(),

            TextInput::make('tech_stack')
                ->label('Teknologi')
                ->placeholder('Laravel, Tailwind, MySQL'),

            TextInput::make('demo_url')->label('URL Demo')->url(),
            TextInput::make('repo_url')->label('URL Repository')->url(),
        ]);
    }
}