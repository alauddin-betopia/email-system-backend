<?php

namespace App\Http\Services;

use App\Http\Enums\SystemMessages;
use App\Http\Requests\CampaignRequest;
use App\Http\Responses\CampaignResponseHandler;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Helpers\Helper;
use App\Models\CampaignGroup;
use App\Models\CampaignRecipient;
use App\Models\CampaignSchedule;
use App\Models\ContactGroupContact;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;
use Illuminate\Validation\ValidationException;

class CampaignService
{
    // public function create(CampaignRequest $request)
    // {
    //     try {
    //         DB::beginTransaction();

    //         $campaign = new Campaign();
    //         $campaign->uuid = (string) Str::uuid();
    //         $campaign->name = $request->name ?? null;
    //         $campaign->subject = $request->subject ?? null;
    //         $campaign->email_template_id = $request->email_template_id ?? null;
    //         $campaign->status = $request->status ?? null;
    //         $campaign->cc_emails = $request->cc_emails ?? null;
    //         $campaign->created_by = $request->created_by ?? null;
    //         $campaign->updated_by = $request->updated_by ?? null;
    //         $campaign->company_id = $request->company_id ?? null;
    //         $campaign->save();

    //         // Example custom ID generation
    //         $campaign->code = Helper::generateFormattedID(strtoupper(substr('Campaign', 0, 4)), $campaign->id);
    //         $campaign->save();



    //         DB::commit();
    //         return CampaignResponseHandler::sendCreatedResponse($campaign);
    //     } catch (\Exception $e) {
    //         \Log::error('Campaign creation error: ' . $e->getMessage());
    //         return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
    //     }
    // }

