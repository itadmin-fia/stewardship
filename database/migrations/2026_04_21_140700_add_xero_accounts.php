<?php

use Illuminate\Database\Migrations\Migration;
use Symfony\Component\Console\Output\ConsoleOutput;
use App\Models\XeroAccount;
use App\Helpers\CacheHelper;

return new class extends Migration
{
    private function trans($dept_name)
    {
        $dept_id = CacheHelper::CacheFindObj('departments', 'name', $dept_name)['id'];
        return $dept_id;      
    }
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $output = new ConsoleOutput();
        $output->writeln('
<info>Adding New Xero Accounts Requested By Business on 4/21/2026</info>');

        XeroAccount::create([
            'code' => '1140000000',
            'name' => 'Payroll Clearing',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);
        XeroAccount::create([
            'code' => '2020000000',
            'name' => 'Refundable Deposits',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);
        XeroAccount::create([
            'code' => '2130100000',
            'name' => 'Unearned Testing & Assessment Fee - ES',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);
        XeroAccount::create([
            'code' => '2130200000',
            'name' => 'Unearned Testing & Assessment Fee - MS',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);
        XeroAccount::create([
            'code' => '2130300000',
            'name' => 'Unearned Testing & Assessment Fee - HS',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);
        XeroAccount::create([
            'code' => '2140100000',
            'name' => 'Unearned Reg. Fee - ES',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);
        XeroAccount::create([
            'code' => '2140200000',
            'name' => 'Unearned Reg. Fee - MS',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);
        XeroAccount::create([
            'code' => '2140300000',
            'name' => 'Unearned Reg. Fee - HS',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);
        XeroAccount::create([
            'code' => '2144000100',
            'name' => 'Unearned- Other Income (Facility Usage, Miscellaneous, etc.)',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);
        XeroAccount::create([
            'code' => '2145000100',
            'name' => 'Unearned Apartment Income',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
            'used_budget' => '0',
            'pending_budget' => '0',
        ]);

        $output->writeln('<info>Accounts created.</info>');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $output = new ConsoleOutput();
        $output->writeln('
<info>Rolling Back New Xero Accounts Requested By Business on 4/21/2026</info>');

        // Define your list of codes
        $codes = ['1140000000', '2020000000', '2130100000', '2130200000', '2130300000', '2140100000', '2140200000', '2140300000', '2144000100', '2145000100'];

        // Delete the accounts
        $deletedCount = XeroAccount::whereIn('code', $codes)->delete();
        $output->writeln("<info>{$deletedCount} Accounts deleted.</info>");
    }
};