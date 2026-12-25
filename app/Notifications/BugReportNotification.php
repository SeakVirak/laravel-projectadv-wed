<?php

namespace App\Notifications;

use App\Models\BugReport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BugReportNotification extends Notification
{
    use Queueable;

    public function __construct(
        public BugReport $bug,
        public array $notificationSummary,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'bug_id' => $this->bug->id,
            'bug_title' => $this->bug->title,
            'severity' => $this->bug->severity->value,
            'project_key' => $this->bug->project->key,
            'summary' => $this->notificationSummary,
        ];
    }

    /**
     * Get the users who should be notified for this bug.
     */
    public static function recipientsFor(BugReport $bug): array
    {
        $recipients = [];

        // PM and PO are always notified.
        foreach ($bug->project->users as $user) {
            if (in_array($user->role, ['admin', 'pm', 'product_owner'], true)) {
                $recipients[] = $user;
            }
        }

        // S1: also notify the related item's developer.
        if ($bug->isS1() && $bug->related_item_id && $bug->relatedItem) {
            $dev = $bug->relatedItem->assignee;
            if ($dev && ! in_array($dev, $recipients, true)) {
                $recipients[] = $dev;
            }
        }

        return $recipients;
    }
}
