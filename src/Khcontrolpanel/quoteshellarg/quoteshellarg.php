<?php

declare(strict_types=1);

namespace Khcontrolpanel\quoteshellarg;

/**
 * Quote one value so it can be passed to a Unix shell as a single argument.
 *
 * Original implementation written for KhControlPanel.
 *
 * Why not just use PHP's escapeshellarg()? On some builds it mangles
 * the value it is supposed to protect: non-ASCII bytes such as "æøå"
 * and control bytes such as "\x01" can be stripped or changed, even
 * though both are perfectly legal inside a shell argument.
 *
 * On Unix, a single-quoted argument is taken literally by the shell,
 * byte for byte. Only two bytes need special handling inside it:
 * a single quote, and a null byte (which a shell argument cannot
 * contain at all, so it is rejected instead of silently dropped).
 *
 * @param string|int|float $arg The value to quote.
 *
 * @throws \UnexpectedValueException If $arg contains a null byte.
 */
function quoteshellarg(string|int|float $arg): string
{
    if (\is_int($arg)) {
        return "'" . (string) $arg . "'";
    }

    if (\is_float($arg)) {
        // Keep full precision, e.g. 0.1 stays 0.10000000000000001
        // instead of being rounded to "0.1" and back.
        $arg = \sprintf('%.17g', $arg);
    }

    $isUnix = \in_array(\PHP_OS_FAMILY, ['Linux', 'BSD', 'Darwin', 'Solaris'], true)
        || \PHP_OS === 'CYGWIN';

    if (!$isUnix) {
        // Windows quoting has no single safe rule, so fall back to
        // PHP's built-in there. KhControlPanel runs on Linux.
        return \escapeshellarg($arg);
    }

    if (\str_contains($arg, "\0")) {
        throw new \UnexpectedValueException('Shell arguments cannot contain null bytes.');
    }

    // Close the quote, add an escaped quote, reopen it: 'foo'\''bar'
    return "'" . \str_replace("'", "'\\''", $arg) . "'";
}
