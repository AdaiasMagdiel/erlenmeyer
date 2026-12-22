<?php

// Every PHP snippet in the documentation must at least be valid PHP.
test('documentation snippets have valid syntax', function () {
    $root = dirname(__DIR__, 2);
    $pages = [$root . '/README.md'];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/docs')) as $file) {
        if ($file->getExtension() === 'md') {
            $pages[] = $file->getPathname();
        }
    }

    $errors = [];
    foreach ($pages as $page) {
        preg_match_all('/^([ \t]*)```php[^\n]*\n(.*?)^[ \t]*```/ms', str_replace("\r\n", "\n", file_get_contents($page)), $blocks, PREG_SET_ORDER);

        foreach ($blocks as $number => [, $indent, $code]) {
            $code = preg_replace('/^' . $indent . '/m', '', $code);

            // The listing comes from a real file, which the tests already run.
            if (str_starts_with($code, '--8<--')) {
                continue;
            }
            if (str_starts_with(ltrim($code), '<?php')) {
                $candidates = [$code];
            } else {
                // Reference pages show signatures without a body: accept those too.
                $candidates = ["<?php\n{$code}", "<?php\n{$code} {}", "<?php\n\$f = {$code} {};", "<?php\nclass A {\n{$code}\n}"];
            }

            $error = null;
            foreach ($candidates as $candidate) {
                try {
                    token_get_all($candidate, TOKEN_PARSE);
                    continue 2;
                } catch (ParseError $e) {
                    $error ??= $e->getMessage();
                }
            }
            $errors[] = substr($page, strlen($root) + 1) . ' block ' . ($number + 1) . ': ' . $error;
        }
    }

    expect($errors)->toBe([]);
});
