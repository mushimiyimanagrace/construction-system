<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Project;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $query = Material::with('project');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('supplier', 'like', "%{$search}%")
                  ->orWhere('unit', 'like', "%{$search}%")
                  ->orWhereHas('project', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($projectId = $request->get('project_id')) {
            $query->where('project_id', $projectId);
        }

        if ($supplier = $request->get('supplier')) {
            $query->where('supplier', $supplier);
        }

        $materials = $query->latest()->paginate(10)->withQueryString();
        $projects = Project::all();
        $suppliers = Material::select('supplier')->whereNotNull('supplier')->distinct()->pluck('supplier');

        return view('materials.index', compact('materials', 'projects', 'suppliers'));
    }

    public function create(): View
    {
        $projects = Project::all();
        return view('materials.create', compact('projects'));
    }

    public function store(StoreMaterialRequest $request): RedirectResponse
    {
        $material = Material::create($request->validated());

        return redirect()->route('materials.index')
            ->with('success', 'Material created successfully.');
    }

    public function show(Material $material): View
    {
        $material->load('project');
        return view('materials.show', compact('material'));
    }

    public function edit(Material $material): View
    {
        $projects = Project::all();
        return view('materials.edit', compact('material', 'projects'));
    }

    public function update(UpdateMaterialRequest $request, Material $material): RedirectResponse
    {
        $material->update($request->validated());

        return redirect()->route('materials.index')
            ->with('success', 'Material updated successfully.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();

        return redirect()->route('materials.index')
            ->with('success', 'Material deleted successfully.');
    }

    public function exportCsv(Request $request)
    {
        $materials = $this->getFilteredMaterials($request)->get();

        $filename = 'materials-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($materials) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Project', 'Supplier', 'Quantity', 'Unit', 'Unit Price', 'Total Cost']);

            foreach ($materials as $material) {
                fputcsv($handle, [
                    $material->name,
                    $material->project->name,
                    $material->supplier ?? '',
                    number_format($material->quantity, 2),
                    $material->unit,
                    '$' . number_format($material->unit_price, 2),
                    '$' . number_format($material->quantity * $material->unit_price, 2),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $materials = $this->getFilteredMaterials($request)->get()->load('project');

        $pdf = Pdf::loadView('exports.materials-pdf', compact('materials'));
        return $pdf->download('materials-' . now()->format('Y-m-d') . '.pdf');
    }

    private function getFilteredMaterials(Request $request)
    {
        $query = Material::with('project');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('supplier', 'like', "%{$search}%")
                  ->orWhere('unit', 'like', "%{$search}%")
                  ->orWhereHas('project', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($projectId = $request->get('project_id')) {
            $query->where('project_id', $projectId);
        }

        return $query->latest();
    }
}
