<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\ClientServiceContract;
use App\Contracts\Service\BackOffice\CompanyServiceContract;
use App\Contracts\Service\BackOffice\EWasteServiceContract;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Http\Requests\CompanyRequest;
use App\Http\Requests\EWasteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class RecycleManagerController extends Controller
{
    protected CompanyServiceContract $companyService;
    protected EWasteServiceContract $eWasteService;
    protected ClientServiceContract $clientService;

    public function __construct(
        CompanyServiceContract $companyService,
        EWasteServiceContract $eWasteService,
        ClientServiceContract $clientService
    ) {
        $this->companyService = $companyService;
        $this->eWasteService  = $eWasteService;
        $this->clientService  = $clientService;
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

    // EWaste
    public function eWasteIndex(Request $request, $companySlug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->eWasteService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->eWasteService->search($request, $company);

        return Inertia::render('back-office/recycle-manager/companies/e-wastes/Index', [
            'records' => $records,
            'company' => $company,
        ]);
    }

    public function eWasteDetails(Request $request, $companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->eWasteService->record($company, $slug);

        $record = $this->eWasteService->lazyLoad($request, $company, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/e-wastes/Details', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function eWasteCreate($companySlug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->eWasteService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/e-wastes/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function eWasteEdit(Request $request, $companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->eWasteService->record($company, $slug);
        $record = $this->eWasteService->lazyLoad($request, $company, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/companies/e-wastes/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function eWasteSave(EWasteRequest $request, $companySlug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->eWasteService->new();
        Gate::authorize('create', $record);

        $result = $this->eWasteService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function eWasteUpdate(EWasteRequest $request, $companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->eWasteService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->eWasteService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function eWasteActive($companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->eWasteService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->eWasteService->active($company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function eWasteInactive($companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->eWasteService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->eWasteService->inactive($company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function eWasteDelete($companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->eWasteService->record($company, $slug);
        Gate::authorize('delete', $record);

        $result = $this->eWasteService->delete($company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    // Client
    public function clientIndex(Request $request, $companySlug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->clientService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->clientService->search($request, $company);

        return Inertia::render('back-office/recycle-manager/companies/clients/Index', [
            'records' => $records,
            'company' => $company,
        ]);
    }

    public function clientDetails(Request $request, $companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->clientService->record($company, $slug);

        $record = $this->clientService->lazyLoad($request, $company, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/clients/Details', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function clientCreate($companySlug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->clientService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/clients/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function clientEdit(Request $request, $companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->clientService->record($company, $slug);
        $record = $this->clientService->lazyLoad($request, $company, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/companies/clients/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function clientSave(ClientRequest $request, $companySlug)
    {
        $company = $this->companyService->record($companySlug);

        $record = $this->clientService->new();
        Gate::authorize('create', $record);

        $result = $this->clientService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function clientUpdate(ClientRequest $request, $companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->clientService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->clientService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function clientActive($companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->clientService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->clientService->active($company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function clientInactive($companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->clientService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->clientService->inactive($company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function clientDelete($companySlug, $slug)
    {
        $company = $this->companyService->record($companySlug);
        $record  = $this->clientService->record($company, $slug);
        Gate::authorize('delete', $record);

        $result = $this->clientService->delete($company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
