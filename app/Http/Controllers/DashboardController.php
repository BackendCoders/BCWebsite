<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Career;
use App\Models\CareerApplication;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'categoryCount' => Category::count(),
            'blogCount' => Blog::count(),
            'serviceCount' => Service::count(),
            'careerCount' => Career::count(),
            'applicationCount' => CareerApplication::count(),
            'contactCount' => Contact::count(),
            'projectCount' => Project::count(),

            'recentCategories' => Category::latest()->take(5)->get(),
            'recentBlogs' => Blog::latest()->take(5)->get(),
            'recentCareers' => Career::latest()->take(5)->get(),
            'recentApplications' => CareerApplication::latest()->take(5)->get(),
            'recentContacts' => Contact::latest()->take(5)->get(),
            'recentProjects' => Project::latest()->take(6)->get(),
            'recentServices' => Service::latest()->take(6)->get(),
            'reviewStats' => $this->getReviewStats(),
        ]);
    }

    /**
     * Unified Submissions Dashboard with advanced filtering and visitor tracking.
     */
    public function submissions(Request $request)
    {
        $formType = $request->input('form_type', 'all');
        $ipAddress = trim((string) $request->input('ip_address'));
        $visitorId = trim((string) $request->input('visitor_id'));
        $name = trim((string) $request->input('name'));
        $email = trim((string) $request->input('email'));
        $submissionId = trim((string) $request->input('submission_id'));
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $search = trim((string) $request->input('search'));

        // Query Contacts
        $contactQuery = Contact::query();
        if ($submissionId !== '') {
            $contactQuery->where('id', $submissionId);
        }
        if ($ipAddress !== '') {
            $contactQuery->where('ip_address', 'like', "%{$ipAddress}%");
        }
        if ($visitorId !== '') {
            $contactQuery->where('visitor_id', 'like', "%{$visitorId}%");
        }
        if ($name !== '') {
            $contactQuery->where(function ($q) use ($name) {
                $q->where('first_name', 'like', "%{$name}%")
                  ->orWhere('last_name', 'like', "%{$name}%");
            });
        }
        if ($email !== '') {
            $contactQuery->where('email', 'like', "%{$email}%");
        }
        if ($dateFrom) {
            $contactQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $contactQuery->whereDate('created_at', '<=', $dateTo);
        }
        if ($search !== '') {
            $contactQuery->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhere('visitor_id', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        // Query Career Applications
        $appQuery = CareerApplication::query();
        if ($submissionId !== '') {
            $appQuery->where('id', $submissionId);
        }
        if ($ipAddress !== '') {
            $appQuery->where('ip_address', 'like', "%{$ipAddress}%");
        }
        if ($visitorId !== '') {
            $appQuery->where('visitor_id', 'like', "%{$visitorId}%");
        }
        if ($name !== '') {
            $appQuery->where('full_name', 'like', "%{$name}%");
        }
        if ($email !== '') {
            $appQuery->where('email', 'like', "%{$email}%");
        }
        if ($dateFrom) {
            $appQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $appQuery->whereDate('created_at', '<=', $dateTo);
        }
        if ($search !== '') {
            $appQuery->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhere('visitor_id', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        $contacts = ($formType === 'career') ? collect() : $contactQuery->latest('id')->get();
        $applications = ($formType === 'contact') ? collect() : $appQuery->latest('id')->get();

        // Calculate counts for visitor IDs to display submission frequency
        $allVisitorIds = $contacts->pluck('visitor_id')->merge($applications->pluck('visitor_id'))->filter()->unique()->values();
        $visitorCounts = [];
        if ($allVisitorIds->isNotEmpty()) {
            $contactCounts = Contact::whereIn('visitor_id', $allVisitorIds)->selectRaw('visitor_id, count(*) as total')->groupBy('visitor_id')->pluck('total', 'visitor_id');
            $appCounts = CareerApplication::whereIn('visitor_id', $allVisitorIds)->selectRaw('visitor_id, count(*) as total')->groupBy('visitor_id')->pluck('total', 'visitor_id');

            foreach ($allVisitorIds as $vId) {
                $visitorCounts[$vId] = ($contactCounts[$vId] ?? 0) + ($appCounts[$vId] ?? 0);
            }
        }

        // Map unified item format
        $unifiedItems = collect();

        foreach ($contacts as $c) {
            $unifiedItems->push((object) [
                'type' => 'Contact',
                'type_badge' => 'Contact Form',
                'id' => $c->id,
                'raw_model' => $c,
                'name' => $c->full_name,
                'email' => $c->email,
                'phone' => $c->phone,
                'ip_address' => $c->ip_address,
                'visitor_id' => $c->visitor_id,
                'browser' => $c->browser,
                'os' => $c->os,
                'device_type' => $c->device_type,
                'visitor_count' => $c->visitor_id ? ($visitorCounts[$c->visitor_id] ?? 1) : 1,
                'status' => $c->status ?? 'new',
                'created_at' => $c->created_at,
                'detail_url' => route('contacts.show', $c),
                'delete_url' => route('contacts.destroy', $c),
                'extra' => $c->message,
            ]);
        }

        foreach ($applications as $a) {
            $unifiedItems->push((object) [
                'type' => 'Career',
                'type_badge' => 'Career Application',
                'id' => $a->id,
                'raw_model' => $a,
                'name' => $a->full_name,
                'email' => $a->email,
                'phone' => $a->phone,
                'ip_address' => $a->ip_address,
                'visitor_id' => $a->visitor_id,
                'browser' => $a->browser,
                'os' => $a->os,
                'device_type' => $a->device_type,
                'visitor_count' => $a->visitor_id ? ($visitorCounts[$a->visitor_id] ?? 1) : 1,
                'status' => $a->status ?? 'new',
                'created_at' => $a->created_at,
                'detail_url' => route('leads.show', $a),
                'delete_url' => route('leads.destroy', $a),
                'extra' => 'Position: ' . $a->position,
            ]);
        }

        // Sort all submissions by created_at desc
        $sortedSubmissions = $unifiedItems->sortByDesc('created_at')->values();

        // Paginate manually for unified listing
        $perPage = 25;
        $currentPage = LengthAwarePaginator::resolveCurrentPage('page');
        $currentItems = $sortedSubmissions->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedSubmissions = new LengthAwarePaginator(
            $currentItems,
            $sortedSubmissions->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        return view('inquiry.submissions', [
            'submissions' => $paginatedSubmissions,
            'totalCount' => $sortedSubmissions->count(),
            'contactCount' => Contact::count(),
            'applicationCount' => CareerApplication::count(),
            'filters' => [
                'form_type' => $formType,
                'ip_address' => $ipAddress,
                'visitor_id' => $visitorId,
                'name' => $name,
                'email' => $email,
                'submission_id' => $submissionId,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'search' => $search,
            ],
        ]);
    }

    public function leads(Request $request)
    {
        $query = CareerApplication::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhere('visitor_id', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        if ($request->filled('visitor_id')) {
            $query->where('visitor_id', 'like', "%" . trim($request->visitor_id) . "%");
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', "%" . trim($request->ip_address) . "%");
        }

        $applications = $query->latest('id')->paginate(25)->withQueryString();

        return view('inquiry.leads', [
            'applicationCount' => CareerApplication::count(),
            'recentApplications' => $applications,
            'filters' => $request->only(['search', 'visitor_id', 'ip_address']),
        ]);
    }

    public function contacts(Request $request)
    {
        $query = Contact::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhere('visitor_id', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        if ($request->filled('visitor_id')) {
            $query->where('visitor_id', 'like', "%" . trim($request->visitor_id) . "%");
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', "%" . trim($request->ip_address) . "%");
        }

        $contacts = $query->latest('id')->paginate(25)->withQueryString();

        return view('inquiry.contacts', [
            'contactCount' => Contact::count(),
            'recentContacts' => $contacts,
            'filters' => $request->only(['search', 'visitor_id', 'ip_address']),
        ]);
    }

    public function showContact(Contact $contact)
    {
        $recentVisits = $contact->visitor_id && $contact->consent_status === 'accepted'
            ? SiteVisit::query()
                ->where('visitor_id', $contact->visitor_id)
                ->orderByDesc('created_at')
                ->limit(50)
                ->get()
                ->sortBy('created_at')
                ->values()
            : collect();

        return view('inquiry.contact-show', [
            'contact' => $contact,
            'recentVisits' => $recentVisits,
            'googleReviewUrl' => config('services.google_business.review_url', 'https://g.page/r/CV9oD5gxne7gEBM/review'),
        ]);
    }

    public function reviews(Request $request)
    {
        $status = (string) $request->input('status', 'all');
        $search = trim((string) $request->input('search'));
        $workflowReady = Contact::reviewWorkflowReady();

        $query = Contact::query()->latest();

        if ($workflowReady && $status !== 'all' && array_key_exists($status, Contact::REVIEW_STATUSES)) {
            if ($status === 'follow_up_due') {
                $query->where('review_opted_out', false)
                    ->where(function ($q) {
                        $q->where('review_status', 'follow_up_due')
                            ->orWhere(function ($sub) {
                                $sub->where('review_status', 'request_sent')
                                    ->whereDate('review_follow_up_at', '<=', today());
                            });
                    });
            } else {
                $query->where('review_status', $status);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('project_name', 'like', "%{$search}%");
            });
        }

        return view('inquiry.reviews', [
            'contacts' => $query->paginate(15)->withQueryString(),
            'reviewStats' => $this->getReviewStats(),
            'googleReviewStatus' => app(\App\Services\GoogleBusinessReviewsService::class)->connectionStatus(),
            'syncedGoogleReviews' => \App\Models\GoogleReview::tablesReady()
                ? \App\Models\GoogleReview::query()->orderByDesc('review_created_at')->limit(12)->get()
                : collect(),
            'googleReviewUrl' => config('services.google_business.review_url', 'https://g.page/r/CV9oD5gxne7gEBM/review'),
            'statusFilter' => $status,
            'search' => $search,
            'workflowReady' => $workflowReady,
        ]);
    }

    public function markReviewRequested(Contact $contact)
    {
        if (Contact::reviewWorkflowReady() && $contact->review_opted_out) {
            return back()->with('info', 'This client has opted out of review invitations.');
        }

        if ($contact->review_requested_at) {
            return back()->with('info', 'A Google review invitation has already been recorded for this client.');
        }

        $payload = [
            'review_requested_at' => now(),
        ];

        if (Contact::reviewWorkflowReady()) {
            $payload['review_status'] = 'request_sent';
            $payload['review_last_contacted_at'] = now();
            $payload['review_follow_up_at'] = now()->addDays(5)->toDateString();
        }

        $contact->update($payload);

        return back()->with('success', 'Google review invitation status recorded.');
    }

    public function updateReviewStatus(Request $request, Contact $contact)
    {
        if (! Contact::reviewWorkflowReady()) {
            return back()->with('info', 'Run pending database migrations before updating extended review statuses.');
        }

        $validated = $request->validate([
            'project_name' => ['nullable', 'string', 'max:255'],
            'project_completed_at' => ['nullable', 'date'],
            'review_status' => ['required', 'string', 'in:' . implode(',', array_keys(Contact::REVIEW_STATUSES))],
            'review_follow_up_at' => ['nullable', 'date'],
            'review_opted_out' => ['nullable', 'boolean'],
        ]);

        $optedOut = $request->boolean('review_opted_out') || $validated['review_status'] === 'opted_out';
        $nextStatus = $optedOut ? 'opted_out' : $validated['review_status'];

        if ($contact->review_opted_out && ! $optedOut && $nextStatus === 'request_sent') {
            return back()->withErrors(['review_status' => 'Client previously opted out. Clear opt-out before sending a request.']);
        }

        if ($nextStatus === 'request_sent' && $contact->review_status === 'request_sent' && $contact->review_requested_at) {
            return back()->with('info', 'Duplicate request prevented: invitation already marked as sent on ' . $contact->review_requested_at->format('d M, Y') . '.');
        }

        $payload = [
            'project_name' => $validated['project_name'] ?? $contact->project_name,
            'project_completed_at' => $validated['project_completed_at'] ?? $contact->project_completed_at,
            'review_status' => $nextStatus,
            'review_follow_up_at' => $validated['review_follow_up_at'] ?? $contact->review_follow_up_at,
            'review_opted_out' => $optedOut,
        ];

        if ($nextStatus === 'request_sent') {
            $payload['review_requested_at'] = $contact->review_requested_at ?? now();
            $payload['review_last_contacted_at'] = now();
            $payload['review_follow_up_at'] = $payload['review_follow_up_at'] ?? now()->addDays(5)->toDateString();
        } elseif ($nextStatus === 'follow_up_due') {
            $payload['review_follow_up_at'] = $payload['review_follow_up_at'] ?? today()->toDateString();
        } elseif (in_array($nextStatus, ['review_received', 'completed'], true)) {
            $payload['review_received_at'] = $contact->review_received_at ?? now();
        }

        $contact->update($payload);

        return back()->with('success', 'Client review workflow updated.');
    }

    private function getReviewStats(): array
    {
        $requestsSent = Contact::whereNotNull('review_requested_at')->count();

        if (! Contact::reviewWorkflowReady()) {
            return [
                'reviewsThisMonth' => 0,
                'reviewsThisWeek' => 0,
                'weeklyTarget' => '2–4',
                'requestsSent' => $requestsSent,
                'pendingFollowUps' => 0,
                'eligibleCount' => 0,
                'lastReviewDate' => null,
            ];
        }

        $reviewsThisMonth = Contact::whereNotNull('review_received_at')
            ->where('review_received_at', '>=', now()->startOfMonth())
            ->count();

        $reviewsThisWeek = Contact::whereNotNull('review_received_at')
            ->where('review_received_at', '>=', now()->startOfWeek())
            ->count();

        $pendingFollowUps = Contact::where('review_opted_out', false)
            ->where(function ($q) {
                $q->where('review_status', 'follow_up_due')
                    ->orWhere(function ($sub) {
                        $sub->where('review_status', 'request_sent')
                            ->whereDate('review_follow_up_at', '<=', today());
                    });
            })
            ->count();

        $eligibleCount = Contact::where('review_opted_out', false)
            ->where('review_status', 'eligible')
            ->count();

        $lastReviewDate = Contact::whereNotNull('review_received_at')->max('review_received_at');

        return [
            'reviewsThisMonth' => $reviewsThisMonth,
            'reviewsThisWeek' => $reviewsThisWeek,
            'weeklyTarget' => '2–4',
            'requestsSent' => $requestsSent,
            'pendingFollowUps' => $pendingFollowUps,
            'eligibleCount' => $eligibleCount,
            'lastReviewDate' => $lastReviewDate ? \Illuminate\Support\Carbon::parse($lastReviewDate) : null,
        ];
    }

    public function destroyContact(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Contact deleted successfully.');
    }

    public function destroyApplication(CareerApplication $application)
    {
        $application->delete();

        return redirect()->route('leads.index')->with('success', 'Application deleted successfully.');
    }

    public function showApplication(CareerApplication $application)
    {
        return view('inquiry.application-show', compact('application'));
    }

    public function applicationResume(CareerApplication $application, Request $request)
    {
        abort_unless($application->resume && Storage::disk('public')->exists($application->resume), 404);

        $path = Storage::disk('public')->path($application->resume);
        $mimeType = Storage::disk('public')->mimeType($application->resume) ?: 'application/octet-stream';
        $filename = basename($application->resume);

        return $request->boolean('download')
            ? response()->download($path, $filename, ['Content-Type' => $mimeType])
            : response()->file($path, ['Content-Type' => $mimeType, 'X-Content-Type-Options' => 'nosniff']);
    }
}
