<?php

namespace App\Filament\Actions\Spatie;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Artisan;

class PauseHealthCheckAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'pauseHealthCheck';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(fn (): string => __('Pause checks'));

        $this->icon(Heroicon::OutlinedPause);

        $this->color(fn (): string => 'danger');

        $this->outlined();

        $this->size('sm');

        $this->authorize(fn (): bool => auth()->user()?->can('access health page') ?? false);

        $this->rateLimit(fn (): int => 3);

        $this->requiresConfirmation();

        $this->modalHeading(fn (): string => __('Pause checks now'));

        $this->modalDescription(fn (): string => __('filament-actions::modal.confirmation').' '.__('This will pause all the health checks for 1 day.'));

        $this->action(function (): void {
            // Execute the commands
            Artisan::call('health:pause 86400');

            activity()
                ->event('updated')
                ->log(__('Health checks paused for 1 day.'));

            // Capture and clean the full output
            $output = mb_trim(Artisan::output());

            // Extract the last line, falling back to a default message if output is empty
            $lines = ! empty($output) ? explode(PHP_EOL, $output) : [];
            $lastLine = ! empty($lines) ? end($lines) : __('All done!');

            // Send a custom notification with the output
            Notification::make()
                ->title(__('Health check paused!'))
                ->body(__($lastLine)) // Display captured output in the body
                ->danger()
                ->send()
                ->sendToDatabase(auth()->user(), isEventDispatched: true);
        });
    }
}
