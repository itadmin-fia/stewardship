<?php

namespace Database\Seeders;

use App\Models\XeroAccount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Symfony\Component\Console\Output\ConsoleOutput;

class XeroAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $output = new ConsoleOutput();
        $output->writeln('  >>1-20');
XeroAccount::create([
            'code' => '1500000000',
            'name' => 'Inventory',
            'type' => 'Inventory',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '1710000000',
            'name' => 'Land',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1720000000',
            'name' => 'Building',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1725000000',
            'name' => 'Building Improvements',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1730000000',
            'name' => 'Equipment',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1735000000',
            'name' => 'Vehicle',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1740000000',
            'name' => 'Furniture & Fixtures',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1745000000',
            'name' => 'Program Software',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1750000000',
            'name' => 'Construction in Progress',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1760000000',
            'name' => 'Leasehold Improvements - Infrastructure & Building',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1810000000',
            'name' => 'Accu Dep\'n - Building',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1810000001',
            'name' => 'Accu Dep\'n- Building Improvements',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1820000000',
            'name' => 'Accu Dep\'n - Equipment',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1830000000',
            'name' => 'Accu Dep\'n - Furniture & Fixtures',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1835000000',
            'name' => 'Accu Dep\'n - Vehicle',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1840000000',
            'name' => 'Accu Dep\'n - Leasehold Improvements - Infra & Building',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '1845000000',
            'name' => 'Accu Dep\'n - Program Software',
            'type' => 'Fixed Asset',
            'tax_code' => 'Tax on Purchases (0%)',
        ]);
