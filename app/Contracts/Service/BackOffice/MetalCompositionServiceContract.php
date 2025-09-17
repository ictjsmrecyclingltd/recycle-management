<?php

namespace App\Contracts\Service\BackOffice;

use App\Models\MetalComposition;
use Illuminate\Http\Request;
use App\Http\Requests\MetalCompositionRequest;

interface MetalCompositionServiceContract
{
    public function new(): MetalComposition;
    public function record(string $slug): MetalComposition;
    public function lazyLoad(Request $request, MetalComposition $record): MetalComposition;
    public function search(Request $request);
    public function save(MetalCompositionRequest $request, MetalComposition $record): array;
    public function active(MetalComposition $record): array;
    public function inactive(MetalComposition $record): array;
    public function delete(MetalComposition $record): array;
}
