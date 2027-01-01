<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct( private DashboardService $dashboard_service) {}

    public function getStats ()
    {
        return response()->json($this->dashboard_service->getStats());
    }
}
