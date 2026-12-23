<?php

/** @noinspection PhpPossiblePolymorphicInvocationInspection */

namespace App\Filament\Actions;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

class UnverifyEmailAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'unverifyEmail';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(fn (): string => __('Unverify Email Address'));

        $this->icon(Heroicon::OutlinedEnvelope);

        $this->color(fn (): string => 'warning');

        $this->outlined();

        $this->size('sm');

        $this->hidden(fn (): bool => $this->getRecord()?->email_verified_at === null);

        $this->authorize(fn (): string => 'update');

        $this->rateLimit(fn (): int => 3);

        $this->requiresConfirmation();

        $this->action(function (): void {
            $record = $this->getRecord();

            $record->email_verified_at = null;
            $record->save();
            $record->refresh();

            $livewire = $this->getLivewire();
            $livewire->refreshFormData(['email_verified_at']);
            $livewire->savedDataHash = md5((string) str(json_encode($livewire->data, JSON_UNESCAPED_UNICODE))->replace('\\', ''));

            activity()
                ->performedOn($record)
                ->event('updated')
                ->log(__('Email unverified at'));

            Notification::make()
                ->title(__('Ok! :model :title (ID: :id) has been unverified.', ['model' => $this->getTitleCaseModelLabel(), 'title' => $record->title, 'id' => $record->id]))
                ->success()
                ->send()
                ->sendToDatabase(auth()->user(), isEventDispatched: true);
        });
    }
}
