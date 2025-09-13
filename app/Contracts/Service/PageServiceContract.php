<?php
namespace App\Contracts\Service;

use App\Http\Requests\ContactSendMessage;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

interface PageServiceContract
{
    public function service($slug): Service;
    public function order($slug): Order;
    public function orderLazyLoad(Request $request, Order $order): Order;
    public function serviceLazyLoad(Request $request, Service $order): Service;
    public function services(Request $request);
    public function sendMessage(ContactSendMessage $request): array;
}
