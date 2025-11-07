<?php

namespace Database\Seeders;

use App\Models\XeroAccount;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Symfony\Component\Console\Output\ConsoleOutput;
use App\Helpers\CacheHelper;
use App\Models\Department;

class XeroAccountSeeder extends Seeder
{
    private function trans($dept_name)
    {
        $dept_id = CacheHelper::CacheFindObj('departments', 'name', $dept_name)['id'];
        return $dept_id;      
    }

    private function sync_departments(ConsoleOutput $output)
    {
        $output->writeln('  Syncing Departments...');
        $phil_id = User::where('email', '=', 'business.mgr@fia.edu.ph')->first()->staff_id;
        $beth_id = User::where('email', '=', 'beth.brato@fia.edu.ph')->first()->staff_id;
        $sharon_id = User::where('email', '=', 'sharon.dunham@fia.edu.ph')->first()->staff_id;
        $kellie_id = User::where('email', '=', 'kellie.turner@fia.edu.ph')->first()->staff_id;
        $head_id = User::where('email', '=', 'headofschool@fia.edu.ph')->first()->staff_id;
        $it_id = User::where('email', '=', 'it.admin@fia.edu.ph')->first()->staff_id;
        $fac_id = User::where('email', '=', 'facility.mgr@fia.edu.ph')->first()->staff_id;
        Department::create([
            'name' => 'Admin',
            'head_id' => $phil_id,
            'acting_head_id' => null,
        ]);
        Department::create([
            'name' => 'Elementary School',
            'head_id' => $beth_id,
            'acting_head_id' => null,
        ]);
        Department::create([
            'name' => 'Middle School',
            'head_id' => $sharon_id,
            'acting_head_id' => null,
        ]);       
        Department::create([
            'name' => 'High School',
            'head_id' => $kellie_id,
            'acting_head_id' => null,
        ]); 
        Department::create([
            'name' => 'General Academics',
            'head_id' => $head_id,
            'acting_head_id' => null,
        ]); 
        Department::create([
            'name' => 'IT',
            'head_id' => $it_id,
            'acting_head_id' => null,
        ]); 
        Department::create([
            'name' => 'Facility',
            'head_id' => $fac_id,
            'acting_head_id' => null,
        ]); 
        CacheHelper::Cache('departments', true);
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $output = new ConsoleOutput();

        $this->sync_departments($output);

        $output->writeln('  Seeding Xero Accounts...');
        $output->writeln('  >>1-20');
XeroAccount::create([
            'code' => '1210000000',
            'name' => 'Prepaid Insurance',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1220000000',
            'name' => 'Prepaid Expenses',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1230000000',
            'name' => 'Prepayments - Others',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1510000000',
            'name' => 'Inventory - Student Uniform',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1520000000',
            'name' => 'Inventory - Pop',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1710000000',
            'name' => 'Land',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1720000000',
            'name' => 'Building',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1725000000',
            'name' => 'Building Improvements',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1730000000',
            'name' => 'Equipment',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1735000000',
            'name' => 'Vehicle',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1740000000',
            'name' => 'Furniture & Fixtures',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1745000000',
            'name' => 'Program Software',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1750000000',
            'name' => 'Construction in Progress',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '1760000000',
            'name' => 'Leasehold Improvements - Infrastructure & Building',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '2024000000',
            'name' => 'Accrued Expenses - Other Payables',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '2025000000',
            'name' => 'Accrued Expenses - Employee Benefits (Short-Term)',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '2030000000',
            'name' => 'Taxes Withheld on Contractual Services',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '2035000000',
            'name' => 'Taxes Withheld on Employees',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '2040000000',
            'name' => 'SSS/PHIC/HDMF Payable',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '2044000000',
            'name' => 'Solar Project Fund',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
        $output->writeln('  >>21-40');
XeroAccount::create([
            'code' => '2050000000',
            'name' => 'Employee Savings Plan',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '2220000000',
            'name' => 'Accrued Expenses - Retirement Benefits',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '2230000000',
            'name' => 'Accrued Expenses - Employee Benefits (Long Term)',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '3540000000',
            'name' => 'Employee General Fund',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6010100000',
            'name' => 'ES; Teaching Aids & Supplies Expense',
            'department_id' => $this->trans('Elementary School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6010200000',
            'name' => 'MS; Teaching Aids & Supplies Expense',
            'department_id' => $this->trans('Middle School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6010300000',
            'name' => 'HS; Teaching Aids & Supplies Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6020100000',
            'name' => 'ES; Consumables/Textbooks Expense',
            'department_id' => $this->trans('Elementary School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6020200000',
            'name' => 'MS; Consumables/Textbooks Expense',
            'department_id' => $this->trans('Middle School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6020300000',
            'name' => 'HS; Consumables/Textbooks Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6025100000',
            'name' => 'ES; Office Supplies Expense',
            'department_id' => $this->trans('Elementary School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6025200000',
            'name' => 'MS; Office Supplies Expense',
            'department_id' => $this->trans('Middle School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6025300000',
            'name' => 'HS; Office Supplies Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6030300000',
            'name' => 'HS; Athletics Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6040200000',
            'name' => 'MS; Student Government Expense',
            'department_id' => $this->trans('Middle School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6040300000',
            'name' => 'HS; Student Government Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6050200000',
            'name' => 'MS; Outdoor Education Expense',
            'department_id' => $this->trans('Middle School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6050300000',
            'name' => 'HS; Outdoor Education Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6060300000',
            'name' => 'HS; Drama Program Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6070300000',
            'name' => 'HS; Welcome Back/Orientation Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6080300000',
            'name' => 'HS; Senior Transition Retreat Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
        $output->writeln('  >>41-60');
XeroAccount::create([
            'code' => '6105400000',
            'name' => 'Art Program',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6110100000',
            'name' => 'ES; Online Courses Expense',
            'department_id' => $this->trans('Elementary School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6110200000',
            'name' => 'MS; Online Courses Expense',
            'department_id' => $this->trans('Middle School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6110300000',
            'name' => 'HS; Online Courses Expense',
            'department_id' => $this->trans('High School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6110400000',
            'name' => 'Online Courses Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6115400000',
            'name' => 'Assessment - Standardized Testing Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6120400000',
            'name' => 'Assessment - Admission Testing Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6125100000',
            'name' => 'ES: Educational Trips Expense',
            'department_id' => $this->trans('Elementary School'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6125400000',
            'name' => 'Educational Trips Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6130400000',
            'name' => 'Academic Software Program Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6135400000',
            'name' => 'Guidance and Counselling Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6145400000',
            'name' => 'Music Program Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6150400000',
            'name' => 'Physical Education Program Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6160400000',
            'name' => 'Special Education Program Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6165400000',
            'name' => 'Special Events & Contests Events',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6180400000',
            'name' => 'Lib; Library Support Service Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6185400000',
            'name' => 'Lib; Library Supplies & Textbooks Expense',
            'department_id' => $this->trans('General Academics'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6201500000',
            'name' => 'Employee Salaries Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6201500001',
            'name' => 'Employee Overtime & Holiday Pay',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6202500000',
            'name' => 'Employee Benefits Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
        $output->writeln('  >>61-80');
XeroAccount::create([
            'code' => '6202500001',
            'name' => 'SSS/PHIC/HDMF ER Premium Share',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6203500000',
            'name' => 'Contractual Labor Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6204500000',
            'name' => 'Employee Retirement Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6205500000',
            'name' => 'Accreditation Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6207500000',
            'name' => 'Office Equipment & Maintenance Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6208500000',
            'name' => 'Insurance Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6209500000',
            'name' => 'Office Supplies Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6210500000',
            'name' => 'IT Supplies & Maintenance Expense',
            'department_id' => $this->trans('IT'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6211500000',
            'name' => 'Canteen Supplies Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6211500001',
            'name' => 'Kitchen Supplies Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6212500000',
            'name' => 'Recruitment Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6213500000',
            'name' => 'Copier Supplies Expense',
            'department_id' => $this->trans('IT'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6214500000',
            'name' => 'Utilities Telephone Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6215500000',
            'name' => 'Internet Charge Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6216500000',
            'name' => 'Bank Charge Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6217500000',
            'name' => 'Travel Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6218500000',
            'name' => 'Postage & Shipping Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6219500000',
            'name' => 'Legal, Prof. Fees & Notary Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6220500000',
            'name' => 'Taxes & Licenses',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6221500000',
            'name' => 'Marketing & Promotional Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
        $output->writeln('  >>81-100');
XeroAccount::create([
            'code' => '6222500000',
            'name' => 'Salaried Staff Functions & Hospitality Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6223500000',
            'name' => 'Supported Staff Functions & Hospitality Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6224500000',
            'name' => 'Public Relation Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6225500000',
            'name' => 'Contingency Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6225500001',
            'name' => 'Child Safety Program Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6226500001',
            'name' => 'Board Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6227500000',
            'name' => 'Staff Development Expense - Supported',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6227500001',
            'name' => 'Staff Development Expense - Salaried',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6228500000',
            'name' => 'Vehicle Expense',
            'department_id' => $this->trans('Facility'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6230500000',
            'name' => 'Staff Community Aids & Assistance',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6231500000',
            'name' => 'Transportation Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6232500000',
            'name' => 'Bad Debts Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6233500000',
            'name' => 'Customs Duties Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6234500000',
            'name' => 'Admin Software/Maintenance Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6256500000',
            'name' => 'Staff Uniform Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6257500000',
            'name' => 'Medical & Supplies Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6260500000',
            'name' => 'Interest Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6265500000',
            'name' => 'Cash Discount Expense - Tuition & Capital',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6310600000',
            'name' => 'Security Charge Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6315600000',
            'name' => 'Utilities - Electricity Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
        $output->writeln('  >>101-120');
XeroAccount::create([
            'code' => '6320600000',
            'name' => 'Utilities - Water Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6325600000',
            'name' => 'Facilities Maintenance Expense',
            'department_id' => $this->trans('Facility'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6325600100',
            'name' => 'SIL Maintenance Expense',
            'department_id' => $this->trans('Facility'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6330600000',
            'name' => 'Furniture & Fixtures Supplies Expense',
            'department_id' => $this->trans('Facility'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6335600000',
            'name' => 'Pest Control Expense',
            'department_id' => $this->trans('Facility'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6340600000',
            'name' => 'Painting Supplies Expense',
            'department_id' => $this->trans('Facility'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6345600000',
            'name' => 'Ground Maintenance Supplies Expense',
            'department_id' => $this->trans('Facility'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6350600000',
            'name' => 'Janitorial Supplies Expense',
            'department_id' => $this->trans('Facility'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6355600000',
            'name' => 'Association Due Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6410000100',
            'name' => 'Cost of Uniform',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6420000100',
            'name' => 'Cost of Pop',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6430000100',
            'name' => 'Hotlunch Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6455000100',
            'name' => 'Apartment Expenses',
            'department_id' => $this->trans('Facility'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6470000100',
            'name' => 'Yearbook Expense',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);
XeroAccount::create([
            'code' => '6490000100',
            'name' => 'Miscellaneous Expenses',
            'department_id' => $this->trans('Admin'),
            'annual_budget' => '0',
  'used_budget' => '0',
        ]);



    }
}