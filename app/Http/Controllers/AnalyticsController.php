<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    public function index()
    {
        $metrics = $this->analyticsService->getDashboardMetrics();
        $ticketsByRaffle = $this->analyticsService->getTicketsByRaffle();
        $clientsGrowth = $this->analyticsService->getClientsGrowth();

        return view('analytics.index', compact('metrics', 'ticketsByRaffle', 'clientsGrowth'));
    }
}
