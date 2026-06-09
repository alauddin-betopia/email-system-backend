<?php


namespace App\Http\Controllers\api\v1;

use App\Models\User;
use App\Models\Contact;
use App\Models\Campaign;
use App\Models\ContactGroup;
use App\Models\EmailTemplate;
use App\Models\EmailRecipient;
use App\Models\CampaignSchedule;
use App\Models\CampaignRecipient;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isSuperAdmin = $user->roles->contains('id', 1);
        $companyId = $user->company_id;

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */
        $users = $isSuperAdmin
            ? User::where('email', '!=', 'admin@example.com')->count()
            : User::where('company_id', $companyId)
                ->where('created_by', $user->id)
                ->count();

        /*
        |--------------------------------------------------------------------------
        | Contacts
        |--------------------------------------------------------------------------
        */
        $contactsQuery = Contact::query();

        if (!$isSuperAdmin) {
            $contactsQuery->where('company_id', $companyId)
                          ->where('created_by', $user->id);
        }

        $contacts = $contactsQuery->count();

        /*
        |--------------------------------------------------------------------------
        | Templates
        |--------------------------------------------------------------------------
        */
        $templatesQuery = EmailTemplate::query();

        if (!$isSuperAdmin) {
            $templatesQuery->where('company_id', $companyId)
                           ->where('created_by', $user->id);
        }

        $templates = $templatesQuery->count();

        /*
        |--------------------------------------------------------------------------
        | Campaigns
        |--------------------------------------------------------------------------
        */
        $campaignsQuery = Campaign::query();

        if (!$isSuperAdmin) {
            $campaignsQuery->where('company_id', $companyId)
                           ->where('created_by', $user->id);
        }

        $campaigns = $campaignsQuery->count();

        $campaignDraft = (clone $campaignsQuery)
            ->where('status', Campaign::STATUS_DRAFT)
            ->count();

        $campaignScheduled = (clone $campaignsQuery)
            ->where('status', Campaign::STATUS_SCHEDULED)
            ->count();

        $campaignCompleted = (clone $campaignsQuery)
            ->where('status', Campaign::STATUS_COMPLETED)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Contact Groups
        |--------------------------------------------------------------------------
        */
        $contactGroupsQuery = ContactGroup::query();

        if (!$isSuperAdmin) {
            $contactGroupsQuery->where('company_id', $companyId)
                               ->where('created_by', $user->id);
        }

        $contactGroups = $contactGroupsQuery->count();
        $topContactGroups = (clone $contactGroupsQuery)
            ->latest()
            ->limit(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Email Performance
        |--------------------------------------------------------------------------
        */
        $campaignRecipientQuery = CampaignRecipient::query();
        $emailRecipientQuery = EmailRecipient::query();

        if (!$isSuperAdmin) {
            $campaignRecipientQuery->whereHas('campaign', function ($q) use ($companyId, $user) {
                $q->where('company_id', $companyId)
                  ->where('created_by', $user->id);
            });

            $emailRecipientQuery->whereHas('emailModel', function ($q) use ($companyId, $user) {
                $q->where('company_id', $companyId)
                  ->where('created_by', $user->id);
            });
        }

        $totalRecipients =
            $campaignRecipientQuery->count() +
            $emailRecipientQuery->count();

        $emailsSent =
            (clone $campaignRecipientQuery)->where('status', 'sent')->count() +
            (clone $emailRecipientQuery)->where('status', 'sent')->count();

        $emailsPending =
            (clone $campaignRecipientQuery)->where('status', 'pending')->count() +
            (clone $emailRecipientQuery)->where('status', 'pending')->count();

        $emailsFailed =
            (clone $campaignRecipientQuery)->where('status', 'failed')->count() +
            (clone $emailRecipientQuery)->where('status', 'failed')->count();

        $deliveryRate = $totalRecipients > 0
            ? round(($emailsSent / $totalRecipients) * 100, 2)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Recent Campaigns
        |--------------------------------------------------------------------------
        */
        $recentCampaigns = (clone $campaignsQuery)
            ->latest()
            ->limit(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Upcoming Schedules
        |--------------------------------------------------------------------------
        */
        $upcomingSchedulesQuery = CampaignSchedule::query()
            ->with('campaign:id,name')
            ->where('status', 1)
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at');

        if (!$isSuperAdmin) {
            $upcomingSchedulesQuery->whereHas('campaign', function ($q) use ($companyId, $user) {
                $q->where('company_id', $companyId)
                  ->where('created_by', $user->id);
            });
        }

        $upcomingSchedules = $upcomingSchedulesQuery
            ->limit(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | JSON Response
        |--------------------------------------------------------------------------
        */
        return response()->json([
            'success' => true,
            'company_id' => $companyId,
            'created_by' => $user->id,
            'data' => [
                'overview' => [
                    'users' => $users,
                    'contacts' => $contacts,
                    'templates' => $templates,
                    'campaigns' => $campaigns,
                    'contact_groups' => $contactGroups,
                ],
                'campaign_status' => [
                    'draft' => $campaignDraft,
                    'scheduled' => $campaignScheduled,
                    'completed' => $campaignCompleted,
                ],
                'email_performance' => [
                    'total' => $totalRecipients,
                    'sent' => $emailsSent,
                    'pending' => $emailsPending,
                    'failed' => $emailsFailed,
                    'delivery_rate' => $deliveryRate,
                ],
                'recent_campaigns' => $recentCampaigns,
                'top_contact_groups' => $topContactGroups,
                'upcoming_schedules' => $upcomingSchedules,
            ]
        ]);
    }
}