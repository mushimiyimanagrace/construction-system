<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use App\Http\Requests\StoreWorkerRequest;
use App\Http\Requests\UpdateWorkerRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class WorkerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Worker::withCount('assignments');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($role = $request->get('role')) {
            $query->where('role', $role);
        }

        $workers = $query->latest()->paginate(10)->withQueryString();
        $statuses = ['active', 'inactive', 'terminated'];
        $roles = Worker::select('role')->distinct()->pluck('role');

        return view('workers.index', compact('workers', 'statuses', 'roles'));
    }

    public function create(): View
    {
        return view('workers.create');
    }

    public function store(StoreWorkerRequest $request): RedirectResponse
    {
        $worker = Worker::create($request->validated());

        return redirect()->route('workers.index')
            ->with('success', 'Worker created successfully.');
    }

    public function show(Worker $worker): View
    {
        $worker->load('assignments.project');
        return view('workers.show', compact('worker'));
    }

    public function edit(Worker $worker): View
    {
        return view('workers.edit', compact('worker'));
    }

    public function update(UpdateWorkerRequest $request, Worker $worker): RedirectResponse
    {
        $worker->update($request->validated());

        return redirect()->route('workers.index')
            ->with('success', 'Worker updated successfully.');
    }

    public function destroy(Worker $worker): RedirectResponse
    {
        $worker->delete();

        return redirect()->route('workers.index')
            ->with('success', 'Worker deleted successfully.');
    }

    public function exportCsv(Request $request)
    {
        $workers = $this->getFilteredWorkers($request)->get();

        $filename = 'workers-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($workers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['First Name', 'Last Name', 'Email', 'Phone', 'Role', 'Status', 'Salary', 'Hire Date']);

            foreach ($workers as $worker) {
                fputcsv($handle, [
                    $worker->first_name,
                    $worker->last_name,
                    $worker->email,
                    $worker->phone ?? '',
                    $worker->role,
                    ucwords($worker->status),
                    $worker->salary ? '$' . number_format($worker->salary, 2) : '',
                    $worker->hire_date->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $workers = $this->getFilteredWorkers($request)->get();

        $pdf = Pdf::loadView('exports.workers-pdf', compact('workers'));
        return $pdf->download('workers-' . now()->format('Y-m-d') . '.pdf');
    }

    private function getFilteredWorkers(Request $request)
    {
        $query = Worker::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($role = $request->get('role')) {
            $query->where('role', $role);
        }

        return $query->latest();
    }
}
