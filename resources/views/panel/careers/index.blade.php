@extends('layouts.panel')

@section('heading', 'Careers & Job Postings')

@section('content')
    <x-panel-kpi-grid :cards="[
        ['label' => 'Total Job Posts', 'value' => $kpis['total_jobs'], 'hint' => 'Created openings', 'border' => 'border-t-[#121212]'],
        ['label' => 'Active Openings', 'value' => $kpis['active_jobs'], 'hint' => 'Live on Careers page', 'border' => 'border-t-emerald-600', 'labelColor' => 'text-emerald-700', 'valueColor' => 'text-emerald-700'],
        ['label' => 'Total Applicants', 'value' => $kpis['total_apps'], 'hint' => 'Job applications', 'border' => 'border-t-[#ce0f2e]', 'labelColor' => 'text-[#ce0f2e]', 'valueColor' => 'text-[#ce0f2e]'],
        ['label' => 'Shortlisted', 'value' => $kpis['shortlisted'], 'hint' => 'Selected candidates', 'border' => 'border-t-indigo-600', 'labelColor' => 'text-indigo-700', 'valueColor' => 'text-indigo-700'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <!-- Post New Job -->
        <div class="lg:col-span-4 bg-white border hairline-border p-5 shadow-xs h-fit">
            <div class="flex items-center gap-2 pb-3 mb-4 border-b hairline-border">
                <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Post New Job Opening</h2>
            </div>

            <form action="{{ route('panel.careers.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Job Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Video Editor / News Anchor" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Department *</label>
                        <input type="text" name="department" value="Editorial" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Type *</label>
                        <select name="employment_type" class="w-full border hairline-border bg-[#f7f7f7] px-2 py-2 text-sm">
                            <option value="Full-time">Full-time</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Internship">Internship</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Location *</label>
                        <input type="text" name="location" value="पटना, बिहार" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Experience</label>
                        <input type="text" name="experience_required" placeholder="e.g. 2-4 Years" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Salary Range</label>
                    <input type="text" name="salary_range" placeholder="e.g. ₹25,000 - ₹40,000 / mo" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Role Description *</label>
                    <textarea name="description" rows="3" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-wider cursor-pointer">
                    Publish Job Post
                </button>
            </form>
        </div>

        <!-- Job Openings Table -->
        <div class="lg:col-span-8 space-y-4">
            <form action="{{ route('panel.careers.index') }}" method="GET" class="bg-white border hairline-border p-4 shadow-xs flex gap-3">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search job title or department..."
                       class="flex-1 border hairline-border bg-[#f7f7f7] px-3.5 py-2 text-sm">
                <button type="submit" class="px-5 py-2 bg-[#121212] text-white text-xs font-bold uppercase cursor-pointer">Search</button>
            </form>

            <div class="bg-white border hairline-border shadow-xs overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#f7f7f7] border-b hairline-border text-[11px] uppercase tracking-wider text-[#666666]">
                        <tr>
                            <th class="px-4 py-3">Job Title</th>
                            <th class="px-4 py-3">Location &amp; Type</th>
                            <th class="px-4 py-3">Applicants</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y hairline-border">
                        @forelse($jobs as $job)
                            @php
                                $jobPayload = [
                                    'title' => $job->title,
                                    'department' => $job->department,
                                    'location' => $job->location,
                                    'employment_type' => $job->employment_type,
                                    'experience_required' => $job->experience_required ?? '',
                                    'salary_range' => $job->salary_range ?? '',
                                    'description' => $job->description,
                                    'update_url' => route('panel.careers.update', $job),
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <p class="font-bold text-[#121212]">{{ $job->title }}</p>
                                    <p class="text-xs text-[#666666]">{{ $job->department }} • {{ $job->salary_range ?? 'Negotiable' }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <p class="font-semibold">{{ $job->location }}</p>
                                    <p class="text-[#666666]">{{ $job->employment_type }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs font-bold">{{ $job->applications_count }}</td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('panel.careers.toggle', $job) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 border text-xs font-bold cursor-pointer {{ $job->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $job->is_active ? 'Open' : 'Closed' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    <button type="button" onclick='openJobEdit(@json($jobPayload))' class="text-xs font-bold text-indigo-700 hover:underline cursor-pointer">Edit</button>
                                    <form action="{{ route('panel.careers.destroy', $job) }}" method="POST" class="inline" onsubmit="return confirm('Delete job post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-[#ce0f2e] hover:underline cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No job postings created yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $jobs->links() }}
        </div>
    </div>

    <!-- Job Applicants List -->
    <div class="bg-white border hairline-border shadow-xs overflow-x-auto">
        <div class="px-5 py-3.5 border-b hairline-border flex items-center justify-between">
            <h2 class="font-editorial text-lg font-bold">Job Applications Received</h2>
            <a href="{{ route('portal.careers') }}" target="_blank" class="text-xs font-bold text-[#ce0f2e] hover:underline">View Public Careers Page ↗</a>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-[#f7f7f7] border-b hairline-border text-[11px] uppercase tracking-wider text-[#666666]">
                <tr>
                    <th class="px-4 py-3">Candidate</th>
                    <th class="px-4 py-3">Applied Role</th>
                    <th class="px-4 py-3">Resume / Note</th>
                    <th class="px-4 py-3">Decision</th>
                </tr>
            </thead>
            <tbody class="divide-y hairline-border">
                @forelse($applications as $app)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-bold text-[#121212]">{{ $app->applicant_name }}</p>
                            <p class="text-xs text-[#666666]">{{ $app->email }} • {{ $app->phone }} @if($app->district) • {{ $app->district }} @endif</p>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <p class="font-bold text-[#ce0f2e]">{{ $app->job->title ?? 'Role' }}</p>
                            <p class="text-[#666666]">Exp: {{ $app->experience ?? '—' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs max-w-sm">
                            @if($app->resume_url)
                                <a href="{{ $app->resume_url }}" target="_blank" rel="noopener" class="font-bold text-indigo-700 hover:underline block mb-0.5">Open Resume ↗</a>
                            @endif
                            <p class="text-slate-600 line-clamp-2">{{ $app->cover_note }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <form action="{{ route('panel.careers.applications.status', $app) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="border hairline-border bg-white px-2.5 py-1 text-xs font-bold">
                                    <option value="pending" @selected($app->status === 'pending')>Pending</option>
                                    <option value="shortlisted" @selected($app->status === 'shortlisted')>Shortlisted</option>
                                    <option value="rejected" @selected($app->status === 'rejected')>Rejected</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">No job applications yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $applications->links() }}</div>

    <!-- Edit Job Modal -->
    <div id="job-edit-modal" class="hidden fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4">
        <div class="bg-white border hairline-border max-w-lg w-full shadow-2xl">
            <div class="px-5 py-4 bg-[#121212] text-white flex items-center justify-between">
                <h3 class="font-editorial text-lg font-bold">Edit Job Opening</h3>
                <button type="button" onclick="document.getElementById('job-edit-modal').classList.add('hidden')" class="text-lg font-bold cursor-pointer">✕</button>
            </div>
            <form id="job-edit-form" method="POST" class="p-6 space-y-3 text-sm">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Job Title *</label>
                    <input type="text" name="title" id="je-title" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Department *</label>
                        <input type="text" name="department" id="je-dept" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Type *</label>
                        <select name="employment_type" id="je-type" class="w-full border hairline-border bg-[#f7f7f7] px-2 py-2 text-sm">
                            <option value="Full-time">Full-time</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Internship">Internship</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Location *</label>
                        <input type="text" name="location" id="je-loc" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Experience</label>
                        <input type="text" name="experience_required" id="je-exp" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Salary</label>
                        <input type="text" name="salary_range" id="je-sal" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Description *</label>
                    <textarea name="description" id="je-desc" rows="3" required class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('job-edit-modal').classList.add('hidden')" class="px-4 py-2 border hairline-border text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#ce0f2e] text-white text-xs font-bold uppercase cursor-pointer">Save Job</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openJobEdit(d) {
            document.getElementById('job-edit-form').action = d.update_url;
            document.getElementById('je-title').value = d.title;
            document.getElementById('je-dept').value = d.department;
            document.getElementById('je-type').value = d.employment_type;
            document.getElementById('je-loc').value = d.location;
            document.getElementById('je-exp').value = d.experience_required;
            document.getElementById('je-sal').value = d.salary_range;
            document.getElementById('je-desc').value = d.description;
            document.getElementById('job-edit-modal').classList.remove('hidden');
        }
    </script>
@endsection
