<?php
namespace App\Http\Controllers;

use App\Models\Profil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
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
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required',
            'profil_id' => 'required|int',
            'email' => 'required'
        ]);

        if ($validator->fails()) {
            return to_route('users')->with('error', $validator->errors()->first());
        }

        $profilId = $request->input('profil_id', 0);

        /*
         * Get profil
         */
        $profil = Profil::query()
            ->where('id', $profilId)
            ->first();

        if(is_null($profil)){
            return to_route('users')->with('error', 'Profil tidak ditemukan');
        }

        /*
         * Check existing data
         */
        $isUserExist = User::query()
            ->where('profil_id', $profilId)
            ->orWhere('email', $request->email)
            ->exists();
        if($isUserExist){
            return to_route('users')->with('error', 'User sudah ada');
        }


        $user = User::create([
            'name' => $profil->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profil_id' => $profilId
        ]);

        /*
         * Assign default role
         */
        $defaultRole = config('permission.role_default');
        $user->syncRoles($defaultRole);

        return to_route('users')->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user = User::query()
            ->whereNot('email', 'admin@koniriau.org')
            ->with([
                'roles',
                'permissions'
            ])
            ->orderBy('created_at', 'desc')
            ->get();
        $roles = Role::query()
            ->orderBy('name')
            ->get(['name', 'description'])
            ->toArray();

        $profiles = Profil::query()
            ->select(['id', 'nama', 'email'])
            ->get();

        return Inertia::render('UserManagement', [
            'data' => $user,
            'roles' => $roles,
            'profiles' => $profiles->toArray()
        ]);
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
        $user = User::find($id);
        $profil = Profil::query()
            ->where('id', $user->profil_id)
            ->first();

        if(is_null($profil)){
            return to_route('users')->with('error', 'Profil tidak ditemukan');
        }

        if (isset($request->data['password'])) {
            $user->update([
                'name' => $profil->nama,
                'email' => $request->data['email'],
                'password' => $request->data['password']
            ]);
        }else{
            $user->update([
                'name' => $profil->nama,
                'email' => $request->data['email'],
            ]);
        }

        return to_route('users')->with('success', 'User berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::destroy($id);

        return to_route('users')->with('success', 'User berhasil dihapus');
    }

    public function destroySelected(Request $request)
    {
        $ids = $request->ids;

        User::whereIn('id', $ids)->delete();

        return to_route('users')->with('success', 'User berhasil dihapus');
    }

    public function destroyAll()
    {
        DB::table('user')->delete();

        return to_route('users')->with(['success' => "Semua user berhasil dihapus"]);
    }
}

