<?php

use Inertia\Testing\AssertableInertia as Assert;

test('board of regents page can be viewed', function () {
    $this->get(route('about.board-of-regents'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('about/BoardOfRegents')
        );
});

test('board members are presented in a governance hierarchy', function () {
    $boardPage = file_get_contents(
        resource_path('js/pages/about/BoardOfRegents.vue'),
    );

    expect($boardPage)->toContain(
        "title: 'Chairperson'",
        "title: 'Vice Chairperson'",
        "title: 'Members of the Board'",
        "title: 'Board Secretariat'",
        'v-for="(level, levelIndex) in boardLevels"',
    );

    expect($boardPage)->not->toContain(
        'Governance Structure',
        'Board leadership hierarchy',
        'Governing Leadership',
        'Executive Leadership',
        'Board Membership',
        'Administrative Support',
    );
});

test('updated board of regents roster and portraits exist', function () {
    $boardPage = file_get_contents(
        resource_path('js/pages/about/BoardOfRegents.vue'),
    );

    expect($boardPage)->toContain(
        'HON. RICMAR P. AQUINO, PhD',
        'Chair-Designate, NEMSU',
        'HON. NEMESIO G. LOAYON, PhD',
        'HON. SEN. EMMANUEL JOEL J. VILLANUEVA',
        'ATTY. MARNI F. ORTEGA',
        'HON. REP. JUDE A. ACIDRE',
        'HON. CONG. ROMEO S. MOMO, SR.',
        'HON. GEMIMA A. OLAM, EnP, CESO IV',
        'HON. NOEL M. AJOC, Met.E.',
        'HON. ATTY. GABRIEL L. TUDIO, CPA',
        'HON. NOEMI AIREEN M. ABRAHAM',
        'HON. CLARENCE JOY P. UBUAN',
        'HON. RONNIE M. LALA',
        'VACANT',
        'CATHERINE F. SALOMON, PhD(C)',
    );

    preg_match_all("/boardMemberPhoto\('([^']+)'\)/", $boardPage, $matches);

    expect($matches[1])->not->toBeEmpty();

    foreach ($matches[1] as $photoFile) {
        expect(
            file_exists(
                storage_path(
                    'app/public/images/governance/board-of-regents/'.$photoFile,
                ),
            ),
        )->toBeTrue("Missing portrait file: {$photoFile}");
    }
});
