<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RestoreRequest;
use App\Services\RestoreService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class RestoreController extends Controller
{
    public function index(RestoreRequest $request, RestoreService $restore): Response
    {
        return Inertia::render('admin/restore/Index', $restore->index($request->validated('type', 'products') ?? 'products'));
    }

    public function restore(string $type, int $id, RestoreService $restore): RedirectResponse
    {
        $restore->restore($type, $id);

        return back()->with('success', 'Data berhasil dipulihkan.');
    }

    public function destroy(string $type, int $id, RestoreService $restore): RedirectResponse
    {
        $restore->destroy($type, $id);

        return back()->with('success', 'Data dihapus permanen.');
    }
}
