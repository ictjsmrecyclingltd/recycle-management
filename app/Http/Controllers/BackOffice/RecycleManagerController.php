<?php
namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\ClientManagementService;
use App\Services\BackOffice\CompanyManagementService;
use App\Services\BackOffice\EWasteManagementService;
use App\Services\BackOffice\MetalCompositionItemManagementService;
use App\Services\BackOffice\MetalCompositionManagementService;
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
    protected CompanyManagementService $companyManagementService;
    protected EWasteManagementService $eWasteManagementService;
    protected ClientManagementService $clientManagementService;
    protected MetalCompositionManagementService $metalCompositionManagementService;
    protected MetalCompositionItemManagementService $metalCompositionItemManagementService;

    public function __construct(
        CompanyManagementService $companyManagementService,
        EWasteManagementService $eWasteManagementService,
        ClientManagementService $clientManagementService,
        MetalCompositionManagementService $metalCompositionManagementService,
        MetalCompositionItemManagementService $metalCompositionItemManagementService
    ) {
        $this->companyManagementService              = $companyManagementService;
        $this->eWasteManagementService               = $eWasteManagementService;
        $this->clientManagementService               = $clientManagementService;
        $this->metalCompositionManagementService     = $metalCompositionManagementService;
        $this->metalCompositionItemManagementService = $metalCompositionItemManagementService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index()
    {
        return Inertia::render('back-office/recycle-manager/Index');
    }

    // Company
    public function companyIndex(Request $request)
    {
        $record = $this->companyManagementService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->companyManagementService->search($request);

        return Inertia::render('back-office/recycle-manager/companies/Index', [
            'records' => $records,
        ]);
    }

    public function companyDetails(Request $request, $slug)
    {
        $record = $this->companyManagementService->record($slug);

        $record = $this->companyManagementService->lazyLoad( $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/Details', [
            'record' => $record,
        ]);
    }

    public function companyCreate()
    {
        $record = $this->companyManagementService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/Create', [
            'record' => $record,
        ]);
    }

    public function companyEdit(Request $request, $slug)
    {
        $record = $this->companyManagementService->record($slug);
        $record = $this->companyManagementService->lazyLoad( $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/companies/Create', [
            'record' => $record,
        ]);
    }

    public function companySave(CompanyRequest $request)
    {
        $record = $this->companyManagementService->new();
        Gate::authorize('create', $record);

        $result = $this->companyManagementService->save($request, $record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function companyUpdate(CompanyRequest $request, $slug)
    {
        $record = $this->companyManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->companyManagementService->save($request, $record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function companyActive($slug)
    {
        $record = $this->companyManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->companyManagementService->active($record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function companyInactive($slug)
    {
        $record = $this->companyManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->companyManagementService->inactive($record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function companyDelete($slug)
    {
        $record = $this->companyManagementService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->companyManagementService->delete($record);

        return to_route('back-office.recycle-manager.companies.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    // EWaste
    public function eWasteIndex(Request $request, $companySlug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->eWasteManagementService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->eWasteManagementService->search($request, $company);

        return Inertia::render('back-office/recycle-manager/companies/e-wastes/Index', [
            'records' => $records,
            'company' => $company,
        ]);
    }

    public function eWasteDetails(Request $request, $companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->eWasteManagementService->record($company, $slug);

        $record = $this->eWasteManagementService->lazyLoad( $company, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/e-wastes/Details', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function eWasteCreate($companySlug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->eWasteManagementService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/e-wastes/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function eWasteEdit(Request $request, $companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->eWasteManagementService->record($company, $slug);
        $record = $this->eWasteManagementService->lazyLoad( $company, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/companies/e-wastes/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function eWasteSave(EWasteRequest $request, $companySlug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->eWasteManagementService->new();
        Gate::authorize('create', $record);

        $result = $this->eWasteManagementService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function eWasteUpdate(EWasteRequest $request, $companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);
        $record  = $this->eWasteManagementService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->eWasteManagementService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function eWasteActive($companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);
        $record  = $this->eWasteManagementService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->eWasteManagementService->active($company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function eWasteInactive($companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);
        $record  = $this->eWasteManagementService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->eWasteManagementService->inactive($company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function eWasteDelete($companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);
        $record  = $this->eWasteManagementService->record($company, $slug);
        Gate::authorize('delete', $record);

        $result = $this->eWasteManagementService->delete($company, $record);

        return to_route('back-office.recycle-manager.companies.e-wastes.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    // Client
    public function clientIndex(Request $request, $companySlug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->clientManagementService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->clientManagementService->search($request, $company);

        return Inertia::render('back-office/recycle-manager/companies/clients/Index', [
            'records' => $records,
            'company' => $company,
        ]);
    }

    public function clientDetails(Request $request, $companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->clientManagementService->record($company, $slug);

        $record = $this->clientManagementService->lazyLoad( $company, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/clients/Details', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function clientCreate($companySlug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->clientManagementService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/companies/clients/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function clientEdit(Request $request, $companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->clientManagementService->record($company, $slug);
        $record = $this->clientManagementService->lazyLoad( $company, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/companies/clients/Create', [
            'record'  => $record,
            'company' => $company,
        ]);
    }

    public function clientSave(ClientRequest $request, $companySlug)
    {
        $company = $this->companyManagementService->record($companySlug);

        $record = $this->clientManagementService->new();
        Gate::authorize('create', $record);

        $result = $this->clientManagementService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function clientUpdate(ClientRequest $request, $companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);
        $record  = $this->clientManagementService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->clientManagementService->save($request, $company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function clientActive($companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);
        $record  = $this->clientManagementService->recordOnlyTrash($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->clientManagementService->active($company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function clientInactive($companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);
        $record  = $this->clientManagementService->record($company, $slug);
        Gate::authorize('update', $record);

        $result = $this->clientManagementService->inactive($company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function clientDelete($companySlug, $slug)
    {
        $company = $this->companyManagementService->record($companySlug);
        $record  = $this->clientManagementService->recordWithTrash($company, $slug);
        Gate::authorize('delete', $record);

        $result = $this->clientManagementService->delete($company, $record);

        return to_route('back-office.recycle-manager.companies.clients.index', ['companySlug' => $company->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    // MetalComposition
    public function metalCompositionIndex(Request $request)
    {
        $record = $this->metalCompositionManagementService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->metalCompositionManagementService->search($request);

        return Inertia::render('back-office/recycle-manager/metal-compositions/Index', [
            'records' => $records,
        ]);
    }

    public function metalCompositionDetails(Request $request, $slug)
    {
        $record = $this->metalCompositionManagementService->record($slug);

        $record                = $this->metalCompositionManagementService->lazyLoad( $record);
        $metalCompositionItems = $this->metalCompositionItemManagementService->search($request, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/Details', [
            'record'                => $record,
            'metalCompositionItems' => $metalCompositionItems,
        ]);
    }

    public function metalCompositionCreate()
    {
        $record = $this->metalCompositionManagementService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/Create', [
            'record' => $record,
            'metalCompositionItems' => [],
        ]);
    }

    public function metalCompositionEdit(Request $request, $slug)
    {
        $record = $this->metalCompositionManagementService->record($slug);
        $record = $this->metalCompositionManagementService->lazyLoad( $record);
        $metalCompositionItems = $this->metalCompositionItemManagementService->search($request, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/Create', [
            'record' => $record,
            'metalCompositionItems' => $metalCompositionItems,
        ]);
    }

    public function metalCompositionSave(MetalCompositionRequest $request)
    {
        $record = $this->metalCompositionManagementService->new();
        Gate::authorize('create', $record);

        $result = $this->metalCompositionManagementService->save($request, $record);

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
        $record = $this->metalCompositionManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionManagementService->save($request, $record);

        return to_route('back-office.recycle-manager.metal-compositions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionActive($slug)
    {
        $record = $this->metalCompositionManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionManagementService->active($record);

        return to_route('back-office.recycle-manager.metal-compositions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionInactive($slug)
    {
        $record = $this->metalCompositionManagementService->record($slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionManagementService->inactive($record);

        return to_route('back-office.recycle-manager.metal-compositions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionDelete($slug)
    {
        $record = $this->metalCompositionManagementService->record($slug);
        Gate::authorize('delete', $record);

        $result = $this->metalCompositionManagementService->delete($record);

        return to_route('back-office.recycle-manager.metal-compositions.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    // Metal Composition Item
    public function metalCompositionItemIndex(Request $request, $metalCompositionSlug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemManagementService->new();
        Gate::authorize('viewAny', $record);

        $records = $this->metalCompositionItemManagementService->search($request, $metalComposition);

        return Inertia::render('back-office/recycle-manager/metal-compositions/metal-composition-items/Index', [
            'records'          => $records,
            'metalComposition' => $metalComposition,
        ]);
    }

    public function metalCompositionItemDetails(Request $request, $metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemManagementService->record($metalComposition, $slug);

        $record = $this->metalCompositionItemManagementService->lazyLoad( $metalComposition, $record);

        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/metal-composition-items/Details', [
            'record'           => $record,
            'metalComposition' => $metalComposition,
        ]);
    }

    public function metalCompositionItemCreate($metalCompositionSlug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemManagementService->new();
        Gate::authorize('create', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/metal-composition-items/Create', [
            'record'           => $record,
            'metalComposition' => $metalComposition,
        ]);
    }

    public function metalCompositionItemEdit(Request $request, $metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemManagementService->record($metalComposition, $slug);
        $record = $this->metalCompositionItemManagementService->lazyLoad( $metalComposition, $record);
        Gate::authorize('update', $record);

        return Inertia::render('back-office/recycle-manager/metal-compositions/metal-composition-items/Create', [
            'record'           => $record,
            'metalComposition' => $metalComposition,
        ]);
    }

    public function metalCompositionItemSave(MetalCompositionItemRequest $request, $metalCompositionSlug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemManagementService->new();
        Gate::authorize('create', $record);

        $result = $this->metalCompositionItemManagementService->save($request, $metalComposition, $record);

        return to_route('back-office.recycle-manager.metal-compositions.metal-composition-items.index', ['metalCompositionSlug' => $metalComposition->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemUpdate(MetalCompositionItemRequest $request, $metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);
        $record           = $this->metalCompositionItemManagementService->record($metalComposition, $slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionItemManagementService->save($request, $metalComposition, $record);

        return to_route('back-office.recycle-manager.metal-compositions.metal-composition-items.index', ['metalCompositionSlug' => $metalComposition->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemDelete($metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);
        $record           = $this->metalCompositionItemManagementService->record($metalComposition, $slug);
        Gate::authorize('delete', $record);

        $result = $this->metalCompositionItemManagementService->delete($metalComposition, $record);

        return to_route('back-office.recycle-manager.metal-compositions.metal-composition-items.index', ['metalCompositionSlug' => $metalComposition->slug])->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemSyncSave(MetalCompositionItemRequest $request, $metalCompositionSlug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);

        $record = $this->metalCompositionItemManagementService->new();
        Gate::authorize('create', $record);

        $result = $this->metalCompositionItemManagementService->save($request, $metalComposition, $record);

        return back()->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemSyncUpdate(MetalCompositionItemRequest $request, $metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);
        $record           = $this->metalCompositionItemManagementService->record($metalComposition, $slug);
        Gate::authorize('update', $record);

        $result = $this->metalCompositionItemManagementService->save($request, $metalComposition, $record);

        return back()->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function metalCompositionItemSyncDelete($metalCompositionSlug, $slug)
    {
        $metalComposition = $this->metalCompositionManagementService->record($metalCompositionSlug);
        $record           = $this->metalCompositionItemManagementService->record($metalComposition, $slug);
        Gate::authorize('delete', $record);

        $result = $this->metalCompositionItemManagementService->delete($metalComposition, $record);

        return back()->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

}
