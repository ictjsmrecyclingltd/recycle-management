<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\ClientServiceContract;
use App\Contracts\Service\BackOffice\CompanyServiceContract;
use App\Contracts\Service\BackOffice\EWasteServiceContract;
use App\Contracts\Service\BackOffice\MetalCompositionItemServiceContract;
use App\Contracts\Service\BackOffice\MetalCompositionServiceContract;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Http\Requests\CompanyRequest;
use App\Http\Requests\EWasteRequest;
use App\Http\Requests\MetalCompositionItemRequest;
use App\Http\Requests\MetalCompositionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class RecycleManagerController extends Controller
{
    protected CompanyServiceContract $companyService;
    protected EWasteServiceContract $eWasteService;
    protected ClientServiceContract $clientService;
    protected MetalCompositionServiceContract $metalCompositionService;
    protected MetalCompositionItemServiceContract $metalCompositionItemService;

    public function __construct(
        CompanyServiceContract $companyService,
        EWasteServiceContract $eWasteService,
        ClientServiceContract $clientService,
        MetalCompositionServiceContract $metalCompositionService,
        MetalCompositionItemServiceContract $metalCompositionItemService
    ) {
        $this->companyService              = $companyService;
        $this->eWasteService               = $eWasteService;
        $this->clientService               = $clientService;
        $this->metalCompositionService     = $metalCompositionService;
        $this->metalCompositionItemService = $metalCompositionItemService;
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
        $record  = $this->clientService->recordOnlyTrash($company, $slug);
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
        $record  = $this->clientService->recordWithTrash($company, $slug);
        Gate::authorize('delete', $record);

        $result = $this->clientService->delete($company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    // MetalComposition
    public function metalCompositionIndex(Request $request)
    {
        $record = $this->metalCompositionService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->metalCompositionService->search($request);

        return Inertia::render('back-office/recycle-manager/metal-compositions/Index', [
            'records' => $records,
        ]);
    }

    public function metalCompositionDetails(Request $request, $slug)
    {
        $record = $this->metalCompositionService->record($slug);

        $record                = $this->metalCompositionService->lazyLoad($request, $record);
        $metalCompositionItems = $this->metalCompositionItemService->search($request, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/Details', [
            'record'                => $record,
            'metalCompositionItems' => $metalCompositionItems,
        ]);
    }

    public function metalCompositionCreate()
    {
        $record = $this->metalCompositionService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/Create', [
            'record' => $record,
            'metalCompositionItems' => [],
        ]);
    }

    public function metalCompositionEdit(Request $request, $slug)
    {
        $record = $this->metalCompositionService->record($slug);
        $record = $this->metalCompositionService->lazyLoad($request, $record);
        $metalCompositionItems = $this->metalCompositionItemService->search($request, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/Create', [
            'record' => $record,
            'metalCompositionItems' => $metalCompositionItems,
        ]);
    }

    public function metalCompositionSave(MetalCompositionRequest $request)
    {
        $record = $this->metalCompositionService->new();
        Gate::authorize('create', $record);

        $result = $this->metalCompositionService->save($request, $record);

        if (isset($result["record"]) && ! ($result["record"] == null) && isset(($result["record"]->id))) {

            return to_route('back-office.recycle-manager.metal-compositions.edit', ["slug" => $result["record"]->slug])->with('flash_message', [
                'message' => $result['message'],
                'status'  => $result['status'],
            ]);
        }

        return to_route('back-office.recycle-manager.metal-compositions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionUpdate(metalCompositionRequest $request, $slug)
    {
        $record = $this->metalCompositionService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionService->save($request, $record);

        return to_route('back-office.recycle-manager.metal-compositions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionActive($slug)
    {
        $record = $this->metalCompositionService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionService->active($record);

        return to_route('back-office.recycle-manager.metal-compositions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionInactive($slug)
    {
        $record = $this->metalCompositionService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionService->inactive($record);

        return to_route('back-office.recycle-manager.metal-compositions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionDelete($slug)
    {
        $record = $this->metalCompositionService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->metalCompositionService->delete($record);

        return to_route('back-office.recycle-manager.metal-compositions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    // Metal Composition Item
    public function metalCompositionItemIndex(Request $request, $metalCompositionSlug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->metalCompositionItemService->search($request, $metalComposition);

        return Inertia::render('back-office/recycle-manager/metal-compositions/metal-composition-items/Index', [
            'records'          => $records,
            'metalComposition' => $metalComposition,
        ]);
    }

    public function metalCompositionItemDetails(Request $request, $metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemService->record($metalComposition, $slug);

        $record = $this->metalCompositionItemService->lazyLoad($request, $metalComposition, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/metal-composition-items/Details', [
            'record'           => $record,
            'metalComposition' => $metalComposition,
        ]);
    }

    public function metalCompositionItemCreate($metalCompositionSlug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/metal-composition-items/Create', [
            'record'           => $record,
            'metalComposition' => $metalComposition,
        ]);
    }

    public function metalCompositionItemEdit(Request $request, $metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemService->record($metalComposition, $slug);
        $record = $this->metalCompositionItemService->lazyLoad($request, $metalComposition, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/metal-composition-items/Create', [
            'record'           => $record,
            'metalComposition' => $metalComposition,
        ]);
    }

    public function metalCompositionItemSave(MetalCompositionItemRequest $request, $metalCompositionSlug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemService->new();
        Gate::authorize('create', $record);

        $result = $this->metalCompositionItemService->save($request, $metalComposition, $record);

        return to_route('back-office.recycle-manager.metal-compositions.metal-composition-items.index', ['metalCompositionSlug' => $metalComposition->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemUpdate(MetalCompositionItemRequest $request, $metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);
        $record           = $this->metalCompositionItemService->record($metalComposition, $slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionItemService->save($request, $metalComposition, $record);

        return to_route('back-office.recycle-manager.metal-compositions.metal-composition-items.index', ['metalCompositionSlug' => $metalComposition->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemDelete($metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);
        $record           = $this->metalCompositionItemService->record($metalComposition, $slug);
        Gate::authorize('delete', $record);

        $result = $this->metalCompositionItemService->delete($metalComposition, $record);

        return to_route('back-office.recycle-manager.metal-compositions.metal-composition-items.index', ['metalCompositionSlug' => $metalComposition->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemSyncSave(MetalCompositionItemRequest $request, $metalCompositionSlug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemService->new();
        Gate::authorize('create', $record);

        $result = $this->metalCompositionItemService->save($request, $metalComposition, $record);

        return back()->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemSyncUpdate(MetalCompositionItemRequest $request, $metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);
        $record           = $this->metalCompositionItemService->record($metalComposition, $slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionItemService->save($request, $metalComposition, $record);

        return back()->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemSyncDelete($metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionService->record($metalCompositionSlug);
        $record           = $this->metalCompositionItemService->record($metalComposition, $slug);
        Gate::authorize('delete', $record);

        $result = $this->metalCompositionItemService->delete($metalComposition, $record);

        return back()->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

}
