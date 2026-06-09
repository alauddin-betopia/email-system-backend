<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\EmailRequest;
use App\Http\Responses\EmailResponseHandler;
use App\Models\Email;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use App\Jobs\SendEmailJob;
use App\Models\Contact;
use App\Models\EmailAttachment;
use App\Models\EmailRecipient;
use App\Models\SendLog;
use Illuminate\Support\Str;

class EmailService
{
    public function create(EmailRequest $request)
    {
        try {
            DB::beginTransaction();

            // 1️⃣ Create email
            $email = new Email();
            $email->uuid = (string) Str::uuid();
            $email->subject = $request->subject ?? null;
            $email->body = $request->body ?? null;
            $email->template_id = $request->template_id ?? null;
            $email->cc_emails = $request->cc_emails ?? [];
            $email->bcc_emails = $request->bcc_emails ?? [];
            $email->from_email = $request->from_email ?? null;
            $email->reply_to = $request->reply_to ?? null;
            $email->created_by = auth()->id();
            $email->updated_by = auth()->id();
            $email->company_id = $request->company_id ?? auth()->user()->company_id;
            $email->setting_smtp_id = $request->setting_smtp_id ?? null;

            $email->save();

            $email->code = 'MAIL-' . strtoupper(Str::random(6)) . '-' . $email->id;
            $email->save();

            // 2️⃣ Handle attachments
            $attachments = [];
            if ($request->hasFile('attachment')) {
                foreach ($request->file('attachment') as $file) {
                    if ($file instanceof \Illuminate\Http\UploadedFile) {
                        $path = $file->store('email_attachments', 'public');
                        $attachments[] = [
                            'path' => $path,
                            'name' => $file->getClientOriginalName(),
                            'mime' => $file->getMimeType(),
                            'size' => $file->getSize(),
                        ];

                        $email->attachments()->create([
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $path,
                            'file_size' => $file->getSize(),
                            'mime_type' => $file->getMimeType(),
                        ]);
                    }
                }
            }

            // 3️⃣ Handle recipients
            if ($request->has('contacts')) {
                $emailAddresses = array_unique($request->contacts);
                foreach ($emailAddresses as $emailAddress) {
                    $contact = Contact::firstOrCreate(
                        ['email' => $emailAddress],
                        [
                            'name' => strstr($emailAddress, '@', true),
                            'created_by' => auth()->id(),
                        ]
                    );

                    $recipient = EmailRecipient::firstOrCreate(
                        ['email_id' => $email->id, 'contact_id' => $contact->id],
                        ['email' => $contact->email, 'status' => 'pending', 'queued_at' => now()]
                    );

                    SendLog::firstOrCreate(
                        ['email_recipient_id' => $recipient->id],
                        [
                            'company_id' => $email->company_id,
                            'result' => 'queued',
                            'occurred_at' => now(),
                        ]
                    );

                    SendEmailJob::dispatch($email->id, $recipient->id, $attachments);
                }
            }

            DB::commit();

            return EmailResponseHandler::sendCreatedResponse(
                $email->load('attachments', 'recipients')
            );
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('EmailService create error: ' . $e->getMessage());
            return EmailResponseHandler::sendErrorResponse('Failed to create email: ' . $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            $query = Email::withCount('recipients')->with('attachments');

            if ($search) {
                $query->where('subject', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            }

            $data = $query->orderByDesc('id')->paginate($perPage);

            return EmailResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            return EmailResponseHandler::sendErrorResponse('Failed to fetch emails: ' . $e->getMessage());
        }
    }

    // public function show($id)
    // {
    //     try {
    //         $email = Email::with(['attachments', 'recipients.contact'])->find($id);
    //         if (!$email) {
    //             return EmailResponseHandler::sendErrorResponse('Email not found');
    //         }
    //         return EmailResponseHandler::sendFetchedResponse($email);
    //     } catch (\Exception $e) {
    //         return EmailResponseHandler::sendErrorResponse('Failed to fetch email: ' . $e->getMessage());
    //     }
    // }



    public function show($id)
    {
        try {
            $email = Email::with([
                'attachments',
                'template',
            ])->withCount('emailEvents')
                ->find($id);

            if (!$email) {
                return EmailResponseHandler::sendErrorResponse('Email not found');
            }

            // Email stats per email
            $emailStats = \DB::table('email_events')
                ->selectRaw('event_type, COUNT(*) as total')
                ->where('email_id', $id)
                ->groupBy('event_type')
                ->pluck('total', 'event_type');

            $email->email_stats = $emailStats;

            // Assign emailEvents to each recipient.contact filtered by their email
            // $campaign->recipients->each(function ($recipient) {
            //     $email = $recipient->contact->email ?? null;

            //     if ($email) {
            //         $recipient->contact->email_event_types = $recipient->emailEvents
            //             ->where('recipient_email', $email)
            //             ->pluck('event_type')
            //             ->values();
            //     } else {
            //         $recipient->contact->email_event_types = collect();
            //     }

            //     unset($recipient->emailEvents); // remove full events to keep response clean
            // });

            return EmailResponseHandler::sendFetchedResponse($email);
        } catch (\Exception $e) {
            return EmailResponseHandler::sendErrorResponse('An error occurred: ' . $e->getMessage());
        }
    }



    public function showCampaignRecipients(Request $request, $id)
    {
        try {

            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            // Fetch campaign WITHOUT recipients first
            $email = Email::with([
                'attachments',
                // 'schedule',
                'template'
            ])->withCount('emailEvents')
                ->find($id);

            if (!$email) {
                return EmailResponseHandler::sendErrorResponse('Email not found');
            }

            // dd($email);
            /*
        |--------------------------------------------------------------------------
        | Paginate Recipients + Search Only Contact
        |--------------------------------------------------------------------------
        */
            $recipientsQuery = EmailRecipient::where('email_id', $id)
                ->with(['contact', 'emailEvents'])
                ->when($search, function ($query) use ($search) {
                    $query->whereHas('contact', function ($q) use ($search) {
                        $q->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('email', 'ILIKE', "%{$search}%")
                            ->orWhere('phone_number', 'ILIKE', "%{$search}%");
                    });
                })
                ->paginate($perPage);

            /*
        |--------------------------------------------------------------------------
        | Email Email Stats
        |--------------------------------------------------------------------------
        */

            $emailStats = DB::table('email_events')
                ->selectRaw('event_type, COUNT(*) as total')
                ->where('email_id', $id)
                ->groupBy('event_type')
                ->pluck('total', 'event_type');

            $email->email_stats = $emailStats;

            /*
        |--------------------------------------------------------------------------
        | Transform Recipients (Keep Parent Intact)
        |--------------------------------------------------------------------------
        */

            $recipientsQuery->getCollection()->each(function ($recipient) {

                $email = $recipient->email ?? null;

                if ($email) {
                    $recipient->email_event_types = $recipient->emailEvents
                        ->where('recipient_email', $email)
                        ->pluck('event_type')
                        ->values();
                } else {
                    $recipient->email_event_types = collect();
                }

                unset($recipient->emailEvents);
            });

            $recipientsQuery->total();
            $email->total_recipients = $recipientsQuery->total();
            /*
        |--------------------------------------------------------------------------
        | Attach Paginated Recipients Separately
        |--------------------------------------------------------------------------
        */

            $email->recipients = $recipientsQuery;

            return EmailResponseHandler::sendFetchedResponse($email);
        } catch (\Exception $e) {
            return EmailResponseHandler::sendErrorResponse(
                'An error occurred: ' . $e->getMessage()
            );
        }
    }

    public function update(EmailRequest $request, $id)
    {
        try {
            $email = Email::find($id);
            if (!$email) {
                return EmailResponseHandler::sendErrorResponse('Email not found');
            }

            DB::beginTransaction();

            $email->subject = $request->subject ?? $email->subject;
            $email->body = $request->body ?? $email->body;
            $email->template_id = $request->template_id ?? $email->template_id;
            $email->cc_emails = $request->cc_emails ?? $email->cc_emails;
            $email->bcc_emails = $request->bcc_emails ?? $email->bcc_emails;
            $email->from_email = $request->from_email ?? $email->from_email;
            $email->reply_to = $request->reply_to ?? $email->reply_to;
            $email->updated_by = auth()->id();
            $email->setting_smtp_id = $request->setting_smtp_id ?? null;
            $email->save();

            // Optional: sync new recipients or attachments if provided
            if ($request->has('contacts')) {
                $recipientIds = [];
                foreach (array_unique($request->contacts) as $emailAddress) {
                    $contact = Contact::firstOrCreate(
                        ['email' => $emailAddress],
                        [
                            'name' => strstr($emailAddress, '@', true),
                            'created_by' => auth()->id(),
                        ]
                    );
                    $recipient = EmailRecipient::firstOrCreate(
                        ['email_id' => $email->id, 'contact_id' => $contact->id],
                        ['email' => $contact->email, 'status' => 'pending', 'queued_at' => now()]
                    );
                    $recipientIds[] = $recipient->id;
                }
            }

            DB::commit();

            return EmailResponseHandler::sendUpdatedResponse($email->load('attachments', 'recipients.contact'));
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('EmailService update error: ' . $e->getMessage());
            return EmailResponseHandler::sendErrorResponse('Failed to update email: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $email = Email::find($id);
            if (!$email) {
                return EmailResponseHandler::sendErrorResponse('Email not found');
            }
            $email->delete();
            return EmailResponseHandler::sendDeletedResponse($email);
        } catch (\Exception $e) {
            return EmailResponseHandler::sendErrorResponse('Failed to delete email: ' . $e->getMessage());
        }
    }

    public function download($emailId, $attachmentId)
    {
        $attachment = EmailAttachment::where('email_id', $emailId)
            ->where('id', $attachmentId)
            ->first();

        if (!$attachment) {
            return response()->json(['message' => 'File not found.'], 404);
        }

        $filePath = $attachment->file_path;

        if (!$filePath || !\Storage::disk('public')->exists($filePath)) {
            $fallbackPath = 'email_attachments/' . $attachment->file_name;
            if (\Storage::disk('public')->exists($fallbackPath)) {
                $filePath = $fallbackPath;
            } else {
                return response()->json(['message' => 'File not found.'], 404);
            }
        }

        $fullPath = \Storage::disk('public')->path($filePath);
        $mime = $attachment->mime_type;

        return response()->file($fullPath, [
            'Content-Type' => $mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline',
        ]);
    }

    // Optionally, add method to fetch email recipients for DataTables
    public function get_recipients($emailId)
    {
        try {
            $recipients = EmailRecipient::with('contact')->where('email_id', $emailId)->get();
            return EmailResponseHandler::sendFetchedResponse($recipients);
        } catch (\Exception $e) {
            return EmailResponseHandler::sendErrorResponse('Failed to fetch recipients: ' . $e->getMessage());
        }
    }
}
