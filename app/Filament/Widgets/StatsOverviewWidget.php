<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Rating;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = true;

    protected function getStats(): array
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $averageRating = Rating::avg('stars');

        return [
            Stat::make('Total Pesanan', $totalOrders)
                ->description('Semua pesanan masuk')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary')
                ->chart([7, 3, 4, 5, 6, 3, 5]),

            Stat::make('Menunggu Diproses', $pendingOrders)
                ->description('Pesanan pending')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([3, 5, 2, 4, 3, 6, 2]),

            Stat::make('Selesai', $completedOrders)
                ->description('Pesanan completed')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([4, 2, 6, 3, 5, 4, 7]),

            Stat::make('Rating Rata-rata', $averageRating ? number_format($averageRating, 1) . ' ⭐' : 'Belum ada')
                ->description('Dari ' . Rating::count() . ' ulasan')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),
        ];
    }
}
