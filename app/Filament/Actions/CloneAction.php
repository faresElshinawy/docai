<?php

namespace App\Filament\Actions;

use Filament\Actions\Action;
use Filament\Notifications\Notification;

class CloneAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'clone';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Clone')
            ->icon('heroicon-o-document-duplicate')
            ->requiresConfirmation()
            ->action(function ($record) {
                $clone = clone $record;
                $clone->save();

                Notification::make()
                    ->success()
                    ->title(__('Record cloned Successfully!'))
                    ->send();
            });
    }
}
