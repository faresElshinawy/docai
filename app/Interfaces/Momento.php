<?php

namespace App\Interfaces;

interface Memento
{
    public function restore(): bool;
}
