<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::withCount(['materials', 'assignments']);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $projects = $query->latest()->paginate(10)->withQueryString();
        $statuses = ['planned', 'in_progress', 'completed', 'on_hold'];

        return view('projects.index', compact('projects', 'statuses'));
    }

    public function create(): View
    {
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $project = Project::create($request->validated());

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function show(Project $project): View
    {
        $project->load(['materials', 'assignments.worker']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        return view('projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    public function exportCsv(Request $request)
    {
        $projects = $this->getFilteredProjects($request)->get();

        $filename = 'projects-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($projects) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Location', 'Status', 'Budget', 'Start Date', 'End Date']);

            foreach ($projects as $project) {
                fputcsv($handle, [
                    $project->name,
                    $project->location ?? '',
                    str_replace('_', ' ', ucwords($project->status)),
                    $project->budget ? '$' . number_format($project->budget, 2) : '',
                    $project->start_date->format('Y-m-d'),
                    $project->end_date?->format('Y-m-d') ?? '',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $projects = $this->getFilteredProjects($request)->get();

        $pdf = Pdf::loadView('exports.projects-pdf', compact('projects'));
        return $pdf->download('projects-' . now()->format('Y-m-d') . '.pdf');
    }

    private function getFilteredProjects(Request $request)
    {
        $query = Project::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        return $query->latest();
    }
}