XeroAccount::create([
            'code' => '6000100000',
            'name' => 'ES; Overhead Expense Share',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6000200000',
            'name' => 'MS; Overhead Expense Share',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6000300000',
            'name' => 'HS; Overhead Expense Share',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
        $output->writeln('  >>21-40');
XeroAccount::create([
            'code' => '6000400000',
            'name' => 'Gen.Program Exp Transfer - Overhead Alloc.',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6000500000',
            'name' => 'Administrative Exp. Transfer - Overhead Alloc.',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6000600000',
            'name' => 'Facility Exp. Transfer - Overhead Alloc.',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6010100000',
            'name' => 'ES; Teaching Aids & Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6010200000',
            'name' => 'MS; Teaching Aids & Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6010300000',
            'name' => 'HS; Teaching Aids & Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6020100000',
            'name' => 'ES; Consumables/Textbooks Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6020200000',
            'name' => 'MS; Consumables/Textbooks Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6020300000',
            'name' => 'HS; Consumables/Textbooks Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6025100000',
            'name' => 'ES; Office Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6025200000',
            'name' => 'MS; Office Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6025300000',
            'name' => 'HS; Office Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6030300000',
            'name' => 'HS; Athletics Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6040200000',
            'name' => 'MS; Student Government Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6040300000',
            'name' => 'HS; Student Government Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6050200000',
            'name' => 'MS; Outdoor Education Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6050300000',
            'name' => 'HS; Outdoor Education Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6060300000',
            'name' => 'HS; Drama Program Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6070300000',
            'name' => 'HS; Welcome Back/Orientation Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6080300000',
            'name' => 'HS; Senior Transition Retreat Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
        $output->writeln('  >>41-60');
XeroAccount::create([
            'code' => '6105400000',
            'name' => 'Art Program',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6110100000',
            'name' => 'ES; Online Courses Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6110200000',
            'name' => 'MS; Online Courses Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6110300000',
            'name' => 'HS; Online Courses Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6110400000',
            'name' => 'Online Courses Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6115400000',
            'name' => 'Assessment - Standardized Testing Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6120400000',
            'name' => 'Assessment - Admission Testing Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6125100000',
            'name' => 'ES: Educational Trips Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6125400000',
            'name' => 'Educational Trips Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6130400000',
            'name' => 'Academic Software Program Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6135400000',
            'name' => 'Guidance and Counselling Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6145400000',
            'name' => 'Music Program Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6150400000',
            'name' => 'Physical Education Program Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6160400000',
            'name' => 'Special Education Program Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6165400000',
            'name' => 'Special Events & Contests Events',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6180400000',
            'name' => 'Lib; Library Support Service Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6185400000',
            'name' => 'Lib; Library Supplies & Textbooks Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6201500000',
            'name' => 'Employee Salaries Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6201500001',
            'name' => 'Employee Overtime & Holiday Pay',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6202500000',
            'name' => 'Employee Benefits Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
        $output->writeln('  >>61-80');
XeroAccount::create([
            'code' => '6202500001',
            'name' => 'SSS/PHIC/HDMF ER Premium Share',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6203500000',
            'name' => 'Contractual Labor Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6204500000',
            'name' => 'Employee Retirement Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6205500000',
            'name' => 'Accreditation Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6207500000',
            'name' => 'Office Equipment & Maintenance Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6208500000',
            'name' => 'Insurance Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6209500000',
            'name' => 'Office Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6210500000',
            'name' => 'IT Supplies & Maintenance Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6211500000',
            'name' => 'Canteen Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6211500001',
            'name' => 'Kitchen Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6212500000',
            'name' => 'Recruitment Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6213500000',
            'name' => 'Copier Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6214500000',
            'name' => 'Utilities Telephone Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6215500000',
            'name' => 'Internet Charge Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6216500000',
            'name' => 'Bank Charge Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6217500000',
            'name' => 'Travel Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6218500000',
            'name' => 'Postage & Shipping Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6219500000',
            'name' => 'Legal, Prof. Fees & Notary Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6220500000',
            'name' => 'Taxes & Licenses',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6221500000',
            'name' => 'Marketing & Promotional Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
        $output->writeln('  >>81-100');
XeroAccount::create([
            'code' => '6222500000',
            'name' => 'Salaried Staff Functions & Hospitality Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6223500000',
            'name' => 'Supported Staff Functions & Hospitality Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6224500000',
            'name' => 'Public Relation Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6225500000',
            'name' => 'Contingency Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6225500001',
            'name' => 'Child Safety Program Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6226500001',
            'name' => 'Board Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6227500000',
            'name' => 'Staff Development Expense - Supported',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6227500001',
            'name' => 'Staff Development Expense - Salaried',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6228500000',
            'name' => 'Vehicle Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6230500000',
            'name' => 'Staff Community Aids & Assistance',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6231500000',
            'name' => 'Transportation Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6232500000',
            'name' => 'Bad Debts Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6233500000',
            'name' => 'Customs Duties Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6234500000',
            'name' => 'Admin Software/Maintenance Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6256500000',
            'name' => 'Staff Uniform Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6257500000',
            'name' => 'Medical & Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6260500000',
            'name' => 'Interest Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6265500000',
            'name' => 'Cash Discount Expense - Tuition & Capital',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6310600000',
            'name' => 'Security Charge Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6315600000',
            'name' => 'Utilities - Electricity Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
        $output->writeln('  >>101-115');
XeroAccount::create([
            'code' => '6320600000',
            'name' => 'Utilities - Water Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6325600000',
            'name' => 'Facilities Maintenance Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6325600100',
            'name' => 'SIL Maintenance Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6330600000',
            'name' => 'Furniture & Fixtures Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6335600000',
            'name' => 'Pest Control Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6340600000',
            'name' => 'Painting Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6345600000',
            'name' => 'Ground Maintenance Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6350600000',
            'name' => 'Janitorial Supplies Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6355600000',
            'name' => 'Association Due Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6410000100',
            'name' => 'Cost of Uniform',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6420000100',
            'name' => 'Cost of Pop',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6430000100',
            'name' => 'Hotlunch Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6455000100',
            'name' => 'Apartment Expenses',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6470000100',
            'name' => 'Yearbook Expense',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);
XeroAccount::create([
            'code' => '6490000100',
            'name' => 'Miscellaneous Expenses',
            'type' => 'Expense',
            'tax_code' => 'Tax Exempt (0%)',
        ]);

    }
}