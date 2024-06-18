<?php

namespace Database\Seeders;

use App\Models\CateringCompany;
use App\Models\MenuItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catering_company = CateringCompany::create([
            'name' => 'Claribe',
            'slug' => 'claribel',
        ]);
        
        

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Beef with Ampalaya',
            'meat' => 'beef',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Beef with Ampalaya</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Chopsuey</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Beef Broccoli',
            'meat' => 'beef',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Beef Broccoli</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Bokchoy on Light
Soy Sauce Mushroom</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Beef Asparagus',
            'meat' => 'beef',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Beef Asparagus</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Stir Fry Cabbage and
Mushroom</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Beef Bulgogi',
            'meat' => 'beef',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Beef Bulgogi</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Bokchoy on
Light Soy Sauce</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Beef Caldereta',
            'meat' => 'beef',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Beef Caldereta</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Ceasar Salad</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Chicken Pastel',
            'meat' => 'chicken',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Chicken Pastel</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Stir Fry Cabbage and
Mushroom</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Chicken Mechado',
            'meat' => 'chicken',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Chicken Mechado</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Pinakbet</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Roasted Chicken with Herbs',
            'meat' => 'chicken',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Roasted Chicken with Herbs</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Adobong Sitaw</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Chicken Adobo',
            'meat' => 'chicken',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Chicken Adobo</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Chopsuey</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Lemon Chicken',
            'meat' => 'chicken',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Lemon Chicken</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Pinakbet</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Chicken Afritada',
            'meat' => 'chicken',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Chicken Afritada</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Stir Fry Cabbage and
Mushroom</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Chicken Curry',
            'meat' => 'chicken',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Chicken Curry</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Stir Fry Cabbage and
Mushroom</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Pork Pochero',
            'meat' => 'pork',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Pork Pochero</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Mango House Salad</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);

        MenuItem::create([
            'catering_company_id' => $catering_company->id,
            'name' => 'Sweet and Sour Pork',
            'meat' => 'pork',
            'description' => '<ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Sweet and Sour Pork</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Chef\'s Salad</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Steamed Rice</li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Fruit of the Day</li></ol>'
        ]);
    }
}
