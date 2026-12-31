<?php

namespace App\Filament\SuperAdmin\Resources\Users\Pages;

use App\Filament\SuperAdmin\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        DeleteAction::make()
        ->label('Hapus')
        ->hidden(fn (): bool => $this->record->id === auth::id());

        return [
            DeleteAction::make(),
        ];

    }
}
