<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Employee, Department, User};

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $reception   = Department::where('name','Réception')->first();
        $restauration= Department::where('name','Restauration')->first();
        $maintenance = Department::where('name','Maintenance')->first();
        $hebergement = Department::where('name','Hébergement')->first();
        $direction   = Department::where('name','Direction')->first();

        $employees = [
            ['first_name'=>'Kouassi','last_name'=>'Adjoumani','position'=>'Réceptionniste Chef','hire_date'=>'2020-03-15','salary'=>250000,'contract_type'=>'cdi','department_id'=>$reception?->id,'status'=>'active'],
            ['first_name'=>'Fatou',  'last_name'=>'Traoré',   'position'=>'Réceptionniste',     'hire_date'=>'2021-06-01','salary'=>180000,'contract_type'=>'cdi','department_id'=>$reception?->id,'status'=>'active'],
            ['first_name'=>'Aimé',   'last_name'=>'Gnago',    'position'=>'Chef Cuisinier',      'hire_date'=>'2019-08-10','salary'=>320000,'contract_type'=>'cdi','department_id'=>$restauration?->id,'status'=>'active'],
            ['first_name'=>'Mariam', 'last_name'=>'Coulibaly', 'position'=>'Serveuse',          'hire_date'=>'2022-01-05','salary'=>150000,'contract_type'=>'cdd','department_id'=>$restauration?->id,'status'=>'active'],
            ['first_name'=>'Jean-Claude','last_name'=>'Koffi','position'=>'Technicien',          'hire_date'=>'2018-11-20','salary'=>200000,'contract_type'=>'cdi','department_id'=>$maintenance?->id,'status'=>'active'],
            ['first_name'=>'Sandrine','last_name'=>'Assi',    'position'=>'Femme de chambre',    'hire_date'=>'2021-04-15','salary'=>140000,'contract_type'=>'cdi','department_id'=>$hebergement?->id,'status'=>'active'],
            ['first_name'=>'Norbert', 'last_name'=>'Kouamé',  'position'=>'Directeur Général',   'hire_date'=>'2015-01-01','salary'=>800000,'contract_type'=>'cdi','department_id'=>$direction?->id, 'status'=>'active'],
        ];

        foreach ($employees as $emp) {
            if ($emp['department_id']) {
                Employee::firstOrCreate(
                    ['first_name'=>$emp['first_name'],'last_name'=>$emp['last_name']],
                    $emp
                );
            }
        }
    }
}
