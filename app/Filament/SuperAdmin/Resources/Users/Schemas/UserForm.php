<?php

namespace App\Filament\SuperAdmin\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Pengguna')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->maxLength(255)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->helperText('Kosongkan saat ubah data jika tidak ingin mengganti password.'),

                        Select::make('role')
                            ->label('Peran')
                            ->options([
                                'super_admin' => 'Super Admin',
                                'user' => 'User',
                            ])
                            ->default('user')
                            ->required()
                            ->native(false)
                            ->disabled(fn (?User $record): bool => $record?->id === Auth::id())
                            ->dehydrated(fn (?User $record): bool => $record?->id !== Auth::id()),

                        Toggle::make('is_active')
                            ->label('Akun Aktif')
                            ->default(true)
                            ->disabled(fn (?User $record): bool => $record?->id === Auth::id())
                            ->dehydrated(fn (?User $record): bool => $record?->id !== Auth::id())
                            ->helperText('Nonaktifkan untuk memblokir akses login pengguna ini.'),
                    ]),
            ]);
    }
}
