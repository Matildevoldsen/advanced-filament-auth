<?php

namespace App\Filament\Resources\Policies\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PolicyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('name')->required()
                    ->options([
                    'Privacy Policy' => 'Privacy Policy',
                    'Terms of Service' => 'Terms of Service',
                    'Cookie Policy' => 'Cookie Policy',
                    'Refund Policy' => 'Refund Policy',
                ])->searchable()
                    ->preload(),
                TextInput::make('version')
                    ->required()
                    ->helperText('E.g., v1.0, v2.1')
                    ->maxLength(50),
                RichEditor::make('content')
                    ->label('Policy Content')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_active')->default(true)->label('Is Active'),
                Hidden::make('user_id')->default(auth()->id()),
            ]);
    }
}
