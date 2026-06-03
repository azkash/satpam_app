<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Checkpoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CheckpointController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $checkpoints = Checkpoint::query()
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('location_name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.checkpoints.index', compact('checkpoints', 'search'));
    }

    public function create(): View
    {
        return view('admin.checkpoints.create', [
            'checkpoint' => new Checkpoint([
                'valid_radius' => 50,
                'status' => 'active',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['qr_token'] = (string) Str::uuid();

        $checkpoint = Checkpoint::create($data);
        $this->generateQrCode($checkpoint);

        return redirect()
            ->route('admin.checkpoints.show', $checkpoint)
            ->with('success', 'Checkpoint berhasil dibuat dan QR Code otomatis digenerate.');
    }

    public function show(Checkpoint $checkpoint): View
    {
        return view('admin.checkpoints.show', compact('checkpoint'));
    }

    public function edit(Checkpoint $checkpoint): View
    {
        return view('admin.checkpoints.edit', compact('checkpoint'));
    }

    public function update(Request $request, Checkpoint $checkpoint): RedirectResponse
    {
        $data = $this->validatedData($request, $checkpoint);

        $checkpoint->update($data);
        $this->generateQrCode($checkpoint);

        return redirect()
            ->route('admin.checkpoints.show', $checkpoint)
            ->with('success', 'Checkpoint berhasil diperbarui.');
    }

    public function destroy(Checkpoint $checkpoint): RedirectResponse
    {
        if ($checkpoint->qr_code_path) {
            Storage::disk('public')->delete($checkpoint->qr_code_path);
        }

        $checkpoint->delete();

        return redirect()
            ->route('admin.checkpoints.index')
            ->with('success', 'Checkpoint berhasil dihapus.');
    }

    public function regenerateQr(Checkpoint $checkpoint): RedirectResponse
    {
        $checkpoint->update([
            'qr_token' => (string) Str::uuid(),
        ]);

        $this->generateQrCode($checkpoint);

        return redirect()
            ->route('admin.checkpoints.show', $checkpoint)
            ->with('success', 'QR Code checkpoint berhasil digenerate ulang.');
    }

    private function validatedData(Request $request, ?Checkpoint $checkpoint = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('checkpoints', 'code')->ignore($checkpoint),
            ],
            'location_name' => ['required', 'string', 'max:150'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'valid_radius' => ['required', 'integer', 'min:1', 'max:10000'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }

    private function generateQrCode(Checkpoint $checkpoint): void
    {
        Storage::disk('public')->makeDirectory('qrcodes');

        $path = 'qrcodes/checkpoint-'.$checkpoint->code.'.svg';
        $svg = QrCode::format('svg')
            ->size(360)
            ->margin(2)
            ->generate($checkpoint->qr_url);

        Storage::disk('public')->put($path, $svg);

        $checkpoint->forceFill([
            'qr_code_path' => $path,
        ])->save();
    }
}
