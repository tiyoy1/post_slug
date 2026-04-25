<?php

namespace App\Filament\Resources\ToDos\Pages;

use App\Filament\Resources\ToDos\ToDoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewToDo extends ViewRecord
{
    protected static string $resource = ToDoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
