<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Project;
use App\Models\Worker;
use App\Http\Requests\StoreAssignmentRequest;
use App\Http\Requests\UpdateAssignmentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Assignment::with(['project', 'worker']);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('role', 'like', "%{$search}%")
                  ->orWhereHas('project', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('worker', function ($wq) use ($search) {
                      $wq->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($projectId = $request->get('project_id')) {
            $query->where('project_id', $projectId);
        }

        if ($workerId = $request->get('worker_id')) {
            $query->where('worker_id', $workerId);
        }

        $assignments = $query->latest()->paginate(10)->withQueryString();
        $projects = Project::all();
        $workers = Worker::all();
        $statuses = ['active', 'completed', 'cancelled'];

        return view('assignments.index', compact('assignments', 'projects', 'workers', 'statuses'));
    }

    public function create(): View
    {
        $projects = Project::all();
        $workers = Worker::where('status', 'active')->get();
        return view('assignments.create', compact('projects', 'workers'));
    }

    public function store(StoreAssignmentRequest $request): RedirectResponse
    {
        $assignment = Assignment::create($request->validated());

        return redirect()->route('assignments.index')
            ->with('success', 'Assignment created successfully.');
    }

    public function show(Assignment $assignment): View
    {
        $assignment->load(['project', 'worker']);
        return view('assignments.show', compact('assignment'));
    }

    public function edit(Assignment $assignment): View
    {
        $projects = Project::all();
        $workers = Worker::where('status', 'active')->get();
        return view('assignments.edit', compact('assignment', 'projects', 'workers'));
    }

    public function update(UpdateAssignmentRequest $request, Assignment $assignment): RedirectResponse
    {
        $assignment->update($request->validated());

        return redirect()->route('assignments.index')
            ->with('success', 'Assignment updated successfully.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return redirect()->route('assignments.index')
            ->with('success', 'Assignment deleted successfully.');
    }

    public function exportCsv(Request $request)
    {
        $assignments = $this->getFilteredAssignments($request)->get();

        $filename = 'assignments-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($assignments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Worker', 'Project', 'Role', 'Status', 'Start Date', 'End Date', 'Notes']);

            foreach ($assignments as $assignment) {
                fputcsv($handle, [
                    $assignment->worker->first_name . ' ' . $assignment->worker->last_name,
                    $assignment->project->name,
                    $assignment->role,
                    ucwords($assignment->status),
                    $assignment->start_date->format('Y-m-d'),
                    $assignment->end_date?->format('Y-m-d') ?? '',
                    $assignment->notes ?? '',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $assignments = $this->getFilteredAssignments($request)->get()->load(['project', 'worker']);

        $pdf = Pdf::loadView('exports.assignments-pdf', compact('assignments'));
        return $pdf->download('assignments-' . now()->format('Y-m-d') . '.pdf');
    }

    private function getFilteredAssignments(Request $request)
    {
        $query = Assignment::with(['project', 'worker']);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('role', 'like', "%{$search}%")
                  ->orWhereHas('project', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('worker', function ($wq) use ($search) {
                      $wq->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($projectId = $request->get('project_id')) {
            $query->where('project_id', $projectId);
        }

        return $query->latest();
    }
}
