<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    public function forceCreate(Request $request): \Illuminate\Http\JsonResponse
    {
        $allRoutes = Route::getRoutes();
        $list = [];

        foreach ($allRoutes as $route) {
            $middlewares = $route->gatherMiddleware() ?? [];

            if(in_array('auth', $middlewares)) {
                $list[] = [
                    'name' => $route->getName(),
                    'guard_name' => 'web'
                ];
            }
        }

        Permission::query()->upsert(
            $list,
            ['name'],
            ['guard_name']
        );

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json([
            'message' => 'Permissions created successfully'
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    }

    public function destroySelected(Request $request)
    {
    }

    public function destroyAll()
    {
    }

    public function assignUser2Roles(Request $request): \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $roles = $request->input('roles');
        $userId = $request->input('user_id');

        $validator = Validator::make($request->all(), [
            'roles' => 'required|array',
            'user_id' => 'required|int'
        ]);

        if($validator->fails()){
            return response()->json([
                'message' => $validator->errors()->messages()
            ], 401);
        }

        /*
         * Check user
         */
        $user = User::query()
            ->where('id', $userId)
            ->first();

        if (is_null($user)) {
            return response()->json([
                'message' => 'User not found'
            ], 422);
        }

        /*
         * Current roles
         */
        $currentRoles  = $user->roles()->pluck('name');
        try {
            /*
             * Sync new roles
             */
            $user->syncRoles($roles);
        } catch (\Exception $exception) {
            /*
             * restore old roles
             */
            $user->syncRoles($currentRoles);
            return to_route('users')->with('success', 'Roles restored');
        }

        return to_route('users')->with('success', 'Roles berhasil ditambahkan');
    }

    public function assignPermission2Roles(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'permission_id' => 'required',
            'roles' => 'required|array'
        ]);

        if($validator->fails()){
            return response()->json([
                'message' => $validator->errors()->messages()
            ], 401);
        }

        $permissionId = $request->input('permission_id', 0);
        $roles = $request->input('roles');

        try {
            $permission = Permission::findById($permissionId);
            $permission->syncRoles($roles);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage()
            ]);
        }
        return response()->json([
            'data' => $permission->fresh(['roles', 'users'])
        ]);
    }
}
