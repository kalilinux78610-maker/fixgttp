<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\Module;
use App\Models\Notice;
use App\Models\Schedule;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Submodule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class IndianTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Academic Year
        $academicYear = AcademicYear::firstOrCreate(
            ['name' => '2024-2025'],
            ['start_date' => '2024-04-01', 'end_date' => '2025-03-31']
        );

        // 1. Create Schools (Institutes)
        $school1 = School::firstOrCreate(
            ['code' => 'DPS-DEL', 'institute' => 'school'],
            [
                'name' => 'Delhi Public School',
                'address' => 'Mathura Road, New Delhi, Delhi 110003',
                'phone' => '+911123456789',
                'email' => 'contact@dpsdelhi.in',
                'is_active' => true,
            ]
        );

        $school2 = School::firstOrCreate(
            ['code' => 'SXC-MUM', 'institute' => 'college'],
            [
                'name' => 'St. Xavier\'s College',
                'address' => 'Mahapalika Marg, Mumbai, Maharashtra 400001',
                'phone' => '+912222620661',
                'email' => 'info@xaviers.edu',
                'is_active' => true,
            ]
        );

        // 2. Create Classes / Programs
        $class1 = SchoolClass::firstOrCreate(
            ['school_id' => $school1->id, 'name' => 'Class 10', 'section' => 'A'],
            [
                'academic_year' => $academicYear->name,
                'institute' => 'school',
            ]
        );

        $class2 = SchoolClass::firstOrCreate(
            ['school_id' => $school2->id, 'name' => 'B.Sc. IT'],
            [
                'semester' => 'Semester 1',
                'program' => 'Undergraduate',
                'department' => 'Information Technology',
                'institute' => 'college',
                'academic_year' => $academicYear->name,
            ]
        );

        // Roles
        $studentRole = Role::firstOrCreate(['name' => 'Student']);
        $facultyRole = Role::firstOrCreate(['name' => 'Faculty']);

        // 3. Create Users and Faculties
        $facultyUser1 = User::firstOrCreate(
            ['email' => 'rajesh.sharma@example.com'],
            [
                'name' => 'Dr. Rajesh Sharma',
                'password' => Hash::make('password'),
                'school_id' => $school1->id,
                'is_active' => true,
            ]
        );
        $facultyUser1->assignRole($facultyRole);

        $faculty1 = Faculty::firstOrCreate(
            ['user_id' => $facultyUser1->id, 'school_id' => $school1->id],
            [
                'date_of_birth' => '1980-05-15',
                'gender' => 'Male',
                'blood_group' => 'O+',
                'address' => 'B-24, Vasant Kunj, New Delhi',
                'is_active' => true,
                'institute' => 'school',
                'department' => 'Mathematics',
                'city' => 'New Delhi',
                'state' => 'Delhi',
            ]
        );

        $facultyUser2 = User::firstOrCreate(
            ['email' => 'ananya.patel@example.com'],
            [
                'name' => 'Prof. Ananya Patel',
                'password' => Hash::make('password'),
                'school_id' => $school2->id,
                'is_active' => true,
            ]
        );
        $facultyUser2->assignRole($facultyRole);

        $faculty2 = Faculty::firstOrCreate(
            ['user_id' => $facultyUser2->id, 'school_id' => $school2->id],
            [
                'date_of_birth' => '1985-08-20',
                'gender' => 'Female',
                'blood_group' => 'A+',
                'address' => 'Flat 402, Andheri West, Mumbai',
                'is_active' => true,
                'institute' => 'college',
                'department' => 'IT',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
            ]
        );

        // 4. Create Users and Students
        $studentUser1 = User::firstOrCreate(
            ['email' => 'aarav.kumar@example.com'],
            [
                'name' => 'Aarav Kumar',
                'password' => Hash::make('password'),
                'school_id' => $school1->id,
                'is_active' => true,
            ]
        );
        $studentUser1->assignRole($studentRole);

        $student1 = Student::firstOrCreate(
            ['user_id' => $studentUser1->id, 'school_id' => $school1->id],
            [
                'class_id' => $class1->id,
                'roll_number' => '101',

                'date_of_birth' => '2008-11-12',
                'gender' => 'Male',
                'blood_group' => 'B+',
                'address' => 'C-Block, Saket, New Delhi',
                'parent_name' => 'Amit Kumar',
                'father_name' => 'Amit Kumar',
                'parent_mobile' => '9876543212',
                'is_active' => true,
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'institute' => 'school',
                'section' => 'A',
                'mobile_number' => '9876543213',
            ]
        );

        $studentUser2 = User::firstOrCreate(
            ['email' => 'diya.desai@example.com'],
            [
                'name' => 'Diya Desai',
                'password' => Hash::make('password'),
                'school_id' => $school2->id,
                'is_active' => true,
            ]
        );
        $studentUser2->assignRole($studentRole);

        $student2 = Student::firstOrCreate(
            ['user_id' => $studentUser2->id, 'school_id' => $school2->id],
            [
                'class_id' => $class2->id,
                'roll_number' => 'IT-101',

                'date_of_birth' => '2005-02-25',
                'gender' => 'Female',
                'blood_group' => 'O-',
                'address' => 'Bandra East, Mumbai',
                'parent_name' => 'Rakesh Desai',
                'father_name' => 'Rakesh Desai',
                'parent_mobile' => '9876543214',
                'is_active' => true,
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'institute' => 'college',
                'department' => 'Information Technology',
                'program' => 'Undergraduate',
                'semester' => 'Semester 1',
                'mobile_number' => '9876543215',
            ]
        );

        // 5. Create Courses
        $course1 = Course::firstOrCreate(
            ['title' => 'Vedic Mathematics Basics'],
            [
                'description' => 'Learn ancient Indian mathematical techniques to speed up calculations.',
                'start_date' => Carbon::now()->subDays(10),
                'end_date' => Carbon::now()->addDays(50),
                'enrollment_type' => 'open',
                'status' => 'published',
                'is_enrollable' => true,
            ]
        );
        $course1->institutes()->syncWithoutDetaching([$school1->id]);

        $course2 = Course::firstOrCreate(
            ['title' => 'Advanced Python Programming'],
            [
                'description' => 'Comprehensive Python programming course for IT students.',
                'start_date' => Carbon::now()->subDays(5),
                'end_date' => Carbon::now()->addDays(80),
                'enrollment_type' => 'invite',
                'status' => 'published',
                'is_enrollable' => true,
            ]
        );
        $course2->institutes()->syncWithoutDetaching([$school2->id]);

        // 6. Create Modules
        $module1 = Module::firstOrCreate(
            ['course_id' => $course1->id, 'title' => 'Introduction to Sutras'],
            [
                'use_submodules' => true,
                'type' => 'custom',
                'overview' => 'Overview of the 16 sutras of Vedic Mathematics.',
                'order' => 1,
            ]
        );

        $module2 = Module::firstOrCreate(
            ['course_id' => $course2->id, 'title' => 'Object Oriented Programming in Python'],
            [
                'use_submodules' => false,
                'type' => 'external_course',
                'external_url' => 'https://example.com/python-oop',
                'overview' => 'Classes, Objects, Inheritance and Polymorphism in Python.',
                'order' => 1,
            ]
        );

        // 7. Create Submodules
        $submodule1 = Submodule::firstOrCreate(
            ['module_id' => $module1->id, 'title' => 'Ekadhikena Purvena'],
            [
                'order' => 1,
                'type' => 'video',
                'delivery_mode' => 'online',
                'overview' => 'By one more than the previous one.',
                'external_url' => 'https://youtube.com/watch?v=example1',
            ]
        );

        // 7.5 Create ModuleCriteria
        $criteria1 = \App\Models\ModuleCriteria::firstOrCreate(
            ['module_id' => $module1->id, 'label' => 'Submit Completion Report'],
            ['input_type' => 'file_upload', 'is_required' => true, 'needs_approval' => true]
        );
        $criteria2 = \App\Models\ModuleCriteria::firstOrCreate(
            ['module_id' => $module2->id, 'label' => 'Submit Output Code'],
            ['input_type' => 'text', 'is_required' => true, 'needs_approval' => true]
        );

        // 8. Create Events
        Event::firstOrCreate(
            ['title' => 'Annual Cultural Fest - Utsav 2024'],
            ['year' => '2024']
        );

        Event::firstOrCreate(
            ['title' => 'Diwali Celebration & Mela'],
            ['year' => '2024']
        );

        // 9. Create Notices
        Notice::firstOrCreate(
            ['title' => 'Holiday Declaration for Holi'],
            [
                'body' => 'The institute will remain closed on account of Holi festival. Wish you all a happy and colorful Holi!',
                'type' => 'announcement',
                'target_audience' => 'all',
                'publish_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addDays(10),
                'created_by' => $facultyUser1->id, // Requires created_by
            ]
        );

        Notice::firstOrCreate(
            ['title' => 'Mid-term Examination Timetable'],
            [
                'body' => 'Please find the attached timetable for the upcoming mid-term examinations.',
                'type' => 'announcement',
                'target_audience' => 'students',
                'publish_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addDays(30),
                'created_by' => $facultyUser1->id, // Requires created_by
            ]
        );

        // 10. Create Student Progress
        \App\Models\StudentProgress::firstOrCreate(
            [
                'user_id' => $studentUser1->id,
                'course_id' => $course1->id,
                'module_id' => $module1->id,
                'submodule_id' => $submodule1->id,
                'criteria_id' => $criteria1->id,
            ],
            [
                'status' => 'approved',
                'submitted_at' => Carbon::now()->subDays(2),
                'reviewed_by' => $facultyUser1->id,
                'reviewed_at' => Carbon::now()->subDay(),
            ]
        );

        \App\Models\StudentProgress::firstOrCreate(
            [
                'user_id' => $studentUser2->id,
                'course_id' => $course2->id,
                'module_id' => $module2->id,
                'criteria_id' => $criteria2->id,
            ],
            [
                'status' => 'pending',
                'submitted_at' => Carbon::now()->subDays(1),
                'reviewed_by' => $facultyUser2->id,
                'reviewed_at' => Carbon::now(),
            ]
        );
    }
}
