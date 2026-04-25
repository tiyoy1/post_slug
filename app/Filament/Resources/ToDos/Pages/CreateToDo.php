<?php

namespace App\Filament\Resources\ToDos\Pages;

use App\Filament\Resources\ToDos\ToDoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateToDo extends CreateRecord
{
    protected static string $resource = ToDoResource::class;
}
