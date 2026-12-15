<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Models\User;
use Modules\Schemes\Models\Course;

/** Ensures the demo instructor has a complete course with grading examples. */
class InstructorShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        $instructor = User::query()->where('username', 'instructor_demo')->first();
        if (! $instructor) {
            $this->command?->warn('Instructor showcase skipped: instructor_demo account is missing.');

            return;
        }

        $course = Course::query()
            ->where('status', 'published')
            ->whereHas('units.lessons')
            ->whereHas('units.assignments')
            ->orderBy('id')
            ->first();

        if (! $course) {
            $this->command?->warn('Instructor showcase skipped: no published course with lessons and assignments.');

            return;
        }

        $course->forceFill(['instructor_id' => $instructor->id])->save();
        $course->instructors()->syncWithoutDetaching([$instructor->id]);

        $assignmentIds = DB::table('assignments')
            ->join('units', 'assignments.unit_id', '=', 'units.id')
            ->where('units.course_id', $course->id)
            ->select('assignments.id')
            ->pluck('id');

        $aiGradeIds = DB::table('grades')
            ->where('source_type', 'assignment')
            ->whereIn('source_id', $assignmentIds)
            ->where('status', 'graded')
            ->whereNotNull('score')
            ->orderBy('id')
            ->limit(8)
            ->pluck('id');

        if ($aiGradeIds->isNotEmpty()) {
            DB::table('grades')
                ->whereIn('id', $aiGradeIds)
                ->update([
                    'graded_by' => $instructor->id,
                    'is_ai_assisted' => true,
                    'ai_suggested_score' => DB::raw('score'),
                    'ai_reasoning' => 'Contoh saran penilaian AI untuk demo: jawaban memenuhi sebagian besar kriteria kompetensi. Instruktur tetap meninjau bukti praktik, ketepatan prosedur, dan kelengkapan alasan sebelum menetapkan nilai akhir.',
                    'ai_scoring_reference' => 'Rubrik demo: ketepatan prosedur, penerapan standar kerja, keselamatan, dan kejelasan bukti pendukung.',
                ]);
        }

        $this->command?->info(sprintf(
            'Instructor showcase ready: %s (%d), %d AI-assisted grading examples.',
            $course->title,
            $course->id,
            $aiGradeIds->count(),
        ));
    }
}
