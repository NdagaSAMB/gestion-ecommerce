<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class MarketingService
{
    public function createCampaign(array $data)
    {
        return Campaign::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'budget' => $data['budget'] ?? 0,
            'target_audience' => $data['target_audience'] ?? 'all',
            'status' => 'draft',
            'discount_type' => $data['discount_type'] ?? null,
            'discount_value' => $data['discount_value'] ?? 0,
        ]);
    }

    public function getCampaignStats($campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);
        
        return [
            'campaign' => $campaign,
            'total_customers' => $this->getTargetCustomersCount($campaign),
            'orders_generated' => $this->getOrdersFromCampaign($campaignId),
            'revenue_generated' => $this->getRevenueFromCampaign($campaignId),
            'roi' => $this->calculateROI($campaignId),
        ];
    }

    public function getActiveCampaigns()
    {
        return Campaign::where('status', 'active')
                     ->where('start_date', '<=', now())
                     ->where('end_date', '>=', now())
                     ->orderBy('end_date')
                     ->get();
    }

    public function getCustomerSegments()
    {
        return [
            'new_customers' => Customer::where('created_at', '>=', now()->subDays(30))->count(),
            'active_customers' => Customer::whereHas('orders', function($q) {
                $q->where('created_at', '>=', now()->subDays(90));
            })->count(),
            'vip_customers' => Customer::whereHas('orders', function($q) {
                $q->where('created_at', '>=', now()->subYear());
            })->havingRaw('SUM(total) > 1000')->count(),
            'inactive_customers' => Customer::whereDoesntHave('orders', function($q) {
                $q->where('created_at', '>=', now()->subDays(180));
            })->count(),
        ];
    }

    private function getTargetCustomersCount($campaign)
    {
        $query = Customer::query();

        switch ($campaign->target_audience) {
            case 'new':
                $query->where('created_at', '>=', now()->subDays(30));
                break;
            case 'active':
                $query->whereHas('orders', function($q) {
                    $q->where('created_at', '>=', now()->subDays(90));
                });
                break;
            case 'vip':
                $query->whereHas('orders', function($q) {
                    $q->where('created_at', '>=', now()->subYear());
                })->havingRaw('SUM(total) > 1000');
                break;
        }

        return $query->count();
    }

    private function getOrdersFromCampaign($campaignId)
    {
        return Order::where('campaign_id', $campaignId)->count();
    }

    private function getRevenueFromCampaign($campaignId)
    {
        return Order::where('campaign_id', $campaignId)->sum('total');
    }

    private function calculateROI($campaignId)
    {
        $revenue = $this->getRevenueFromCampaign($campaignId);
        $campaign = Campaign::findOrFail($campaignId);
        
        return $campaign->budget > 0 ? (($revenue - $campaign->budget) / $campaign->budget) * 100 : 0;
    }
}
