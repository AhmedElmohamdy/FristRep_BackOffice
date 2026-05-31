<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\StoreAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use App\Services\AdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        protected AdminService $adminService
    ) {}

    public function index(): View
    {
        $Admin = $this->adminService->getAdmins(
            archived: request()->input('Archived') == 'true',
            search: request()->input('search')
        );

        return view('Admins.Index', compact('Admin'));
    }

    public function create(): View
    {
        return view('Admins.Create');
    }

    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $this->adminService->createAdmin($request->validated());

        return redirect()
            ->route('admins.index')
            ->with('success', 'Admin created successfully!');
    }

    public function edit(string $id): View
    {
        $Admin = $this->adminService->findAdmin($id);

        return view('Admins.Edit', compact('Admin'));
    }

    public function update(UpdateAdminRequest $request, string $id): RedirectResponse
    {
        $this->adminService->updateAdmin($id, $request->validated());

        return redirect()
            ->route('admins.index')
            ->with('success', 'Admin updated successfully!');
    }

    public function archive(string $id): RedirectResponse
    {
        $this->adminService->archiveAdmin($id);

        return redirect()
            ->route('admins.index')
            ->with('success', 'Admin archived successfully!');
    }

    public function restore(string $id): RedirectResponse
    {
        $this->adminService->restoreAdmin($id);

        return redirect()
            ->route('admins.index', ['Archived' => 'true'])
            ->with('success', 'Admin restored successfully!');
    }
}
