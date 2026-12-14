<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    private const RELATIONS = [
        'company:id,name,code',
        'branch:id,name',
        'creator:id,name',
        'employees:id,name,email,company_id,branch_id',
        'employees.roles:id,name',
        'employees.branch:id,name',
    ];

    // List tasks scoped to company
    public function index(Request $request)
    {
        $this->authorize('viewAny', Task::class);

        $authUser = $request->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $baseScope = Task::query();

        if (! $isSuperAdmin) {
            $baseScope->where('company_id', $authUser->company_id);
        } elseif ($request->filled('company_id')) {
            $baseScope->where('company_id', $request->company_id);
        }

        $statsRow = (clone $baseScope)->selectRaw("
            COUNT(*) AS total_tasks,
            SUM(CASE WHEN status != ? THEN 1 ELSE 0 END) AS active_tasks,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS completed_tasks,
            SUM(CASE WHEN allocation_mode = ? THEN 1 ELSE 0 END) AS team_tasks,
            COALESCE(SUM(quantity), 0) AS total_quantity,
            COALESCE(SUM(rate * quantity), 0) AS total_value
        ", [
            Task::STATUS_COMPLETED,
            Task::STATUS_COMPLETED,
            Task::MODE_TEAM,
        ])->first();

        $query = (clone $baseScope)->with(self::RELATIONS);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('allocation_mode')) {
            $query->where('allocation_mode', $request->allocation_mode);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('comment', 'like', "%{$search}%")
                  ->orWhereHas('employees', function ($empQuery) use ($search) {
                      $empQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $perPage = min((int) $request->input('per_page', 15), 100);
        $tasks = $query->latest()->paginate($perPage);

        return response()->json([
            'success'    => true,
            'message'    => 'Tasks retrieved successfully.',
            'data'       => $tasks->items(),
            'summary'    => [
                'total_tasks'     => (int) ($statsRow->total_tasks ?? 0),
                'active_tasks'    => (int) ($statsRow->active_tasks ?? 0),
                'completed_tasks' => (int) ($statsRow->completed_tasks ?? 0),
                'team_tasks'      => (int) ($statsRow->team_tasks ?? 0),
                'total_quantity'  => (int) ($statsRow->total_quantity ?? 0),
                'total_value'     => round((float) ($statsRow->total_value ?? 0), 2),
            ],
            'pagination' => [
                'current_page' => $tasks->currentPage(),
                'per_page'     => $tasks->perPage(),
                'total'        => $tasks->total(),
                'last_page'    => $tasks->lastPage(),
            ],
        ]);
    }

    // Active employees and status options
    public function lookups(Request $request)
    {
        $this->authorize('viewAny', Task::class);

        $authUser = $request->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        $companyId = $isSuperAdmin
            ? ($request->input('company_id') ?: $authUser->company_id)
            : $authUser->company_id;

        $query = User::with(['roles:id,name', 'branch:id,name', 'company:id,name'])
            ->withCount([
                'tasks as active_tasks_count' => function ($q) {
                    $q->where('status', '!=', Task::STATUS_COMPLETED);
                },
            ])
            ->where('is_active', true)
            ->where('id', '!=', $authUser->id);

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        if (! $isSuperAdmin) {
            if (empty($authUser->branch_id)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->where('branch_id', $authUser->branch_id);
            }
        } elseif ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        $employees = $query->orderBy('name')->get(['id', 'name', 'email', 'company_id', 'branch_id']);

        return response()->json([
            'success' => true,
            'message' => 'Task lookups retrieved successfully.',
            'data'    => [
                'employees' => $employees,
                'statuses'  => [
                    Task::STATUS_PENDING,
                    Task::STATUS_IN_PROGRESS,
                    Task::STATUS_COMPLETED,
                ],
            ],
        ]);
    }

    // Create task with employee allocation
    public function store(Request $request)
    {
        $this->authorize('create', Task::class);

        $authUser = $request->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $validated = $request->validate([
            'company_id'     => ['nullable', 'exists:companies,id'],
            'branch_id'      => ['nullable', 'exists:branches,id'],
            'title'          => ['required', 'string', 'max:255'],
            'rate'           => ['required', 'numeric', 'min:0.01'],
            'quantity'       => ['required', 'integer', 'min:1'],
            'comment'        => ['nullable', 'string', 'max:2000'],
            'status'         => ['nullable', Rule::in([
                Task::STATUS_PENDING,
                Task::STATUS_IN_PROGRESS,
                Task::STATUS_COMPLETED,
            ])],
            'employee_ids'   => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['integer', 'distinct', 'exists:users,id'],
        ]);

        $companyId = $isSuperAdmin
            ? ($validated['company_id'] ?? $authUser->company_id)
            : $authUser->company_id;

        if (empty($companyId)) {
            return response()->json([
                'success' => false,
                'message' => 'Company assignment is required to create a task.',
            ], 422);
        }

        $employeeIds = array_values(array_unique(array_map('intval', $validated['employee_ids'])));

        if (in_array((int) $authUser->id, $employeeIds, true)) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot allocate yourself to a task.',
            ], 422);
        }

        if (! $isSuperAdmin) {
            $empQuery = User::whereIn('id', $employeeIds)
                ->where('company_id', $companyId)
                ->where('is_active', true);

            if (empty($authUser->branch_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Branch assignment is required to allocate employees.',
                ], 422);
            }

            $empQuery->where('branch_id', $authUser->branch_id);

            if ($empQuery->count() !== count($employeeIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'All allocated employees must be active members of your branch.',
                ], 422);
            }
        }

        $task = DB::transaction(function () use ($validated, $companyId, $authUser, $employeeIds) {
            $task = Task::create([
                'company_id'      => $companyId,
                'branch_id'       => $validated['branch_id'] ?? $authUser->branch_id,
                'created_by'      => $authUser->id,
                'title'           => trim($validated['title']),
                'rate'            => $validated['rate'],
                'quantity'        => $validated['quantity'],
                'comment'         => isset($validated['comment']) ? trim($validated['comment']) : null,
                'status'          => $validated['status'] ?? Task::STATUS_PENDING,
                'allocation_mode' => count($employeeIds) > 1 ? Task::MODE_TEAM : Task::MODE_SOLO,
            ]);

            $task->employees()->sync($employeeIds);

            return $task;
        });

        $task->load(self::RELATIONS);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully.',
            'data'    => $task,
        ], 201);
    }

    // Show single task
    public function show(Task $task)
    {
        $this->authorize('view', $task);

        $task->load(self::RELATIONS);

        return response()->json([
            'success' => true,
            'message' => 'Task retrieved successfully.',
            'data'    => $task,
        ]);
    }

    // Update task and employees
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $authUser = $request->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'rate'           => ['required', 'numeric', 'min:0.01'],
            'quantity'       => ['required', 'integer', 'min:1'],
            'comment'        => ['nullable', 'string', 'max:2000'],
            'status'         => ['required', Rule::in([
                Task::STATUS_PENDING,
                Task::STATUS_IN_PROGRESS,
                Task::STATUS_COMPLETED,
            ])],
            'employee_ids'   => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['integer', 'distinct', 'exists:users,id'],
        ]);

        $employeeIds = array_values(array_unique(array_map('intval', $validated['employee_ids'])));

        if (in_array((int) $authUser->id, $employeeIds, true)) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot allocate yourself to a task.',
            ], 422);
        }

        if (! $isSuperAdmin) {
            $empQuery = User::whereIn('id', $employeeIds)
                ->where('company_id', $task->company_id)
                ->where('is_active', true);

            if (empty($authUser->branch_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Branch assignment is required to allocate employees.',
                ], 422);
            }

            $empQuery->where('branch_id', $authUser->branch_id);

            if ($empQuery->count() !== count($employeeIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'All allocated employees must be active members of your branch.',
                ], 422);
            }
        }

        DB::transaction(function () use ($task, $validated, $employeeIds) {
            $task->update([
                'title'           => trim($validated['title']),
                'rate'            => $validated['rate'],
                'quantity'        => $validated['quantity'],
                'comment'         => isset($validated['comment']) ? trim($validated['comment']) : null,
                'status'          => $validated['status'],
                'allocation_mode' => count($employeeIds) > 1 ? Task::MODE_TEAM : Task::MODE_SOLO,
            ]);

            $task->employees()->sync($employeeIds);
        });

        $task->load(self::RELATIONS);

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully.',
            'data'    => $task,
        ]);
    }

    // Update task status
    public function updateStatus(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Task::STATUS_PENDING,
                Task::STATUS_IN_PROGRESS,
                Task::STATUS_COMPLETED,
            ])],
        ]);

        $task->update(['status' => $validated['status']]);
        $task->load(self::RELATIONS);

        return response()->json([
            'success' => true,
            'message' => 'Task status updated successfully.',
            'data'    => $task,
        ]);
    }

    // Delete task
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully.',
        ]);
    }
}
