<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\User;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure directory exists
        Storage::disk('public')->makeDirectory('images');

        // Copy certificate image
        if (File::exists(public_path('images/certificated.png'))) {
            File::copy(
                public_path('images/certificated.png'),
                storage_path('app/public/images/certificate.png')
            );
        }

        // Copy signature image
        if (File::exists(public_path('images/signature.png'))) {
            File::copy(
                public_path('images/signature.png'),
                storage_path('app/public/images/signature.png')
            );
        }

        // Get first student user
        $student = User::whereNotNull('school_id')->first();

        DB::table('certificates')->insert([
            [
                "student_id" => $student?->id,
                "school_id"  => $student?->school_id,

                "background" => "images/certificate.png",
                "title" => "Awarded to [student_name]",
                "sub_title" => "For completing [course]",
                "description" => "This certificate is awarded to recognize the successful completion of the course [course] offered on the platform [platform_name] by [instructor_name]. The recipient, [student_name], has demonstrated commendable dedication and proficiency.",
                "signature" => "images/signature.png",

                "created_at" => now(),
                "updated_at" => now(),
            ],
        ]);
    }
}