<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserAddress;
use App\Models\Account;

class ManageUserAddresses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'addresses:manage {action} {--email=} {--id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage user addresses from command line';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');
        $email = $this->option('email');
        $id = $this->option('id');

        switch ($action) {
            case 'list':
                $this->listAddresses($email);
                break;
            case 'show':
                $this->showAddress($id);
                break;
            case 'delete':
                $this->deleteAddress($id);
                break;
            case 'stats':
                $this->showStats();
                break;
            default:
                $this->error('Invalid action. Use: list, show, delete, or stats');
                return 1;
        }

        return 0;
    }

    private function listAddresses($email = null)
    {
        $query = UserAddress::query();

        if ($email) {
            $query->where('email', $email);
        }

        $addresses = $query->orderBy('email')->orderBy('is_default', 'desc')->get();

        if ($addresses->isEmpty()) {
            $this->info('No addresses found.');
            return;
        }

        $this->table(
            ['ID', 'Email', 'Name', 'Address', 'City', 'Default'],
            $addresses->map(function ($address) {
                return [
                    $address->id,
                    $address->email,
                    $address->first_name . ' ' . $address->last_name,
                    $address->address,
                    $address->city,
                    $address->is_default ? 'Yes' : 'No'
                ];
            })
        );
    }

    private function showAddress($id)
    {
        if (!$id) {
            $this->error('Address ID is required. Use --id=ADDRESS_ID');
            return;
        }

        $address = UserAddress::find($id);

        if (!$address) {
            $this->error('Address not found.');
            return;
        }

        $this->info("Address Details:");
        $this->line("ID: {$address->id}");
        $this->line("Email: {$address->email}");
        $this->line("Name: {$address->first_name} {$address->last_name}");
        $this->line("Phone: {$address->phone}");
        $this->line("Address: {$address->address}");
        $this->line("City: {$address->city}");
        $this->line("Province: {$address->province}");
        $this->line("Postal Code: {$address->postal_code}");
        $this->line("Country: {$address->country}");
        $this->line("Default: " . ($address->is_default ? 'Yes' : 'No'));
        $this->line("Created: {$address->created_at}");
        $this->line("Updated: {$address->updated_at}");
    }

    private function deleteAddress($id)
    {
        if (!$id) {
            $this->error('Address ID is required. Use --id=ADDRESS_ID');
            return;
        }

        $address = UserAddress::find($id);

        if (!$address) {
            $this->error('Address not found.');
            return;
        }

        if ($address->is_default) {
            $this->error('Cannot delete default address.');
            return;
        }

        if ($this->confirm("Are you sure you want to delete address ID {$id}?")) {
            $address->delete();
            $this->info('Address deleted successfully.');
        }
    }

    private function showStats()
    {
        $totalAddresses = UserAddress::count();
        $defaultAddresses = UserAddress::where('is_default', true)->count();
        $uniqueUsers = UserAddress::distinct('email')->count();

        $this->info("Address Statistics:");
        $this->line("Total Addresses: {$totalAddresses}");
        $this->line("Default Addresses: {$defaultAddresses}");
        $this->line("Unique Users: {$uniqueUsers}");

        if ($totalAddresses > 0) {
            $avgPerUser = round($totalAddresses / $uniqueUsers, 2);
            $this->line("Average Addresses per User: {$avgPerUser}");
        }
    }
}
