<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=>$this->faker->title(),
            'firstname'=>$this->faker->firstName(),
            'lastname'=>$this->faker->lastName(),
            'telephone'=>$this->faker->phoneNumber(),
            'email'=>$this->faker->email(),
            'address'=>$this->faker->address(),
        ];
    }
}
