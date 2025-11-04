<?php

namespace App\Contracts\Service\BackOffice;

use App\Models\MetalComposition;
use App\Models\MetalCompositionItem;
use Illuminate\Http\Request;

interface RecycleServiceContract
{
    public function metalComposition($slug): MetalComposition;
    public function metalCompositionSearch(Request $request);
    public function metalCompositionLazyLoad( MetalComposition $record): MetalComposition;

    public function metalCompositionItem(MetalComposition $metalComposition, $slug): MetalCompositionItem;
    public function metalCompositionItemSearch(Request $request, MetalComposition $metalComposition);
    public function metalCompositionItemLazyLoad( MetalComposition $metalComposition, MetalCompositionItem $record): MetalCompositionItem;
}
