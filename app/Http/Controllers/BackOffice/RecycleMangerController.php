<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\CompanyServiceContract;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CompanyRequest;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class RecycleManagerController extends Controller
{
    protected CompanyServiceContract $companyService;

    public function __construct(CompanyServiceContract $companyService)
    {
        $this->companyService = $companyService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/recycle-manager/Index');
    }

    // Company
    public function companyIndex(Request $request)
    {
        $record = $this->companyService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->companyService->search($request);

        return Inertia::render('back-office/recycle-manager/companies/Index', [
            'records' => $records,
        ]);
    }

    public function companyDetails(Request $request, $slug)
    {
        $record = $this->companyService->record($slug);

        $record = $this->companyService->lazyLoad($request, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/Details', [
            'record' => $record,
        ]);
    }

    public function companyCreate()
    {
        $record = $this->companyService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/Create', [
            'record' => $record,
        ]);
    }

    public function companyEdit(Request $request, $slug)
    {
        $record = $this->companyService->record($slug);
        $record = $this->companyService->lazyLoad($request, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/companies/Create', [
            'record' => $record,
        ]);
    }

    public function companySave(CompanyRequest $request)
    {
        $record = $this->companyService->new();
        Gate::authorize('create', $record);

        $result = $this->companyService->save($request, $record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function companyUpdate(CompanyRequest $request, $slug)
    {
        $record = $this->companyService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->companyService->save($request, $record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function companyActive($slug)
    {
        $record = $this->companyService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->companyService->active($record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function companyInactive($slug)
    {
        $record = $this->companyService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->companyService->inactive($record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function companyDelete($slug)
    {
        $record = $this->companyService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->companyService->delete($record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
