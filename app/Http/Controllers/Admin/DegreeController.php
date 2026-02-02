<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Degree;
use App\Http\Requests\Admin\Degree\StoreDegreeRequest;
use App\Http\Requests\Admin\Degree\UpdateDegreeRequest;
use Illuminate\Http\Request;

class DegreeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.degrees.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.degrees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDegreeRequest $request)
    {
        $validated = $request->validated();
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $request) {
            $degree = Degree::create([
                'name' => $validated['name'],
                'active_status' => $request->has('active_status'),
                'created_by' => auth()->id(),
            ]);

            if (!empty($validated['specializations'])) {
                foreach ($validated['specializations'] as $specName) {
                    if (empty(trim($specName))) continue;
                    $degree->specializations()->create([
                        'name' => trim($specName),
                        'created_by' => auth()->id(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('degrees.index')
            ->withToast([
                'type' => 'success',
                'message' => 'Degree and specializations created successfully!',
            ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Degree $degree)
    {
        return view('admin.degrees.edit', compact('degree'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDegreeRequest $request, Degree $degree)
    {
        $validated = $request->validated();
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $request, $degree) {
            $degree->update([
                'name' => $validated['name'],
                'active_status' => $request->has('active_status'),
                'updated_by' => auth()->id(),
            ]);

            // Simple approach: sync specializations by deleting and recreating
            // In a production app, you might want to preserve IDs for existing ones
            $degree->specializations()->delete();

            if (!empty($validated['specializations'])) {
                foreach ($validated['specializations'] as $specName) {
                    if (empty(trim($specName))) continue;
                    $degree->specializations()->create([
                        'name' => trim($specName),
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('degrees.index')
            ->withToast([
                'type' => 'success',
                'message' => 'Degree and specializations updated successfully!',
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Degree $degree)
    {
        $degree->delete();

        return redirect()
            ->route('degrees.index')
            ->withToast([
                'type' => 'success',
                'message' => 'Degree deleted successfully!',
            ]);
    }
}
