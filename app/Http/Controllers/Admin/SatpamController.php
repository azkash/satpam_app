<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SatpamController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $satpams = User::query()
            ->where('role', 'satpam')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.satpams.index', compact('satpams', 'search'));
    }

    public function create(): View
    {
        return view('admin.satpams.create', [
            'satpam' => new User([
                'status' => 'active',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $satpam = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'satpam',
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('admin.satpams.show', $satpam)
            ->with('success', 'Akun satpam berhasil ditambahkan.');
    }

    public function show(User $satpam): View
    {
        $this->ensureSatpam($satpam);

        $satpam->loadCount('patrolLogs');

        return view('admin.satpams.show', compact('satpam'));
    }

    public function edit(User $satpam): View
    {
        $this->ensureSatpam($satpam);

        return view('admin.satpams.edit', compact('satpam'));
    }

    public function update(Request $request, User $satpam): RedirectResponse
    {
        $this->ensureSatpam($satpam);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($satpam)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $satpam->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => $data['status'],
        ]);

        if (! empty($data['password'])) {
            $satpam->password = $data['password'];
        }

        $satpam->save();

        return redirect()
            ->route('admin.satpams.show', $satpam)
            ->with('success', 'Akun satpam berhasil diperbarui.');
    }

    public function destroy(User $satpam): RedirectResponse
    {
        $this->ensureSatpam($satpam);

        $satpam->delete();

        return redirect()
            ->route('admin.satpams.index')
            ->with('success', 'Akun satpam berhasil dihapus.');
    }

    private function ensureSatpam(User $satpam): void
    {
        abort_if($satpam->role !== 'satpam', 404);
    }
}
