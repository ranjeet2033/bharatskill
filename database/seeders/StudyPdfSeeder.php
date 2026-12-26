<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\StudyPdf;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudyPdfSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::whereIn('role', ['super_admin', 'admin'])->value('id');
        $courses = Course::where('status', true)->orderBy('id')->take(3)->get();

        $samples = [
            [
                'title'        => 'Computer Fundamentals - Complete Notes',
                'subject_name' => 'Computer Fundamentals',
                'chapter_name' => 'Chapter 1',
                'drive_url'    => 'https://drive.google.com/file/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms/view',
                'description'  => 'Introduction to computers, hardware, software, and memory.',
            ],
            [
                'title'        => 'MS Office & Word Practical Guide',
                'subject_name' => 'MS Office',
                'chapter_name' => 'Chapter 2',
                'drive_url'    => 'https://drive.google.com/file/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms/view',
                'description'  => 'Formatting, tables, mail merge, and shortcut keys.',
            ],
            [
                'title'        => 'Tally ERP & GST Essentials',
                'subject_name' => 'Accounting & GST',
                'chapter_name' => 'Chapter 3',
                'drive_url'    => 'https://drive.google.com/file/d/1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgvE2upms/view',
                'description'  => 'Ledgers, vouchers, GST returns, and balance sheet.',
            ],
        ];

        foreach ($samples as $idx => $s) {
            $courseId = $courses[$idx]->id ?? ($courses->first()->id ?? null);
            $fileId = StudyPdf::extractDriveFileId($s['drive_url']);
            StudyPdf::firstOrCreate(
                ['title' => $s['title']],
                [
                    'course_id'       => $courseId,
                    'subject_name'    => $s['subject_name'],
                    'chapter_name'    => $s['chapter_name'],
                    'drive_url'       => $s['drive_url'],
                    'drive_file_id'   => $fileId,
                    'description'     => $s['description'],
                    'is_active'       => true,
                    'approval_status' => 'approved',
                    'created_by'      => $adminId,
                    'approved_by'     => $adminId,
                    'approved_at'     => now(),
                    'sort_order'      => $idx + 1,
                ]
            );
        }
    }
}
