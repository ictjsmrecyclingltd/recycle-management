<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\CompanyServiceContract;
use App\Contracts\Service\BackOffice\MetalCompositionServiceContract;
use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyRequest;
use App\Http\Requests\MetalCompositionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class RecycleManagerController extends Controller
{
    protected CompanyServiceContract $companyService;
    protected MetalCompositionServiceContract $metalCompositionService;

    public function __construct(
        CompanyServiceContract $companyService,
        MetalCompositionServiceContract $metalCompositionService
    ) {
        $this->companyService          = $companyService;
        $this->metalCompositionService = $metalCompositionService;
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

    // MetalComposition
    public function metalCompositionIndex(Request $request, $companySlug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->metalCompositionService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->metalCompositionService->search($request, $company);

        return Inertia::render('back-office/recycle-manager/companies/metal-compositions/Index', [
            'records' => $records,
            'company' => $company,
        ]);
    }

    public function metalCompositionDetails(Request $request, $companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->metalCompositionService->record($company, $slug);

        $record = $this->metalCompositionService->lazyLoad($request, $company, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/metal-compositions/Details', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function metalCompositionCreate($companySlug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->metalCompositionService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/metal-compositions/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function metalCompositionEdit(Request $request, $companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->metalCompositionService->record($company, $slug);
        $record = $this->metalCompositionService->lazyLoad($request, $company, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/companies/metal-compositions/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function metalCompositionSave(MetalCompositionRequest $request, $companySlug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->metalCompositionService->new();
        Gate::authorize('create', $record);

        $result = $this->metalCompositionService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.metal-compositions.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionUpdate(MetalCompositionRequest $request, $companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->metalCompositionService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.metal-compositions.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionActive($companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->metalCompositionService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionService->active($company, $record);

        return to_route('back-office.recycle-manager.companies.metal-compositions.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionInactive($companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->metalCompositionService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionService->inactive($company, $record);

        return to_route('back-office.recycle-manager.companies.metal-compositions.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionDelete($companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->metalCompositionService->record($company, $slug);
        Gate::authorize('delete', $record);

        $result = $this->metalCompositionService->delete($company, $record);

        return to_route('back-office.recycle-manager.companies.metal-compositions.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
