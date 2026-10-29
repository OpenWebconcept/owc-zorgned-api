<?php

use OWC\Api\ZorgNed\Support\Gemeentecode;

it('accepts a 4-digit gemeentecode', function () {
    Gemeentecode::assertValid('0344');
})->throwsNoExceptions();

it('rejects an invalid gemeentecode', function (string $gemeentecode) {
    Gemeentecode::assertValid($gemeentecode);
})->with([
    'too short' => ['344'],
    'too long' => ['03440'],
    'not only digits' => ['abcd'],
    'empty' => [''],
])->throws(InvalidArgumentException::class);