    public function create(CampaignRequest $request)
    {
        DB::beginTransaction();

        try {
            $campaign = new Campaign();
            $campaign->uuid = (string) Str::uuid();
            $campaign->name = $request->name ?? null;
            $campaign->subject = $request->subject ?? null;
            $campaign->email_template_id = $request->email_template_id ?? null;
            $campaign->status = $request->status ?? Campaign::STATUS_DRAFT;
            $campaign->cc_emails = $request->cc_emails ?? null;
            $campaign->created_by = Auth::id();
            $campaign->updated_by = Auth::id();
            $campaign->company_id = $request->company_id ?? null;
            $campaign->setting_smtp_id = $request->setting_smtp_id ?? null;
            $campaign->save();

            // Generate formatted code
            $campaign->code = Helper::generateFormattedID(
                strtoupper(substr('Campaign', 0, 4)),
                $campaign->id
            );
            $campaign->save();

            // Handle Attachments
            // if ($request->hasFile('attachment')) {

            //     foreach ($request->file('attachment') as $file) {

            //         if ($file instanceof \Illuminate\Http\UploadedFile) {

            //             $fileName = $this->storeAttachment($file);

            //             $campaign->attachments()->create([
            //                 'file_name'  => $fileName,
            //                 'created_by' => Auth::id(),
            //                 'updated_by' => Auth::id(),
            //             ]);
            //         }
            //     }
            // }


            // if ($request->hasFile('attachment')) {

            //     // Directory path (same structure pattern)
            //     $directory = "companies/{$campaign->company_id}/campaigns/{$campaign->id}";

            //     foreach ($request->file('attachment') as $file) {

            //         if ($file instanceof \Illuminate\Http\UploadedFile) {

            //             $extension = $file->getClientOriginalExtension();
            //             $epoch = time();
            //             $uuid = Str::uuid()->toString();

            //             $fileName = "campaign_attachment_{$uuid}_{$epoch}.{$extension}";

            //             $filePath = $file->storeAs(
            //                 $directory,
            //                 $fileName,
            //                 'public'
            //             );

            //             $campaign->attachments()->create([
            //                 'file_name'  => $filePath, // store path not just name
            //                 'created_by' => Auth::id(),
            //                 'updated_by' => Auth::id(),
            //             ]);
            //         }
            //     }
            // }

            // Handle Attachments
            if ($request->hasFile('attachment')) {

                $directory = "companies/{$campaign->company_id}/campaigns/{$campaign->id}";

                foreach ($request->file('attachment') as $file) {

                    if ($file instanceof \Illuminate\Http\UploadedFile) {

                        $originalName = $file->getClientOriginalName();
                        $extension    = $file->getClientOriginalExtension();
                        $mimeType     = $file->getClientMimeType();
                        $fileSize     = $file->getSize();
                        $epoch        = time();

                        // Unique storage filename: originalName + campaignId + epoch + .extension
                        $storedFileName = $originalName . '_' . $campaign->id . '_' . $epoch . '.' . $extension;


                        $filePath = $file->storeAs(
                            $directory,
                            $storedFileName,
                            'public'
                        );

                        $campaign->attachments()->create([
                            'file_name'     => $storedFileName,   // stored filename
                            'original_name' => $originalName,     // user-visible name
                            'file_path'     => $filePath,         // full storage path
                            'file_ext'      => $extension,
                            'file_size'     => $fileSize,
                            'mime_type'     => $mimeType,
                        ]);
                    }
                }
            }

            DB::commit();

            return CampaignResponseHandler::sendCreatedResponse(
                $campaign->fresh('attachments')
            );
        } catch (Throwable $e) {

            DB::rollBack();

            \Log::error('Campaign creation error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'An error occurred ' . $e
            ], 500);
        }
    }


    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');
            $status = $request->get('status', '');

            // Fetch campaigns with attachments, recipients, and schedules
            $data = Campaign::with(['attachments', 'recipients', 'schedule'])
                ->when($search, function ($query, $search) {
                    return $query->where('name', 'ILIKE', "%{$search}%")
                        ->orWhere('status', 'ILIKE', "%{$search}%")
                        ->orWhere('subject', 'ILIKE', "%{$search}%");
                })
                ->when($status, function ($query, $status) {
                    return $query->where('status', $status);
                })
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return CampaignResponseHandler::sendFetchedResponse($data);
        } catch (\Exception $e) {
            \Log::error('Campaign index fetch error: ' . $e->getMessage());
            return CampaignResponseHandler::sendErrorResponse('An error occurred');
        }
    }

    public function show($id)
    {
        try {
            $campaign = Campaign::with([
                'attachments',
                'schedule',
                // 'recipients.contact',
                'template',
                // 'recipients.emailEvents' => function ($query) {
                //     $query->select('id', 'event_type', 'campaign_id', 'recipient_email');
                // }
            ])->withCount('emailEvents')
                ->find($id);

            if (!$campaign) {
                return CampaignResponseHandler::sendErrorResponse('Campaign not found');
            }

            // Email stats per campaign
            $emailStats = \DB::table('campaign_email_events')
                ->selectRaw('event_type, COUNT(*) as total')
                ->where('campaign_id', $id)
                ->groupBy('event_type')
                ->pluck('total', 'event_type');

            $campaign->email_stats = $emailStats;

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

            return CampaignResponseHandler::sendFetchedResponse($campaign);
        } catch (\Exception $e) {
            return CampaignResponseHandler::sendErrorResponse('An error occurred: ' . $e->getMessage());
        }
    }


    public function showCampaignRecipients(Request $request, $id)
    {
        try {

            $perPage = $request->get('per_page', 10);
            $search = $request->get('search', '');

            // Fetch campaign WITHOUT recipients first
            $campaign = Campaign::with([
                'attachments',
                'schedule',
                'template'
            ])->withCount('emailEvents')
                ->find($id);

            if (!$campaign) {
                return CampaignResponseHandler::sendErrorResponse('Campaign not found');
            }

            /*
        |--------------------------------------------------------------------------
        | Paginate Recipients + Search Only Contact
        |--------------------------------------------------------------------------
        */

            $recipientsQuery = $campaign->recipients()
                ->with(['contact', 'emailEvents' => function ($query) {
                    $query->select('id', 'event_type', 'campaign_id', 'recipient_email');
                }])
                ->when($search, function ($query, $search) {
                    $query->whereHas('contact', function ($q) use ($search) {
                        $q->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('email', 'ILIKE', "%{$search}%")
                            ->orWhere('phone_number', 'ILIKE', "%{$search}%");
                    });
                })
                ->paginate($perPage);

            $recipientsQuery->total();
            /*
        |--------------------------------------------------------------------------
        | Campaign Email Stats
        |--------------------------------------------------------------------------
        */

            $emailStats = DB::table('campaign_email_events')
                ->selectRaw('event_type, COUNT(*) as total')
                ->where('campaign_id', $id)
                ->groupBy('event_type')
                ->pluck('total', 'event_type');

            $campaign->email_stats = $emailStats;

            /*
        |--------------------------------------------------------------------------
        | Transform Recipients (Keep Parent Intact)
        |--------------------------------------------------------------------------
        */

            $recipientsQuery->getCollection()->each(function ($recipient) {

                $email = $recipient->contact->email ?? null;

                if ($email) {
                    $recipient->contact->email_event_types = $recipient->emailEvents
                        ->where('recipient_email', $email)
                        ->pluck('event_type')
                        ->values();
                } else {
                    $recipient->contact->email_event_types = collect();
                }

                unset($recipient->emailEvents);
            });

            /*
        |--------------------------------------------------------------------------
        | Attach Paginated Recipients Separately
        |--------------------------------------------------------------------------
        */

            $campaign->recipients = $recipientsQuery;

            $campaign->total_recipients = $recipientsQuery->total();
            return CampaignResponseHandler::sendFetchedResponse($campaign);
        } catch (\Exception $e) {
            return CampaignResponseHandler::sendErrorResponse(
                'An error occurred: ' . $e->getMessage()
            );
        }
    }
    public function update(CampaignRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $campaign = Campaign::find($id);

            if (!$campaign) {
                return CampaignResponseHandler::sendErrorResponse('Campaign not found');
            }

            $campaign->name = $request->name ?? $campaign->name;
            $campaign->subject = $request->subject ?? $campaign->subject;
            $campaign->email_template_id = $request->email_template_id ?? $campaign->email_template_id;
            $campaign->status = $request->status ?? $campaign->status;
            $campaign->cc_emails = $request->cc_emails ?? $campaign->cc_emails;
            $campaign->updated_by = Auth::id();
            $campaign->company_id = $request->company_id ?? $campaign->company_id;
            $campaign->setting_smtp_id = $request->setting_smtp_id ?? null;
            $campaign->save();

            // Handle Attachments (Replace Mode)
            // if ($request->hasFile('attachment')) {

            //     // Delete old files physically
            //     foreach ($campaign->attachments as $oldAttachment) {
            //         \Storage::disk('public')->delete($oldAttachment->file_name);
            //     }

            //     // Delete old DB records
            //     $campaign->attachments()->delete();

            //     // Insert new ones
            //     foreach ($request->file('attachment') as $file) {

            //         if ($file instanceof \Illuminate\Http\UploadedFile) {

            //             $fileName = $this->storeAttachment($file);

            //             $campaign->attachments()->create([
            //                 'file_name'  => $fileName,
            //                 'created_by' => Auth::id(),
            //                 'updated_by' => Auth::id(),
            //             ]);
            //         }
            //     }
            // }

            // Handle Attachments (Replace Mode)
            if ($request->hasFile('attachment')) {

                $directory = "companies/{$campaign->company_id}/campaigns/{$campaign->id}";

                // Delete old physical files
                foreach ($campaign->attachments as $oldAttachment) {
                    if ($oldAttachment->file_path && \Storage::disk('public')->exists($oldAttachment->file_path)) {
                        \Storage::disk('public')->delete($oldAttachment->file_path);
                    }
                }

                // Delete old DB records
                $campaign->attachments()->delete();

                // Upload new files
                foreach ($request->file('attachment') as $file) {

                    if ($file instanceof \Illuminate\Http\UploadedFile) {

                        $originalName = $file->getClientOriginalName();
                        $extension    = $file->getClientOriginalExtension();
                        $mimeType     = $file->getClientMimeType();
                        $fileSize     = $file->getSize();
                        $epoch        = time();

                        // Unique storage filename: originalName + campaignId + epoch + .extension
                        $storedFileName = $originalName . '_' . $campaign->id . '_' . $epoch . '.' . $extension;


                        $filePath = $file->storeAs(
                            $directory,
                            $storedFileName,
                            'public'
                        );

                        $campaign->attachments()->create([
                            'file_name'     => $storedFileName,   // stored filename
                            'original_name' => $originalName,     // real user name
                            'file_path'     => $filePath,         // full storage path
                            'file_ext'      => $extension,
                            'file_size'     => $fileSize,
                            'mime_type'     => $mimeType,
                        ]);
                    }
                }
            }

            // // Handle Attachments (Replace Mode)
            // if ($request->hasFile('attachment')) {

            //     $directory = "companies/{$campaign->company_id}/campaigns/{$campaign->id}";

            //     // Delete old physical files
            //     foreach ($campaign->attachments as $oldAttachment) {
            //         if (\Storage::disk('public')->exists($oldAttachment->file_name)) {
            //             \Storage::disk('public')->delete($oldAttachment->file_name);
            //         }
            //     }

            //     // Delete old DB records
            //     $campaign->attachments()->delete();

            //     // Upload new files
            //     foreach ($request->file('attachment') as $file) {

            //         if ($file instanceof \Illuminate\Http\UploadedFile) {

            //             $extension = $file->getClientOriginalExtension();
            //             $epoch = time();
            //             $uuid = Str::uuid()->toString();

            //             $fileName = "campaign_attachment_{$uuid}_{$epoch}.{$extension}";

            //             $filePath = $file->storeAs(
            //                 $directory,
            //                 $fileName,
            //                 'public'
            //             );

            //             $campaign->attachments()->create([
            //                 'file_name'  => $filePath,
            //                 'created_by' => Auth::id(),
            //                 'updated_by' => Auth::id(),
            //             ]);
            //         }
            //     }
            // }

            DB::commit();

            return CampaignResponseHandler::sendUpdatedResponse(
                $campaign->fresh('attachments')
            );
        } catch (Throwable $e) {

            DB::rollBack();

            \Log::error('Campaign update error', [
                'campaign_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'An error occurred'
            ], 500);
        }
    }

    public function storeAttachment($attachment)
    {
        // Store inside storage/app/public/campaigns
        $path = $attachment->store('campaigns', 'public');
        return $path; // Save in DB
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $campaign = Campaign::find($id);

            if (!$campaign) {
                return CampaignResponseHandler::sendErrorResponse('Campaign not found');
            }

            // Delete Recipients
            CampaignRecipient::where('campaign_id', $id)->delete();

            // Delete Schedule
            CampaignSchedule::where('campaign_id', $id)->delete();

            // Delete Groups
            CampaignGroup::where('campaign_id', $id)->delete();

            // Delete Attachments (Physical + DB)
            foreach ($campaign->attachments as $attachment) {
                $path = $attachment->file_path ?? $attachment->file_name;
                if ($path && \Storage::disk('public')->exists($path)) {
                    \Storage::disk('public')->delete($path);
                }
            }

            $campaign->attachments()->delete();

            // Finally delete campaign
            $campaign->delete();

            DB::commit();

            return CampaignResponseHandler::sendDeletedResponse($campaign);
        } catch (Throwable $e) {

            DB::rollBack();

            \Log::error('Campaign delete error', [
                'campaign_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'An error occurred'
            ], 500);
        }
    }


    public function storeRecipients(Request $request, Campaign $campaign)
    {
        \Log::info('Campaign recipient store started', [
            'campaign_id' => $campaign->id,
            'user_id' => Auth::id(),
            'payload' => $request->all(),
        ]);

        try {

            DB::beginTransaction();

            // ✅ Manual validator to prevent redirect responses
            $validator = \Validator::make($request->all(), [
                'contact_ids' => 'nullable|array',
                'contact_ids.*' => 'exists:contacts,id',
                'contact_group_id' => 'nullable|array',
                'contact_group_id.*' => 'exists:contact_groups,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();

            $contactIds = collect($validated['contact_ids'] ?? [])
                ->map(fn($id) => (int) $id)
                ->unique();

            $groupIds = collect($validated['contact_group_id'] ?? []);

            // ✅ Optional: Ensure at least one is provided
            if ($contactIds->isEmpty() && $groupIds->isEmpty()) {
                return response()->json([
                    'message' => 'Please select at least one contact or group.'
                ], 422);
            }

            // Remove old relations
            CampaignRecipient::where('campaign_id', $campaign->id)->delete();
            CampaignGroup::where('campaign_id', $campaign->id)->delete();

            // Insert groups
            if ($groupIds->isNotEmpty()) {

                $groupData = $groupIds->map(fn($gid) => [
                    'campaign_id' => $campaign->id,
                    'contact_group_id' => $gid,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])->toArray();

                CampaignGroup::insert($groupData);

                $groupContactIds = ContactGroupContact::whereIn('contact_group_id', $groupIds)
                    ->pluck('contact_id');

                $contactIds = $contactIds->merge($groupContactIds)->unique();
            }

            // Insert recipients
            if ($contactIds->isNotEmpty()) {

                $recipientData = $contactIds->map(fn($id) => [
                    'campaign_id' => $campaign->id,
                    'contact_id' => $id,
                    'status' => CampaignRecipient::STATUS_PENDING,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => Auth::id(),
                ])->toArray();

                CampaignRecipient::insert($recipientData);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Recipients saved successfully!'
            ], 200);
        } catch (\Throwable $e) {

            DB::rollBack();

            \Log::error('Campaign recipient store failed', [
                'campaign_id' => $campaign->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage() // remove in production if needed
            ], 500);
        }
    }

    public function storeSchedule(Request $request, Campaign $campaign)
    {
        DB::beginTransaction();

        try {
            $timezone = $request->timezone ?? config('app.timezone');
            $status = $request->status;
            $userId = Auth::id();

            $data = [
                'campaign_id' => $campaign->id,
                'created_by'  => $userId,
                'status'      => $status,
                'timezone'    => $timezone,
            ];

            // Update campaign status
            $campaign->update([
                'status' => $status
                    ? Campaign::STATUS_SCHEDULED
                    : Campaign::STATUS_DRAFT
            ]);

            if ($request->schedule_type === 'recurring') {

                $recurringMap = [
                    'daily'   => 'day',
                    'weekly'  => 'week',
                    'monthly' => 'month',
                    'yearly'  => 'year',
                ];

                $intervalUnit = $recurringMap[$request->recurring_type] ?? null;

                if (!$intervalUnit) {
                    throw new \Exception('Invalid recurring type.');
                }

                $data['schedule_type']  = 'recurring';
                $data['recurring_type'] = $request->recurring_type;
                $data['recur_datetime'] = "1 {$intervalUnit}";
                $data['scheduled_at']   = null;
                $data['next_run_at']    = Carbon::now($timezone)
                    ->add(1, $intervalUnit)
                    ->toDateTimeString();
            } else {

                $scheduledAt = Carbon::parse($request->scheduled_at, $timezone);

                $data['schedule_type']  = 'one_time';
                $data['scheduled_at']   = $scheduledAt->toDateTimeString();
                $data['recurring_type'] = null;
                $data['recur_datetime'] = null;
                $data['next_run_at']    = null;
            }

            CampaignSchedule::updateOrCreate(
                ['campaign_id' => $campaign->id],
                $data
            );

            DB::commit();

            return response()->json(['message' => 'Schedule saved successfully!'], 200);
        } catch (Throwable $e) {
            DB::rollBack();

            \Log::error('Campaign schedule error', [
                'campaign_id' => $campaign->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['message' => 'Failed to save schedule.'], 500);
        }
    }

    public function updateSchedule($request, Campaign $campaign)
    {
        try {
            DB::transaction(function () use ($request, $campaign) {

                $timezone = $request->timezone ?? config('app.timezone');
                $status   = $request->status;
                $userId   = Auth::id();

                $data = [
                    'campaign_id' => $campaign->id,
                    'created_by'  => $userId,
                    'status'      => $status,
                    'timezone'    => $timezone,
                ];

                // 🚀 If campaign should start immediately
                if ($status) {
                    $campaign->update([
                        'status' => Campaign::STATUS_RUNNING
                    ]);
                }

                // 🔁 Recurring schedule
                if ($request->schedule_type === 'recurring') {

                    $recurringMap = [
                        'daily'   => 'day',
                        'weekly'  => 'week',
                        'monthly' => 'month',
                        'yearly'  => 'year',
                    ];

                    $recurringType = $request->recurring_type;

                    if (!array_key_exists($recurringType, $recurringMap)) {
                        throw ValidationException::withMessages([
                            'recurring_type' => 'Invalid recurring type.',
                        ]);
                    }

                    $intervalUnit = $recurringMap[$recurringType];

                    $data['schedule_type']  = 'recurring';
                    $data['recurring_type'] = $recurringType;
                    $data['recur_datetime'] = "1 {$intervalUnit}";
                    $data['scheduled_at']   = null;
                    $data['next_run_at']    = Carbon::now($timezone)
                        ->add(1, $intervalUnit)
                        ->toDateTimeString();
                }
                // ⏰ One-time schedule
                else {

                    $scheduledAt = Carbon::parse(
                        $request->scheduled_at,
                        $timezone
                    );

                    $data['schedule_type']  = 'one_time';
                    $data['scheduled_at']   = $scheduledAt->toDateTimeString();
                    $data['recurring_type'] = null;
                    $data['recur_datetime'] = null;
                    $data['next_run_at']    = null;
                }

                CampaignSchedule::updateOrCreate(
                    ['campaign_id' => $campaign->id],
                    $data
                );
            });

            return response()->json([
                'message' => 'Schedule saved successfully!',
            ], 200);
        } catch (ValidationException $e) {

            return response()->json([
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {

            DB::rollBack();

            throw $e; // handled in controller
        }
    }

    // public function download($campaignId, $filename)
    // {
    //     $filePath = "companies/campaigns/{$campaignId}/{$filename}";

    //     if (\Storage::disk('public')->exists($filePath)) {
    //         return \Storage::disk('public')->download($filePath);
    //     }

    //     return response()->json([
    //         'message' => 'File not found.'
    //     ], 404);
    // }


    public function download($campaignId, $filename)
    {
        // Remove double slashes if any and use the exact DB path
        $filePath = "companies/campaigns/{$campaignId}/{$filename}";

        if (\Storage::disk('public')->exists($filePath)) {
            $fullPath = \Storage::disk('public')->path($filePath);

            // Optional: Extract original filename (remove _id_epoch before extension)
            $originalName = preg_replace('/_\d+(\.[^.]+)$/', '$1', basename($filePath));

            return response()->download($fullPath, $originalName);
        }

        return response()->json([
            'message' => 'File not found.'
        ], 404);
    }
}
