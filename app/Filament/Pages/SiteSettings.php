<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class SiteSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $title = 'Site Settings';

    protected static ?string $navigationGroup = 'Super Settings';

    protected static ?int $navigationSort = 90;

    protected static string $view = 'filament.pages.site-settings';

    public bool $maintenanceEnabled = false;

    public bool $showProductPrices = true;

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->isSuperAdmin();
    }

    protected static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function mount(): void
    {
        $this->maintenanceEnabled = SiteSetting::maintenanceEnabled();
        $this->showProductPrices = SiteSetting::showProductPrices();
    }

    public function updatedShowProductPrices(bool $value): void
    {
        abort_unless(static::canAccess(), 403);

        if (! Schema::hasColumn('site_settings', 'show_product_prices')) {
            $this->showProductPrices = true;

            Notification::make()
                ->title('Database setup required')
                ->body('Run php artisan migrate to enable product price settings.')
                ->danger()
                ->send();

            return;
        }

        SiteSetting::setShowProductPrices($value);

        Notification::make()
            ->title($value ? 'Product prices are visible' : 'Product prices are hidden')
            ->success()
            ->send();
    }

    public function updatedMaintenanceEnabled(bool $value): void
    {
        if (! SiteSetting::tableExists()) {
            $this->maintenanceEnabled = false;

            Notification::make()
                ->title('Database setup required')
                ->body('Run php artisan migrate on the server to enable maintenance mode.')
                ->danger()
                ->send();

            return;
        }

        SiteSetting::setMaintenanceEnabled($value);

        Notification::make()
            ->title($value ? 'Maintenance mode enabled' : 'Maintenance mode disabled')
            ->body($value
                ? 'The public website now shows the maintenance page. The admin panel remains accessible.'
                : 'The public website is live again.')
            ->success()
            ->send();
    }
}
