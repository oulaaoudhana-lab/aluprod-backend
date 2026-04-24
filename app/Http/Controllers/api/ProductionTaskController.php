<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductionTask;
use Illuminate\Http\Request;

class ProductionTaskController extends Controller
{
    public function index()
    {
        return response()->json(ProductionTask::with('assignedTo')->latest()->get());
    }

    public function store(Request $request)
    {
        $task = ProductionTask::create([
            'title' => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'created_by' => auth()->id(),
            'priority' => $request->priority ?? 'Normale',
            'progress' => 0,
        ]);

        return response()->json($task, 201);
    }

    public function updateProgress(Request $request, $id)
    {
        $task = ProductionTask::findOrFail($id);
        
        $status = 'pending';
        if ($request->progress >= 100) {
            $status = 'completed';
        } elseif ($request->progress > 0) {
            $status = 'in_progress';
        }
        
        $task->update([
            'progress' => $request->progress,
            'status' => $status,
        ]);

        return response()->json($task);
    }

    public function destroy($id)
    {
        ProductionTask::findOrFail($id)->delete();
        return response()->json(['message' => 'Tâche supprimée']);
    }
}