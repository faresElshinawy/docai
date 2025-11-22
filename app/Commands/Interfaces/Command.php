<?php

namespace App\Commands\Interfaces;

interface Command
{
    public function execute(): bool;

    public function canUndo(): void;

    public function undo(): void;

    public function redo(): void;
}
