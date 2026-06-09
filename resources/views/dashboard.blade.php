@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of your construction projects')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="stat-card group bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 card-hover">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 px-2.5 py-1 rounded-full">Total</span>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Project::count() }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Total Projects</p>
            <div class="mt-3 h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full" style="width: 100%"></div>
            </div>
        </div>

        <div class="stat-card group bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 card-hover">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 px-2.5 py-1 rounded-full">Total</span>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Worker::count() }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Total Workers</p>
            <div class="mt-3 h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-full" style="width: 100%"></div>
            </div>
        </div>

        <div class="stat-card group bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 card-hover">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/30 px-2.5 py-1 rounded-full">Total</span>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Material::count() }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Total Materials</p>
            <div class="mt-3 h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-amber-500 to-amber-600 rounded-full" style="width: 100%"></div>
            </div>
        </div>

        <div class="stat-card group bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 card-hover">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-lg shadow-purple-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30 px-2.5 py-1 rounded-full">Active</span>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Assignment::where('status', 'active')->count() }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Active Assignments</p>
            <div class="mt-3 h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-purple-500 to-purple-600 rounded-full" style="width: 100%"></div>
            </div>
        </div>
    </div>

    <!-- Project Status Overview -->
    @php
        $totalProjects = \App\Models\Project::count();
        $inProgress = \App\Models\Project::where('status', 'in_progress')->count();
        $completed = \App\Models\Project::where('status', 'completed')->count();
        $planned = \App\Models\Project::where('status', 'planned')->count();
        $onHold = \App\Models\Project::where('status', 'on_hold')->count();
    @endphp
    @if($totalProjects > 0)
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8 card-hover">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Project Status Overview</h2>
            <a href="{{ route('projects.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">View all</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">In Progress</span>
                    <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $totalProjects > 0 ? round(($inProgress/$totalProjects)*100) : 0 }}%</span>
                </div>
                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full progress-bar" style="width: {{ $totalProjects > 0 ? ($inProgress/$totalProjects)*100 : 0 }}%"></div>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $inProgress }} projects</p>
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Completed</span>
                    <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $totalProjects > 0 ? round(($completed/$totalProjects)*100) : 0 }}%</span>
                </div>
                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-emerald-500 to-green-500 rounded-full progress-bar" style="width: {{ $totalProjects > 0 ? ($completed/$totalProjects)*100 : 0 }}%"></div>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $completed }} projects</p>
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Planned</span>
                    <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $totalProjects > 0 ? round(($planned/$totalProjects)*100) : 0 }}%</span>
                </div>
                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-amber-500 to-orange-500 rounded-full progress-bar" style="width: {{ $totalProjects > 0 ? ($planned/$totalProjects)*100 : 0 }}%"></div>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $planned }} projects</p>
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">On Hold</span>
                    <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $totalProjects > 0 ? round(($onHold/$totalProjects)*100) : 0 }}%</span>
                </div>
                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-red-500 to-rose-500 rounded-full progress-bar" style="width: {{ $totalProjects > 0 ? ($onHold/$totalProjects)*100 : 0 }}%"></div>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $onHold }} projects</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Projects & Active Workers -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 card-hover">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center shadow">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Projects</h2>
                </div>
                <a href="{{ route('projects.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">View all</a>
            </div>
            @php $recentProjects = \App\Models\Project::latest()->take(5)->get(); @endphp
            @if($recentProjects->count())
                <div class="space-y-2">
                    @foreach($recentProjects as $project)
                        <a href="{{ route('projects.show', $project) }}" class="flex items-center justify-between p-3.5 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all duration-200 group border border-transparent hover:border-gray-200 dark:hover:border-gray-600">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $project->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $project->location ?? 'No location' }} · {{ $project->start_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 text-xs font-medium rounded-full status-badge
                                @if($project->status === 'completed') bg-green-50 dark:bg-green-900/40 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-700
                                @elseif($project->status === 'in_progress') bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-700
                                @elseif($project->status === 'on_hold') bg-yellow-50 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-300 border border-yellow-200 dark:border-yellow-700
                                @else bg-gray-50 dark:bg-gray-700/40 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600
                                @endif">
                                {{ str_replace('_', ' ', ucwords($project->status)) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10">
                    <div class="empty-icon">
                        <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">No projects yet.</p>
                    <a href="{{ route('projects.create') }}" class="mt-3 inline-flex items-center text-sm text-blue-600 dark:text-blue-400 font-medium hover:underline">Create your first project</a>
                </div>
            @endif
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 card-hover">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center shadow">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Active Workers</h2>
                </div>
                <a href="{{ route('workers.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">View all</a>
            </div>
            @php $activeWorkers = \App\Models\Worker::where('status', 'active')->latest()->take(5)->get(); @endphp
            @if($activeWorkers->count())
                <div class="space-y-2">
                    @foreach($activeWorkers as $worker)
                        <a href="{{ route('workers.show', $worker) }}" class="flex items-center justify-between p-3.5 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all duration-200 group border border-transparent hover:border-gray-200 dark:hover:border-gray-600">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white text-xs font-bold shadow group-hover:scale-110 transition-transform">
                                    {{ strtoupper(substr($worker->first_name, 0, 1)) }}{{ strtoupper(substr($worker->last_name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $worker->first_name }} {{ $worker->last_name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $worker->role }} · {{ $worker->phone ?? 'No phone' }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 flex items-center gap-1.5 text-xs font-medium text-emerald-600 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Active
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10">
                    <div class="empty-icon">
                        <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">No active workers.</p>
                    <a href="{{ route('workers.create') }}" class="mt-3 inline-flex items-center text-sm text-blue-600 dark:text-blue-400 font-medium hover:underline">Add your first worker</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
