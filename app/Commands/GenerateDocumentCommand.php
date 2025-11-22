<?php

namespace App\Commands;

use App\Commands\Interfaces\Command;

class GenerateDocumentCommand implements Command
{
    public function execute(): bool
    {
        return true;
    }

    public function canUndo(): void
    {

    }

    public function undo(): void
    {

    }

    public function redo(): void
    {

    }
}
