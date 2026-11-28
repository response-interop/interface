<?php
declare(strict_types=1);

namespace ResponseInterop\Interface;

use Stringable;

/**
 * [_ResponseBodySenderService_][] affords sending the response body.
 */
interface ResponseBodySenderService
{
    /**
     * Sends body content from a string.
     *
     * - Directives:
     *
     *     - Implementations SHOULD write the string to the `php://output`
     *       stream, but MAY use some other mechanism or destination.
     *
     * - Notes:
     *
     *     - **Prefer writing to a resource over calling [`echo`][], [`print`][],
     *       etc.** Although echoing a body string is the single most common
     *       use case, calling [`fwrite()`][] with a `php://output` resource
     *       does exactly the same thing. This also allows specifying the output
     *       destination at call-time, such as when testing.
     */
    public function sendResponseBodyString(string|Stringable $content) : void;

    /**
     * Sends body content from a resource.
     *
     * - Directives:
     *
     *     - Implementations SHOULD write the `$content` to the `php://output`
     *       stream, but MAY use some other mechanism or destination.
     *
     *     - If the `$length` is `null`, implementations MUST send all
     *       remaining bytes from the `$content`.
     *
     *     - If the `$length` is zero or positive, implementations MUST send that many
     *       bytes from the `$content` (or all remaining bytes from the
     *       `$content`, whichever comes first).
     *
     *     - If the `$length` is negative, implementations MUST throw a
     *       [_ResponseThrowable_][].
     *
     *     - If the `$offset` is `null`, implementations MUST begin reading
     *       from the current `$content` pointer position.
     *
     *     - If the `$offset` is zero or positive, implementations MUST begin
     *       reading from the `$content` starting at the `$offset` byte.
     *
     *     - If the `$offset` is negative, implementations MUST throw a
     *       [_ResponseThrowable_][].
     *
     *     - Implementations MUST return the number of bytes sent.
     *
     *     - Implementations MUST throw a [_ResponseThrowable_][] on failure.
     *
     * - Notes:
     *
     *     - **The method signature is subtly different from related streaming
     *       functions in PHP.** All three default to the current pointer
     *       position, but each uses a different `$offset` value for it: `null`
     *       here, `-1` for [`stream_get_contents()`][], and `0` for
     *       [`stream_copy_to_stream()`][]. So `0` means "start at the
     *       beginning" here but "do not seek" to
     *       [`stream_copy_to_stream()`][]; an implementation that passes the
     *       `$offset` through to it needs to [`rewind()`][] the resource
     *       itself when the `$offset` is `0`.
     *
     *     - **By default, do not move the starting pointer position.** Some
     *       implementations attempt to [`rewind()`][] the resource before
     *       sending. When sending a complete file, that may be fine; however,
     *       it may be necessary to start at exactly where the resource pointer
     *       already is. Therefore, do not change the pointer starting position
     *       when the `$offset` is `null`.
     *
     *     - **An `$offset` of `0` is the equivalent of rewind-before-send.**
     *       To indicate a [`rewind()`][] or its equivalent is needed before
     *       sending, consumers should specify an `$offset` of `0`.
     *       Alternatively, consumers might [`rewind()`][] the resource
     *       themselves before sending.
     *
     *     - **Not every resource can seek.** On a pipe, a socket, or a piped
     *       `php://stdin`, an `$offset` other than `null` may fail, in which
     *       case the implementation throws a [_ResponseThrowable_][].
     *
     *     - **Whoever opens the resource usually closes it.** Implementers
     *       might expect the sender to close the `$content` once it is sent.
     *       However, the code that opened it may still need it; for example,
     *       a [_ResponseBodyHandler_][] might send a file in several parts,
     *       or close the file itself after sending. In short, the sender
     *       generally leaves the `$content` open, with its pointer just after
     *       the last byte sent.
     *
     * @param resource $content
     */
    public function sendResponseBodyResource(
        mixed $content,
        ?int $length = null,
        ?int $offset = null,
    ) : int;

    /**
     * Flushes the system output buffer.
     *
     * - Notes:
     *
     *     - **This is an equivalent to [`flush()`][].** It may be useful when
     *       sending content with `Transfer-Encoding: chunked`. Note that
     *       [`flush()`][] leaves PHP's own output buffers alone, so when
     *       [`ob_start()`][] or the `output_buffering` ini setting is in
     *       effect, an implementation can call [`ob_flush()`][] as part of
     *       `flushResponse()`, to send the entire chunk. With nested buffers,
     *       [`ob_flush()`][] moves the chunk down only one level; sending it
     *       further would mean ending buffers that other code may still use.
     */
    public function flushResponse() : void;
}
