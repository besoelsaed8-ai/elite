<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class InquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('البريد الإلكتروني')
                    ->email()
                    ->required(),
                \Filament\Forms\Components\FileUpload::make('cv_path')
                    ->label('السيرة الذاتية')
                    ->disk('public')
                    ->directory('cvs')
                    ->downloadable()
                    ->openable(),
                Textarea::make('message')
                    ->label('الرسالة')
                    ->columnSpanFull(),
                \Filament\Forms\Components\Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'reviewed' => 'تمت المراجعة',
                        'contacted' => 'تم التواصل',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
