<?php

test("utilities css grid-cols rules are not important", function () {
    expect(file_get_contents(public_path("css/core/utilities.css")))->not->toMatch("/\\.grid-cols-[1-4]\\s*\\{[^}]*!important/");
});
