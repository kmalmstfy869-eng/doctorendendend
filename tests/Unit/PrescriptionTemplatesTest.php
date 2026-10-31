<?php

namespace Tests\Unit;

use App\Support\PrescriptionTemplates as T;
use Tests\TestCase;

class PrescriptionTemplatesTest extends TestCase
{
    public function test_every_template_is_available(): void
    {
        $this->assertSame(T::keys(), T::available());
    }

    public function test_default_is_used_for_missing_or_invalid_names(): void
    {
        foreach ([null, '', '../../evil', 'Modern', 'nope'] as $bad) {
            $this->assertSame('classic', T::resolve($bad));
        }

        $this->assertSame('dental', T::resolve('dental'));
    }

    public function test_headers_and_footers_render(): void
    {
        foreach (T::keys() as $key) {
            $this->assertNotEmpty(view("components.prescriptions.headers.$key", ['doctor' => null])->render(), $key);
            $this->assertNotEmpty(view("components.prescriptions.footers.$key")->render(), $key);
        }
    }

    public function test_all_templates_render_the_same_data_and_escape_html(): void
    {
        $rx = (object) [
            'notes' => 'NOTE-XYZ',
            'medications' => [
                ['name' => 'DRUG-ONE', 'dose' => 'D1', 'frequency' => 'F1', 'duration' => 'U1', 'timing' => 'T1', 'notes' => 'LONG-NOTE'],
                ['name' => 'DRUG-TWO'],
            ],
        ];

        foreach (T::keys() as $key) {
            $html = view("components.prescriptions.templates.$key", [
                'rx' => $rx,
                'meds' => collect($rx->medications),
                'name' => '<script>alert(1)</script>',
                'age' => 30,
                'date' => '2026/10/30',
                'next' => '2026/11/13',
            ])->render();

            foreach (['DRUG-ONE', 'DRUG-TWO', 'D1', 'F1', 'U1', 'T1', 'LONG-NOTE', 'NOTE-XYZ'] as $needle) {
                $this->assertStringContainsString($needle, $html, "$key is missing $needle");
            }

            $this->assertStringNotContainsString('<script>alert(1)', $html, "$key is not escaped");
        }
    }
}
