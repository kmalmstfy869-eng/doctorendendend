<?php

namespace Tests\Feature;

use Tests\TestCase;

class SpecialtyCssCleanTest extends TestCase
{
    private function css(): string
    {
        return file_get_contents(public_path('css/public/specialty-page.css'));
    }

    public function test_spx_clean_control_filter_bar_rules_exist(): void
    {
        $this->assertStringContainsString('.spx-filter-bar', $this->css());
        $this->assertStringContainsString('.spx-field', $this->css());
    }

    public function test_spx_clean_uses_site_tokens_only(): void
    {
        foreach (['--primary-color', '--card-bg', '--input-bg'] as $t) {
            $this->assertStringNotContainsString($t, $this->css(), $t);
        }
    }

    public function test_spx_clean_has_no_dead_classes_or_glued_rules(): void
    {
        $css = $this->css();
        foreach (['spx-hero', 'spx-breadcrumb', 'spx-title', 'spx-desc', 'spx-list'] as $c) {
            $this->assertStringNotContainsString('.' . $c, $css, $c);
        }
        $this->assertSame(0, preg_match('/\.spx-filter(?![-\w])/', $css));
        $this->assertSame(0, preg_match('/\}[.#@]/', $css));
    }
}