<?php
namespace App\Contracts\Service\BackOffice;

use App\Http\Requests\MetalCompositionItemRequest;
use App\Models\MetalComposition;
use App\Models\MetalCompositionItem;
use Illuminate\Http\Request;

interface MetalCompositionItemServiceContract
{
    public function new (): MetalCompositionItem;
    public function record(MetalComposition $metalComposition, string $slug): MetalCompositionItem;
    public function lazyLoad(Request $request, MetalComposition $metalComposition, MetalCompositionItem $record): MetalCompositionItem;
    public function search(Request $request, MetalComposition $metalComposition);
    public function save(MetalCompositionItemRequest $request, MetalComposition $metalComposition, MetalCompositionItem $record): array;
    public function active(MetalComposition $metalComposition, MetalCompositionItem $record): array;
    public function inactive(MetalComposition $metalComposition, MetalCompositionItem $record): array;
    public function delete(MetalComposition $metalComposition, MetalCompositionItem $record): array;
}
