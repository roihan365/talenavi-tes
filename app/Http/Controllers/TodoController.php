<?php

namespace App\Http\Controllers;

use App\Exports\TodosExport;
use App\Http\Requests\StoreTodoRequest;
use App\Http\Resources\ApiResponse;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTodoRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            $todo = Todo::create($data);

            DB::commit();
            return ApiResponse::success($todo,
                'Successfully created todo',
                201,
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error(
                'Something went wrong when creating todo',
                500,
                $e
            );
        }
    }

    public function export(Request $request)
    {
        return Excel::download(new TodosExport($request->all()), 'todos.xlsx');
    }

    public function chart(Request $request)
    {
        $type = $request->query('type');

        try {
            switch ($type) {
                case 'status':
                    $summary = Todo::select('status')
                        ->selectRaw('count(*) as count')
                        ->groupBy('status')
                        ->pluck('count', 'status');
                    return ApiResponse::success($summary, "Successfully get chart data");

                case 'priority':
                    $summary = Todo::select('priority')
                        ->selectRaw('count(*) as count')
                        ->groupBy('priority')
                        ->pluck('count', 'priority');
                    return ApiResponse::success($summary, "Successfully get chart data");

                case 'assignee':
                    $todos = Todo::all();
                    $summary = [];
                    foreach ($todos->groupBy('assignee') as $assignee => $items) {
                        $summary[$assignee] = [
                            'total_todos' => $items->count(),
                            'total_pending_todos' => $items->where('status', 'pending')->count(),
                            'total_timetracked_completed_todos' => $items->where('status', 'completed')->sum('time_tracked')
                        ];
                    }
                    return ApiResponse::success($summary, "Successfully get chart data");

                default:
                    return ApiResponse::error('Invalid chart type', 400);
            }
        } catch (\Exception $e) {
            return ApiResponse::error(exception: $e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTodoRequest $request, Todo $todo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        //
    }
}
