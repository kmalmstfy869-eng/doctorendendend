<?php

function alignRead(string $rel): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/'.$rel);
}
it('left-aligns the doctor search results against the global button centering rule', function () {
    expect(alignRead('public/css/admin/extra-storage.css'))->toContain('.ext-search__item{display:flex;align-items:center;justify-content:flex-start;');
    expect(alignRead('public/css/admin/subscriptions.css'))->toContain('.sub-search__item{display:flex;align-items:center;justify-content:flex-start;');
});
it('left-aligns the patient search results', function () {
    expect(alignRead('public/js/clinic/patient_search.js'))->toContain('justify-content:flex-start');
});
