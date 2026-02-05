<?php

namespace App\Console\Commands;

use App\Models\AppPaymentBank;
use App\Models\AppPaymentGateway;
use App\Models\AppType;
use App\Models\CronjobConfiguration;
use App\Models\MtAccount;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdjustUatDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:adjust-uat-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Adjust UAT data for clients';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Adjusting UAT data for clients...');

        $userDomain = 'ingot.client';
        $userEmail = DB::raw('CONCAT(application_id, "@' . $userDomain . '")');
        $usedHashedPassword = Hash::make('UserU@2025&');

        $employeeDomain = 'ingot.employee';
        $employeeEmail = DB::raw('CONCAT(application_id, "@' . $employeeDomain . '")');
        $employeeHashedPassword = Hash::make('EmployeeU@2026&');

        $targetedDate = now()->subDays(10);

        $phonePrefix = (string) random_int(100, 999);
        $phone = DB::raw('CONCAT("' . $phonePrefix . '-", application_id, LPAD(FLOOR(RAND() * 10000), 4, 0))');

        $this->info('Updating client users...');
        User::query()
            ->whereHas('role', function ($query) {
                $query->whereIn('name', Role::$client_roles);
            })
            ->where('created_at', '<', $targetedDate)
            ->whereNot('email', $userEmail)
            ->update([
                'password' => $usedHashedPassword,
                'email' => $userEmail,
                'phone' => $phone,
            ]);

        $this->info('Updating employee users...');
        User::query()
            ->whereHas('application.appType', function ($query) {
                $query->where('name', AppType::EMPLOYEE);
            })
            ->where('created_at', '<', $targetedDate)
            ->whereNot('email', $employeeEmail)
            ->update([
                'password' => $employeeHashedPassword,
                'email' => $employeeEmail,
                'phone' => $phone,
            ]);

        $this->info('Clients data adjusted. Each client has a unique password.');

        $this->info('Disabling cronjobs commands...');
        CronjobConfiguration::query()->update([
            'is_active' => 0,
        ]);
        $this->info('Cronjobs commands are disabled.');

        $this->info('Deleting old payment banks and gateways...');
        AppPaymentBank::query()
            ->where('created_at', '<', $targetedDate)
            ->forceDelete();

        AppPaymentGateway::query()
            ->where('created_at', '<', $targetedDate)
            ->forceDelete();
        $this->info('Old payment banks and gateways deleted.');

        $this->info('Deleting old MT accounts...');
        MtAccount::query()
            ->where('created_at', '<', $targetedDate)
            ->with([
                'mtGroup'
            ])
            ->chunk(500, function ($mtAccounts) {
                $mtAccounts->each->forceDelete();
                $this->info('Deleted batch of MT accounts.');
            });
        $this->info('Old MT accounts deleted.');

        return Command::SUCCESS;
    }
}
