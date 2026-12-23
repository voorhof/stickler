<?php

/** @noinspection DuplicatedCode */

namespace App\Filament\Actions;

use App\Models\User;
use Filament\Actions\BulkAction;
use Filament\Actions\Concerns\CanCustomizeProcess;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Number;
use Throwable;

class UnverifyEmailBulkAction extends BulkAction
{
    use CanCustomizeProcess;

    private int $successfulUnverifyCount = 0;

    public static function getDefaultName(): ?string
    {
        return 'unverifyEmailBulk';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('Unverify Email Address'));

        $this->modalHeading(fn (): string => __('Unverify selected :label', ['label' => $this->getTitleCasePluralModelLabel()]));

        $this->modalSubmitActionLabel(__('filament-actions::modal.actions.confirm.label'));

        $this->successNotification(function (Notification $notification): Notification {
            $count = $this->successfulUnverifyCount;

            return $notification
                ->title(__('Unverified :count :label', [
                    'count' => Number::format($count),
                    'label' => $count > 1 ? $this->getTitleCasePluralModelLabel() : $this->getTitleCaseModelLabel(),
                ]))
                ->success()
                ->sendToDatabase(auth()->user(), isEventDispatched: true);
        });

        $this->failureNotificationTitle(function (int $successCount, int $totalCount): string {
            if ($successCount) {
                return __(':count of :total :label updated', [
                    'count' => Number::format($successCount),
                    'total' => Number::format($totalCount),
                    'label' => $totalCount > 1 ? $this->getTitleCasePluralModelLabel() : $this->getTitleCaseModelLabel(),
                ]);
            }

            return __('Updating :label failed', [
                'label' => $totalCount > 1 ? $this->getTitleCasePluralModelLabel() : $this->getTitleCaseModelLabel(),
            ]);
        });

        $this->missingBulkAuthorizationFailureNotificationMessage(function (int $failureCount): string {
            return __('You don\'t have permission to update :count :label.', [
                'count' => Number::format($failureCount),
                'label' => $failureCount > 1 ? $this->getTitleCasePluralModelLabel() : $this->getTitleCaseModelLabel(),
            ]);
        });

        $this->missingBulkProcessingFailureNotificationMessage(function (int $failureCount): string {
            return __(':count :label could not be updated.', [
                'count' => Number::format($failureCount),
                'label' => $failureCount > 1 ? $this->getTitleCasePluralModelLabel() : $this->getTitleCaseModelLabel(),
            ]);
        });

        $this->defaultColor('warning');

        $this->icon(Heroicon::OutlinedEnvelope);

        $this->requiresConfirmation();

        $this->authorizeIndividualRecords('update');

        $this->modalIcon(Heroicon::OutlinedArrowDownOnSquareStack);

        $this->action(function (): void {
            $this->process(static function (UnverifyEmailBulkAction $action, EloquentCollection|Collection|LazyCollection $records): void {
                $action->successfulUnverifyCount = 0;

                if (! $action->shouldFetchSelectedRecords()) {
                    try {
                        $action->successfulUnverifyCount = $action->getSelectedRecordsQuery()
                            ->whereNotNull('email_verified_at')
                            ->update(['email_verified_at' => null]);
                    } catch (Throwable $exception) {
                        $action->reportCompleteBulkProcessingFailure();

                        report($exception);
                    }

                    return;
                }

                $isFirstException = true;

                $records->each(static function (User $record) use ($action, &$isFirstException): void {
                    if ($record->email_verified_at === null) {
                        return;
                    }

                    try {
                        $record->email_verified_at = null;

                        if (! $record->save()) {
                            $action->reportBulkProcessingFailure();

                            return;
                        }

                        activity()
                            ->performedOn($record)
                            ->event('updated')
                            ->log(__('Email unverified at'));

                        $action->successfulUnverifyCount++;
                    } catch (Throwable $exception) {
                        $action->reportBulkProcessingFailure();

                        if ($isFirstException) {
                            report($exception);

                            $isFirstException = false;
                        }
                    }
                });
            });
        });

        $this->deselectRecordsAfterCompletion();
    }
}
