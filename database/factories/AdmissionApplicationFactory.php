<?php

namespace Database\Factories;

use App\Models\AdmissionApplication;
use App\Models\Centre;
use App\Models\Course;
use App\Models\State;
use App\Models\District;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdmissionApplicationFactory extends Factory
{
    protected $model = AdmissionApplication::class;

    public function definition(): array
    {
        $state = State::first() ?? State::create(['name' => 'Bihar', 'code' => 'BR']);
        $district = District::where('state_id', $state->id)->first()
            ?? District::create(['state_id' => $state->id, 'name' => 'Patna']);
        $centre = Centre::first() ?? Centre::factory()->create([
            'state_id' => $state->id,
            'district_id' => $district->id,
        ]);
        $course = Course::first() ?? Course::factory()->create();

        return [
            'application_no' => AdmissionApplication::generateApplicationNumber(),
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'applicant_name' => fake()->name(),
            'father_name' => fake()->name('male'),
            'mother_name' => fake()->name('female'),
            'dob' => fake()->date('Y-m-d', '2005-01-01'),
            'gender' => fake()->randomElement(['male', 'female']),
            'mobile' => fake()->unique()->numerify('96########'),
            'email' => fake()->unique()->safeEmail(),
            'state_id' => $state->id,
            'district_id' => $district->id,
            'city' => fake()->city(),
            'address' => fake()->address(),
            'pincode' => '110001',
            'highest_qualification' => '12th Pass',
            'status' => 'pending',
        ];
    }
}
