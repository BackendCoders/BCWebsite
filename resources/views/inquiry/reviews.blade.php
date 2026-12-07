@extends('layout.main')

@section('content')
<div class="relative mx-auto mt-32 max-w-7xl space-y-6 overflow-hidden">
    <div class="flex flex-col gap-4 rounded-[2.25rem] border border-slate-200/70 bg-white/75 p-6 shadow-2xl shadow-slate-200/40 backdrop-blur-xl lg:flex-row lg:items-center lg:justify-between">
        <div class="space-y-2">
            <span class="inline-flex items-center rounded-full bg-[#FD5528]/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-[#FD5528]">Google Review Acquisition</span>
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900">Client Review Invitations &amp; Follow-ups</h2>
                <p class="mt-1 max-w-2xl text-sm text-slate-500">Invite genuine clients after project completion to leave an honest Google review. Verified reviews are counted only after manual confirmation on Google Business Profile.</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ $googleReviewUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Open Google Review Link
            </a>
            <a href="{{ route('contacts.index') }}" class="rounded-2xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                All Contact Leads
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ session('info') }}</div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs text-slate-500">Reviews This Month</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $reviewStats['reviewsThisMonth'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs text-slate-500">This Week (Target {{ $reviewStats['weeklyTarget'] }})</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $reviewStats['reviewsThisWeek'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs text-slate-500">Requests Sent</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $reviewStats['requestsSent'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs text-slate-500">Pending Follow-ups</p>
            <p class="mt-2 text-2xl font-bold text-[#FD5528]">{{ $reviewStats['pendingFollowUps'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs text-slate-500">Last Verified Review</p>
            <p class="mt-2 text-sm font-bold text-slate-900">{{ $reviewStats['lastReviewDate'] ? $reviewStats['lastReviewDate']->format('d M, Y') : 'None verified yet' }}</p>
        </div>
    </div>

    <div class="rounded-[2rem] border border-slate-200/70 bg-white/90 p-6 shadow-xl">
        <form method="GET" action="{{ route('reviews.index') }}" class="mb-6 flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search client, phone, email, or project..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm sm:w-72">
            <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                <option value="all" @selected($statusFilter === 'all')>All Statuses</option>
                @foreach(\App\Models\Contact::REVIEW_STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected($statusFilter === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-[#FD5528] px-4 py-2 text-sm font-semibold text-white hover:bg-[#e94c20]">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="py-3 pr-4">Client</th>
                        <th class="py-3 pr-4">Project / Service</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 pr-4">Last Contact / Follow-up</th>
                        <th class="py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($contacts as $contact)
                        @php
                            $waUrl = $contact->whatsAppReviewUrl($googleReviewUrl);
                            $inviteMsg = $contact->googleReviewInviteMessage($googleReviewUrl);
                            $statusLabel = \App\Models\Contact::REVIEW_STATUSES[$contact->review_status ?? 'not_eligible'] ?? 'Not Yet Eligible';
                        @endphp
                        <tr>
                            <td class="py-4 pr-4">
                                <p class="font-semibold text-slate-900">{{ $contact->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $contact->email ?: 'No email' }} · {{ $contact->phone ?: 'No phone' }}</p>
                            </td>
                            <td class="py-4 pr-4">
                                <p class="font-medium text-slate-800">{{ $contact->project_name ?: '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $contact->project_completed_at?->format('d M, Y') ?? 'Completion not set' }}</p>
                            </td>
                            <td class="py-4 pr-4">
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $statusLabel }}</span>
                            </td>
                            <td class="py-4 pr-4 text-xs text-slate-600">
                                <p>Requested: {{ $contact->review_requested_at?->format('d M, Y') ?? 'No' }}</p>
                                <p>Follow-up: {{ $contact->review_follow_up_at?->format('d M, Y') ?? '—' }}</p>
                            </td>
                            <td class="py-4 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-2">
                                    @if(! $contact->review_opted_out && $waUrl)
                                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-emerald-500/10 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-500/20">WhatsApp</a>
                                    @endif
                                    @if(! $contact->review_opted_out && $contact->email)
                                        <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Your Feedback on Backend Coders India') }}&body={{ rawurlencode($inviteMsg) }}" class="rounded-lg bg-[#FD5528]/10 px-2.5 py-1.5 text-xs font-semibold text-[#FD5528] hover:bg-[#FD5528]/20">Email</a>
                                    @endif
                                    <a href="{{ route('contacts.show', $contact) }}" class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">Manage</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-500">No client records match the current filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $contacts->links() }}</div>
    </div>
</div>
@endsection
