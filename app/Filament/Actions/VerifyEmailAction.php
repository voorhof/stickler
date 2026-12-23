<?php

/** @noinspection PhpPossiblePolymorphicInvocationInspection */

namespace App\Filament\Actions;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

class VerifyEmailAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'verifyEmail';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(fn (): string => __('Verify Email Address'));

        $this->icon(Heroicon::OutlinedEnvelope);

        $this->color(fn (): string => 'warning');

        $this->outlined();

        $this->size('sm');

        $this->hidden(fn (): bool => $this->getRecord()?->email_verified_at !== null);

        $this->authorize(fn (): string => 'update');

        $this->rateLimit(fn (): int => 3);

        $this->requiresConfirmation();

        $this->action(function (): void {
            // Get the record
            $record = $this->getRecord();

            // Update the record
            $record->email_verified_at = now();
            $record->save();

            // Refresh the record in the model instance
            $record->refresh();

            // Refresh the form data to update the published_at field
            $livewire = $this->getLivewire();
            $livewire->refreshFormData(['email_verified_at']);

            // Reset the saved data hash so the unsaved changes alert is not triggered
            $livewire->savedDataHash = md5((string) str(json_encode($livewire->data, JSON_UNESCAPED_UNICODE))->replace('\\', ''));

            activity()
                ->performedOn($record)
                ->event('updated')
                ->log(__('Email verified at'));

            // Send a custom notification
            Notification::make()
                ->title(__('Ok! :model :title (ID: :id) has been saved.', ['model' => $this->getTitleCaseModelLabel(), 'title' => $record->title, 'id' => $record->id]))
                ->success()
                ->send()
                ->sendToDatabase(auth()->user(), isEventDispatched: true);
        });
    }
}
