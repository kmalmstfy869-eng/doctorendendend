<?php

use Illuminate\Notifications\Messages\MailMessage;

function mailLogoRender(): string
{
    config(['app.url' => 'https://example.test']);

    return (string) (new MailMessage)->line('x')->render();
}

it('control: mail renders the header block', function () {
    expect(mailLogoRender())->toContain('class="header"');
});

it('mail header shows the logo image from app url', function () {
    expect(mailLogoRender())->toContain('<img src="https://example.test/logo/favicon.png"');
});
