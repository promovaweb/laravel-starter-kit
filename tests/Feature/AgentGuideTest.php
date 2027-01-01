<?php

use Illuminate\Support\Facades\Process;

test('agent guide stays within size limit, avoids origin disclaimers, and has valid code blocks and links', function (): void {
    $guidePath = base_path('COMECE-COM-AGENTE.md');
    expect(file_exists($guidePath))->toBeTrue();

    $guide = file_get_contents($guidePath);
    expect($guide)->toBeString();
    expect(strlen($guide))->toBeLessThanOrEqual(24 * 1024);

    $forbiddenOriginPhrase = 'não '.'oficial';
    expect(mb_strtolower($guide))->not->toContain($forbiddenOriginPhrase);
    expect($guide)->toContain('AGENTS.md');

    preg_match_all('/```php\n(.*?)```/s', $guide, $phpMatches);
    expect($phpMatches[1])->not->toBeEmpty();

    foreach ($phpMatches[1] as $index => $snippet) {
        $tmpFile = tempnam(sys_get_temp_dir(), 'agent_guide_php_');
        expect($tmpFile)->toBeString();

        try {
            file_put_contents($tmpFile, $snippet);
            $result = Process::run([PHP_BINARY, '-l', $tmpFile]);
            expect($result->successful())->toBeTrue("PHP block #{$index} failed syntax check: ".$result->errorOutput());
        } finally {
            @unlink($tmpFile);
        }
    }

    preg_match_all('/```json\n(.*?)```/s', $guide, $jsonMatches);
    expect($jsonMatches[1])->not->toBeEmpty();

    foreach ($jsonMatches[1] as $index => $snippet) {
        $decoded = json_decode($snippet, true, 512, JSON_THROW_ON_ERROR);
        expect($decoded)->toBeArray("JSON block #{$index} must decode to an object or array");
    }

    $rawPrefix = 'https://raw.githubusercontent.com/promovaweb/laravel-starter-kit/main/';
    preg_match_all('/'.preg_quote($rawPrefix, '/').'([^\s)]+)/', $guide, $linkMatches);
    expect($linkMatches[1])->not->toBeEmpty();

    foreach (array_unique($linkMatches[1]) as $relativePath) {
        expect(file_exists(base_path($relativePath)))->toBeTrue("Referenced repository file {$relativePath} must exist");
    }
});

test('readme links to the agent guide before the first content section', function (): void {
    $readme = file_get_contents(base_path('README.md'));
    expect($readme)->toBeString();

    $guideSectionPos = strpos($readme, '## Comece com seu agente');
    $firstContentPos = strpos($readme, '## O que é');

    expect($guideSectionPos)->not->toBeFalse();
    expect($firstContentPos)->not->toBeFalse();
    expect($guideSectionPos)->toBeLessThan($firstContentPos);

    expect($readme)->toContain('https://raw.githubusercontent.com/promovaweb/laravel-starter-kit/main/COMECE-COM-AGENTE.md');
    expect($readme)->toContain('[COMECE-COM-AGENTE.md](COMECE-COM-AGENTE.md)');
});
