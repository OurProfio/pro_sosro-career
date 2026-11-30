<?php

namespace App\Services;

use App\Mail\AcceptedHOMail;
use App\Mail\AcceptedKpwMail;
use App\Mail\DocumentCollectionMail;
use App\Mail\InterviewOfflineMail;
use App\Mail\InterviewOnlineMail;
use App\Mail\MedicalCheckUpMail;
use App\Mail\OfferingLetterMail;
use App\Mail\psikotesMail;
use App\Mail\RejectedMail;
use App\Mail\UserConfirmationMail;
use App\Models\Application;
use App\Models\UserConfirmation;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ApplicationNotificationService
{
    /**
     * Resolve and dispatch notification email for an application stage change.
     *
     * @param  array<string, mixed>  $data
     */
    public function sendStageNotification(Application $application, array $data, bool $queue = false): ?Mailable
    {
        $stage = $application->stage;
        if (! $stage) {
            return null;
        }

        $stageName = strtolower(trim($stage->name));
        $mailable = null;

        if (str_starts_with($stageName, 'interview') || $stageName === 'panel bod') {
            $isOnline = ($data['interview_type'] ?? $data['panel_bod_type'] ?? 'online') === 'online';
            $date = $data['interview_date'] ?? $data['panel_bod_date'] ?? date('Y-m-d');
            $time = $data['interview_time'] ?? $data['panel_bod_time'] ?? '09:00';

            if ($isOnline) {
                $link = $data['interview_link'] ?? $data['panel_bod_link'] ?? '';
                $mailable = new InterviewOnlineMail($application, $date, $time, $link);
            } else {
                $address = $data['interview_address'] ?? $data['panel_bod_address'] ?? '';
                $mailable = new InterviewOfflineMail($application, $date, $time, $address);
            }
        } elseif ($stageName === 'psikotes') {
            $mailable = new psikotesMail(
                application: $application,
                link: $data['psikotes_link'] ?? null,
                code: $data['psikotes_code'] ?? null,
                date: $data['psikotes_date'] ?? null,
                time: $data['psikotes_time'] ?? null,
            );
        } elseif ($stageName === 'mcu') {
            $mailable = new MedicalCheckUpMail(
                application: $application,
                date: $data['mcu_date'] ?? null,
                time: $data['mcu_time'] ?? null,
                location: $data['mcu_location'] ?? null,
                address: $data['mcu_address'] ?? null,
            );
        } elseif ($stageName === 'offering') {
            $mailable = new OfferingLetterMail($application);
        } elseif ($stageName === 'lengkapi dokumen') {
            $mailable = new DocumentCollectionMail(
                application: $application,
                deadline: $data['document_deadline'] ?? null,
            );
        } elseif ($stage->isUserConfirmation()) {
            return $this->sendUserConfirmation($application, $data['user_email']);
        }

        if ($mailable) {
            $this->dispatchEmail($application, $mailable, $queue);
        }

        return $mailable;
    }

    /**
     * Resolve and dispatch notification email for final application status change (accepted/rejected).
     */
    public function sendStatusNotification(Application $application, array $data): ?Mailable
    {
        $status = $data['status'] ?? $application->status;
        $mailable = null;

        if ($status === 'rejected') {
            $mailable = new RejectedMail($application);
        } elseif ($status === 'accepted') {
            $startDate = $data['start_date'] ?? date('Y-m-d');
            $workAddress = $data['work_address'] ?? '-';

            if (strtoupper((string) ($application->job->office->type ?? '')) === 'HO') {
                $mailable = new AcceptedHOMail($application, $startDate, $workAddress);
            } else {
                $mailable = new AcceptedKpwMail($application, $startDate, $workAddress);
            }
        }

        if ($mailable) {
            $this->dispatchEmail($application, $mailable);
        }

        return $mailable;
    }

    /**
     * Create (or reset) the user confirmation and email its tokenized link to the user.
     */
    protected function sendUserConfirmation(Application $application, string $email): UserConfirmationMail
    {
        $token = Str::random(64);

        $confirmation = UserConfirmation::updateOrCreate(
            ['application_id' => $application->id],
            [
                'email' => $email,
                'token' => hash('sha256', $token),
                'expires_at' => now()->addDays(7),
                'decision' => 'pending',
                'note' => null,
                'decided_at' => null,
            ]
        );

        $confirmation->setRelation('application', $application);

        $mailable = new UserConfirmationMail($confirmation, route('user-confirmation.show', $token));

        try {
            Mail::to($email)->send($mailable);
        } catch (Throwable $e) {
            Log::error('Failed to send user confirmation email: '.$e->getMessage(), [
                'application_id' => $application->id,
                'recipient' => $email,
            ]);
        }

        return $mailable;
    }

    /**
     * Dispatch email safely to the applicant, either immediately or through the queue.
     */
    protected function dispatchEmail(Application $application, Mailable $mailable, bool $queue = false): void
    {
        $application->loadMissing('applicant.user');

        $recipientEmail = $application->applicant?->user?->email ?? $application->applicant?->email;

        if (! $recipientEmail) {
            Log::warning('Recipient email not found for application ID: '.$application->id);

            return;
        }

        try {
            $pendingMail = Mail::to($recipientEmail);

            if ($queue) {
                $pendingMail->queue($mailable);
            } else {
                $pendingMail->send($mailable);
            }
        } catch (Throwable $e) {
            Log::error('Failed to send application email: '.$e->getMessage(), [
                'application_id' => $application->id,
                'recipient' => $recipientEmail,
                'mailable' => get_class($mailable),
            ]);
        }
    }
}
